<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ChatbotCompanySetting;
use App\Models\ChatbotConversation;
use App\Models\Diectory;
use App\Services\CompanyChatbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class CompanyChatbotController extends Controller
{
    public function ask( Request $request,
        int $companyId,  CompanyChatbotService $chatbot
    ): JsonResponse {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:1000'],
        ]);

        $company = Diectory::query()->findOrFail($companyId);

        abort_if($company->deleted == 1, 404);

        $chatbotEnabled = ChatbotCompanySetting::query()
            ->where('company_id', $company->id)
            ->value('chatbot_enabled');

        abort_if($chatbotEnabled !== null && !(bool) $chatbotEnabled, 404);

        try {
            $result = $chatbot->answer($company, trim($validated['message']));
        } catch (Throwable $exception) {
            report($exception);
            return response()->json([
                'message' => 'The chatbot is temporarily unavailable. Please try again shortly.',
            ], 503);
        }

        $conversation = ChatbotConversation::query()->firstOrCreate([
            'company_id' => $company->id,
            'session_id' => $request->session()->getId(),
        ]);

        $conversation->messages()->create([
            'role' => 'user',
            'message' => trim($validated['message']),
        ]);
        $conversation->messages()->create([
            'role' => 'assistant',
            'message' => $result['answer'],
        ]);

        return response()->json($result);
    }
}
