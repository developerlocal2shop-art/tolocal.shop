<?php

namespace App\Http\Controllers\Account;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\ChatbotCompanySetting;
use App\Models\ChatbotDocument;
use App\Models\Diectory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;
use App\Jobs\ProcessChatbotDocument;
use Illuminate\Support\Facades\Auth;

class ChatbotDocumentController extends Controller
{
    /**
     * Get authenticated vendor's company.
     */
    private function getCompany(): Diectory
    {
        $companyId = auth()->user()->directory_id;
        if (!$companyId) {
            abort(403, 'Company profile not found.');
        }
        return Diectory::findOrFail($companyId);
    }

    /**
     * Display uploaded PDF documents.
     */
    public function index()
    {
        if (Auth::check()) {
            if (Helper::getFeatureUses('company-chatbot') == false) {
                return abort(404);
            }
            $company = $this->getCompany();
            $documents = ChatbotDocument::where( 'company_id', $company->id )->latest()->paginate(10);
            $chatbotSetting = ChatbotCompanySetting::where('company_id', $company->id)
                ->value('chatbot_enabled');
            $chatbotEnabled = $chatbotSetting === null || (bool) $chatbotSetting;

            return view(
                'account.company.chatbot_document.index',
                compact('company', 'documents', 'chatbotEnabled')
            );
        } else {
            return abort(404);
        }
    }

    /**
     * Update the authenticated company's chatbot setting.
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'chatbot_enabled' => 'required|boolean',
        ]);
        $company = $this->getCompany();

        ChatbotCompanySetting::updateOrCreate(
            ['company_id' => $company->id],
            ['chatbot_enabled' => (bool) $validated['chatbot_enabled']]
        );

        return back()->with('success', 'Company chatbot settings updated successfully.');
    }

    /**
     * Stream a company PDF for the authenticated vendor's preview.
     */
    public function preview($id)
    {
        $company = $this->getCompany();
        $document = ChatbotDocument::where(
            'company_id',
            $company->id
        )->findOrFail($id);

        abort_unless(
            Storage::disk('chatbot')->exists($document->file_path),
            404
        );

        return Storage::disk('chatbot')->response(
            $document->file_path,
            'company-document-' . $document->id . '.pdf',
            [
                'Content-Type' => 'application/pdf',
                'Cache-Control' => 'private, no-store, max-age=0',
                'X-Content-Type-Options' => 'nosniff',
            ],
            'inline'
        );
    }

    /**
     * Upload multiple company PDF documents.
     */
    public function store(Request $request)
    {
        $company = $this->getCompany();
        $request->validate([
            'pdfs' => 'required|array|min:1|max:5',
            'pdfs.*' => [ 'required','file','mimes:pdf','max:20480',],
        ]);
        $uploadedFiles = [];

        try {

            $documentIds = [];
            DB::transaction(function () use ( $request, $company, &$uploadedFiles, &$documentIds ) {

                foreach ($request->file('pdfs') as $file) {

                    $fileName = Str::uuid() . '.pdf';
                    $directoryPath = "company_{$company->id}";

                    $filePath = Storage::disk('chatbot')->putFileAs(
                        $directoryPath, $file, $fileName
                    );

                    if (!$filePath) {
                        throw new \RuntimeException('Unable to store PDF file.');
                    }
                    $uploadedFiles[] = $filePath;

                    $document = ChatbotDocument::create([
                        'company_id' => $company->id,
                        'title' => pathinfo( $file->getClientOriginalName(), PATHINFO_FILENAME),
                        'original_name' => $file->getClientOriginalName(),
                        'file_path' => $filePath,
                        'status' => 'pending',
                        'file_size' => $file->getSize(),
                    ]);
                    $documentIds[] = $document->id;
                }

                foreach ($documentIds as $documentId) {
                    ProcessChatbotDocument::dispatch($documentId);
                }
            });

        } catch (Throwable $e) {

            foreach ($uploadedFiles as $filePath) {
                Storage::disk('chatbot')->delete($filePath);
            }
            report($e);
            return back()->with(
                'error',
                'Unable to upload documents. Please try again.'
            );
        }

        return back()->with(
            'success', 'PDF documents uploaded successfully. Processing will be added in the next step.'
        );
    }

    /**
     * Delete a company PDF document.
     */
    public function destroy($id)
    {
        $company = $this->getCompany();
        $document = ChatbotDocument::where(
            'company_id',
            $company->id
        )->findOrFail($id);

        DB::transaction(function () use ($document) {
            $document->chunks()->delete();
            $document->delete();
        });
        Storage::disk('chatbot')->delete($document->file_path);
        return back()->with('success','PDF document deleted successfully.');
    }

    /**
     * Replace an existing PDF document.
     */
    public function update(Request $request, $id)
    {
        $company = $this->getCompany();
        $request->validate([
            'pdf' => [
                'required',
                'file',
                'mimes:pdf',
                'max:20480',
            ],
        ]);

        $document = ChatbotDocument::where(
            'company_id',
            $company->id
        )->findOrFail($id);

        $file = $request->file('pdf');
        $newFileName = Str::uuid() . '.pdf';
        $directoryPath = "company_{$company->id}";

        $newPath = Storage::disk('chatbot')->putFileAs(
            $directoryPath,
            $file,
            $newFileName
        );

        if (!$newPath) {
            return back()->with(
                'error',
                'Unable to upload replacement PDF.'
            );
        }

        $oldPath = $document->file_path;

        try {
            $document->chunks()->delete();

            $document->update([
                'title' => pathinfo(
                    $file->getClientOriginalName(),
                    PATHINFO_FILENAME
                ),
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $newPath,
                'file_size' => $file->getSize(),
                'status' => 'pending',
                'processing_error' => null,
            ]);

        } catch (Throwable $e) {

            Storage::disk('chatbot')->delete($newPath);

            report($e);

            return back()->with(
                'error',
                'Unable to replace document.'
            );
        }
        Storage::disk('chatbot')->delete($oldPath);

        ProcessChatbotDocument::dispatch($document->id);

        return back()->with(
            'success',
            'PDF replaced successfully. Reprocessing is required.'
        );
    }
}
