<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Diectory;
use App\Services\VendorAccountProvisioner;
use Illuminate\Support\Facades\DB;

class VendorApplicationController extends Controller
{
    public function index()
    {
        $applications = Diectory::with(['applicationUser', 'directoryContact', 'directoryLocation'])
            ->where('feature_type', 'vendor_application')
            ->where('status', 'Inactive')
            ->latest('id')
            ->paginate(20);

        return view('admin.vendor-applications.index', compact('applications'));
    }

    public function approve(Diectory $application, VendorAccountProvisioner $provisioner)
    {
        $approvalResult = DB::transaction(function () use ($application, $provisioner) {
            $application = Diectory::whereKey($application->id)->lockForUpdate()->firstOrFail();
            if (
                $application->feature_type !== 'vendor_application'
                || $application->status !== 'Inactive'
            ) {
                return 'already_reviewed';
            }

            $user = User::whereKey($application->created_by)->lockForUpdate()->firstOrFail();
            if (
                (int) $user->directory_id > 1
                && (int) $user->directory_id !== (int) $application->id
            ) {
                return 'already_linked';
            }

            $provisioner->activate($user, $application);

            return 'approved';
        });

        if ($approvalResult === 'already_linked') {
            return back()->with('error', 'This account is already linked to a vendor.');
        }

        if ($approvalResult !== 'approved') {
            return back()->with('error', 'This vendor application has already been reviewed.');
        }

        return back()->with('success', 'Vendor application approved and vendor access enabled.');
    }

    public function reject(Diectory $application)
    {
        $rejected = DB::transaction(function () use ($application) {
            $application = Diectory::whereKey($application->id)->lockForUpdate()->firstOrFail();
            if (
                $application->feature_type !== 'vendor_application'
                || $application->status !== 'Inactive'
            ) {
                return false;
            }

            $user = User::whereKey($application->created_by)->lockForUpdate()->firstOrFail();
            $application->status = 'Inactive';
            //$application->deleted = '1';
            $application->save();
            $user->directory_id = 0;
            $user->save();

            return true;
        });

        if (!$rejected) {
            return back()->with('error', 'This vendor application has already been reviewed.');
        }

        return back()->with('success', 'Vendor application rejected.');
    }
}
