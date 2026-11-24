<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LocationSessionTest extends TestCase
{
    public function test_it_saves_current_coordinates_and_requests_a_refresh_when_the_origin_changes()
    {
        $locationId = $this->createDirectoryLocation('Location Test City', 37.7749, -122.4194);

        try {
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
        } finally {
            DB::table('directory_location')->where('id', $locationId)->delete();
        }
    }

    public function test_it_does_not_refresh_when_coordinates_change_but_the_city_does_not()
    {
        $locationId = $this->createDirectoryLocation('Stable Test City', 35.1235, -116.1235);

        try {
            $response = $this->withSession([
                'latitude' => 35.1234,
                'logitude' => -116.1234,
                'current_city' => 'Stable Test City',
            ])->postJson(route('set.location.session'), [
                'latitude' => 35.1235,
                'longitude' => -116.1235,
            ]);

            $response->assertOk()
                ->assertJson(['reload' => false])
                ->assertSessionHas('latitude', 35.1235)
                ->assertSessionHas('logitude', -116.1235);
        } finally {
            DB::table('directory_location')->where('id', $locationId)->delete();
        }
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

    private function createDirectoryLocation($city, $latitude, $longitude)
    {
        return DB::table('directory_location')->insertGetId([
            'directory_id' => 0,
            'country_id' => 0,
            'state_id' => 0,
            'city_id' => 0,
            'address' => '',
            'place' => null,
            'city_name' => $city,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
