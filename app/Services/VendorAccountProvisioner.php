<?php

namespace App\Services;

use App\Helpers\Helper;
use App\Models\Diectory;
use App\Models\PlanFeatures;
use App\Models\PlanSubscription;
use App\Models\PlanSubscriptionUsage;
use App\Models\Plans;
use App\Models\User;
use App\Models\VModule;
use App\Models\VPermission;
use App\Models\VRole;

class VendorAccountProvisioner
{
    public function assignFreePackage(Diectory $directory): void
    {

        $packagedata = Plans::where('slug', '=', 'free')->first();
		$planid = $packagedata->id;
		$package_name = $packagedata->name;

		$PlanSubscription = new PlanSubscription();
		$PlanSubscription->subscriber_type    =   'App\Models\User';
		$PlanSubscription->subscriber_id    =   $directory->id;
		$PlanSubscription->plan_id    =   $planid;
		$PlanSubscription->slug     =   Helper::getSeoUrl($package_name);
		$PlanSubscription->name    =   $package_name;
		$PlanSubscription->save();
		$subscriptionid = $PlanSubscription->id;

		$features = PlanFeatures::query()->where('plan_id', $planid)->select(['id', 'slug', 'value'])->get();

		if ($features->isNotEmpty()) {
			$usageRows = $features->map(function ($feature) use ($subscriptionid) {
				return [
					'subscription_id' => $subscriptionid,
					'feature_id' => $feature->id,
					'name' => $feature->slug,
					'used' => $feature->value ?? 0,
					'created_at' => now(),
					'updated_at' => now(),
				];
			})->all();
			PlanSubscriptionUsage::insert($usageRows);
		}
        // $freePlan = Plans::where('slug', 'free')->firstOrFail();
        // $subscription = PlanSubscription::where('subscriber_type', User::class)
        //     ->where('subscriber_id', $directory->id)
        //     ->where('plan_id', $freePlan->id)
        //     ->first();
        // if (!$subscription) {
        //     $subscription = new PlanSubscription();
        //     $subscription->subscriber_type = User::class;
        //     $subscription->subscriber_id = $directory->id;
        //     $subscription->plan_id = $freePlan->id;
        // }
        // $subscription->slug = $freePlan->slug;
        // $subscription->name = $freePlan->name;
        // $subscription->save();

        // foreach (PlanFeatures::where('plan_id', $freePlan->id)->get() as $feature) {
        //     PlanSubscriptionUsage::updateOrCreate(
        //         [
        //             'subscription_id' => $subscription->id,
        //             'feature_id' => $feature->id,
        //         ],
        //         [
        //             'name' => $feature->slug,
        //             'used' => $feature->value ?? 0,
        //         ]
        //     );
        // }

    }

    public function activate(User $user, Diectory $directory): void
    {
        $vendorRole = VRole::where('slug', 'vendor')->firstOrFail();
        //dd($vendorRole);
        $moduleSlugs = [
            'reports',
            'company-info',
            'products',
            'offers',
            'orders',
            'directory-own-tags',
            'coupons',
            'gift-voucher',
            'products-discount',
            'booking',
            'permission',
            'role',
            'mail',
            'offline-reports',
            'trademarks',
            'shopping-card',
            'blogs',
            'events',
            'advertisement',
        ];
        $permissionSlugs = ['add', 'edit', 'delete', 'update', 'view', 'status', 'download'];
        $modules = VModule::whereIn('slug', $moduleSlugs)->pluck('id');
        $permissions = VPermission::whereIn('slug', $permissionSlugs)->pluck('id');

        abort_unless(
            $modules->count() === count($moduleSlugs) && $permissions->count() === count($permissionSlugs),
            500,
            'Vendor access is not configured.'
        );

        $directory->status = 'Active';
        // $directory->deleted = '0';
        // $directory->feature_type = 'none';
        $directory->save();

        $user->directory_id = $directory->id;
        $user->role_id = 1;
        $user->user_type = 'vendor';
        $user->profile_status = 1;
        $user->save();
        $user->roles()->syncWithoutDetaching([$vendorRole->id]);
        $user->modules()->syncWithoutDetaching($modules);
        $user->permissions()->syncWithoutDetaching($permissions);
        $this->assignFreePackage($directory);
    }
}
