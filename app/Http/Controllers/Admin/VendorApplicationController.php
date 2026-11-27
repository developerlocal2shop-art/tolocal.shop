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
        $approved = DB::transaction(function () use ($application, $provisioner) {
            $application = Diectory::whereKey($application->id)->lockForUpdate()->firstOrFail();
            if (
                $application->feature_type !== 'vendor_application'
                || $application->status !== 'Inactive'
                || (string) $application->deleted !== '0'
            ) {
                return false;
            }

            $user = User::whereKey($application->created_by)->lockForUpdate()->firstOrFail();
            if ((int) $user->role_id === 1 || (int) $user->directory_id > 1) {
                abort(409, 'This account is already linked to a vendor.');
            }

            $provisioner->activate($user, $application);

            return true;
        });

        if (!$approved) {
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
                || (string) $application->deleted !== '0'
            ) {
                return false;
            }

            $application->deleted = '1';
            $application->save();

            return true;
        });

        if (!$rejected) {
            return back()->with('error', 'This vendor application has already been reviewed.');
        }

        return back()->with('success', 'Vendor application rejected.');
    }
}
