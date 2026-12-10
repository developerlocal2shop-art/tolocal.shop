<?php

namespace Tests\Feature;

use Tests\TestCase;

class BookingRecaptchaTest extends TestCase
{
    public function test_header_booking_requires_recaptcha_response(): void
    {
        $response = $this->postJson(route('appointment.booking.header'), [
            'name' => 'Test User',
            'email' => 'not-an-email',
            'booking_phone' => '9876543210',
        ]);

        $response->assertJsonPath('status', false)
            ->assertJsonPath('message', 'Please complete the reCAPTCHA verification.')
            ->assertJsonValidationErrors(['g-recaptcha-response']);
    }

    public function test_existing_booking_endpoint_does_not_require_recaptcha(): void
    {
        $response = $this->postJson(route('appointment.booking'), [
            'name' => 'Test User',
            'email' => 'not-an-email',
            'booking_phone' => '9876543210',
        ]);

        $response->assertJsonPath('status', false)
            ->assertJsonMissingPath('errors.g-recaptcha-response');
    }
}
