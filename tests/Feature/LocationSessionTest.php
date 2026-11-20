<?php

namespace Tests\Feature;

use Tests\TestCase;

class LocationSessionTest extends TestCase
{
    public function test_it_saves_current_coordinates_and_requests_a_refresh_when_the_origin_changes()
    {
        $response = $this->withSession([
            'latitude' => 0,
            'logitude' => 0,
        ])->postJson(route('set.location.session'), [
            'latitude' => 37.7749,
            'longitude' => -122.4194,
        ]);

        $response->assertOk()
            ->assertJson(['reload' => true])
            ->assertSessionHas('latitude', 37.7749)
            ->assertSessionHas('logitude', -122.4194);
    }

    public function test_it_preserves_a_manually_selected_city_as_the_active_origin()
    {
        $response = $this->withSession([
            'location_selection_source' => 'manual',
            'url_latitude' => 40.7128,
            'url_longitude' => -74.006,
        ])->postJson(route('set.location.session'), [
            'latitude' => 37.7749,
            'longitude' => -122.4194,
        ]);

        $response->assertOk()
            ->assertJson(['reload' => false])
            ->assertSessionHas('latitude', 37.7749)
            ->assertSessionHas('url_latitude', 40.7128)
            ->assertSessionHas('url_longitude', -74.006);
    }

    public function test_it_rejects_coordinates_outside_geographic_ranges()
    {
        $this->postJson(route('set.location.session'), [
            'latitude' => 91,
            'longitude' => 181,
        ])->assertUnprocessable();
    }
}
