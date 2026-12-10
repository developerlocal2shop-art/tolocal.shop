<?php

namespace Tests\Unit;

use App\Models\PlanSubscription;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\TestCase;

class PlanSubscriptionTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_active_paypal_subscription_does_not_expire_at_its_initial_billing_date(): void
    {
        Carbon::setTestNow('2026-12-09 12:00:00');
        $subscription = new PlanSubscription();
        $subscription->type = 'recurring';
        $subscription->paypal_subscription_id = 'I-TEST';
        $subscription->statuss = 'active';
        $subscription->ends_at = '2026-09-09 12:00:00';

        $this->assertFalse($subscription->isExpired());
    }

    public function test_manual_subscription_expires_using_its_assigned_end_date(): void
    {
        Carbon::setTestNow('2026-12-09 12:00:00');
        $subscription = new PlanSubscription();
        $subscription->ends_at = '2026-09-09 12:00:00';

        $this->assertTrue($subscription->isExpired());

        $subscription->ends_at = '2027-03-09 12:00:00';
        $this->assertFalse($subscription->isExpired());
    }

    public function test_cancelled_paypal_subscription_is_expired(): void
    {
        $subscription = new PlanSubscription();
        $subscription->type = 'recurring';
        $subscription->paypal_subscription_id = 'I-TEST';
        $subscription->statuss = 'cancelled';

        $this->assertTrue($subscription->isExpired());
    }
}
