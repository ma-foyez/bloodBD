<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Area;
use App\Models\District;
use App\Models\Division;
use App\Models\Union;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocationApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_location_collections_return_only_active_items(): void
    {
        $division = Division::query()->create([
            'name' => 'Dhaka',
            'bn_name' => 'ঢাকা',
            'is_active' => true,
        ]);

        Division::query()->create([
            'name' => 'Inactive Division',
            'bn_name' => 'নিষ্ক্রিয় বিভাগ',
            'is_active' => false,
        ]);

        $district = District::query()->create([
            'division_id' => $division->id,
            'name' => 'Dhaka District',
            'bn_name' => 'ঢাকা জেলা',
            'is_active' => true,
        ]);

        District::query()->create([
            'division_id' => $division->id,
            'name' => 'Inactive District',
            'bn_name' => 'নিষ্ক্রিয় জেলা',
            'is_active' => false,
        ]);

        $area = Area::query()->create([
            'district_id' => $district->id,
            'name' => 'Dhamrai',
            'bn_name' => 'ধামরাই',
            'is_active' => true,
        ]);

        Area::query()->create([
            'district_id' => $district->id,
            'name' => 'Inactive Area',
            'bn_name' => 'নিষ্ক্রিয় এলাকা',
            'is_active' => false,
        ]);

        Union::query()->create([
            'area_id' => $area->id,
            'name' => 'Sombhag',
            'bn_name' => 'সোমভাগ',
            'is_active' => true,
        ]);

        Union::query()->create([
            'area_id' => $area->id,
            'name' => 'Inactive Union',
            'bn_name' => 'নিষ্ক্রিয় ইউনিয়ন',
            'is_active' => false,
        ]);

        $this->getJson('/api/locations/divisions')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Dhaka');

        $this->getJson('/api/locations/districts')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Dhaka District');

        $this->getJson('/api/locations/areas')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Dhamrai');

        $this->getJson('/api/locations/unions')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Sombhag');
    }

    public function test_child_endpoints_return_records_by_parent_id(): void
    {
        $division = Division::query()->create([
            'name' => 'Rajshahi',
            'bn_name' => 'রাজশাহী',
            'is_active' => true,
        ]);

        $district = District::query()->create([
            'division_id' => $division->id,
            'name' => 'Natore',
            'bn_name' => 'নাটোর',
            'is_active' => true,
        ]);

        $area = Area::query()->create([
            'district_id' => $district->id,
            'name' => 'Singra',
            'bn_name' => 'সিংড়া',
            'is_active' => true,
        ]);

        $union = Union::query()->create([
            'area_id' => $area->id,
            'name' => 'Hatiandaha',
            'bn_name' => 'হাতিয়ানদহ',
            'is_active' => true,
        ]);

        $this->getJson("/api/locations/districts-by-division/{$division->id}")
            ->assertOk()
            ->assertJsonPath('data.0.id', $district->id);

        $this->getJson("/api/locations/areas-by-district/{$district->id}")
            ->assertOk()
            ->assertJsonPath('data.0.id', $area->id);

        $this->getJson("/api/locations/unions-by-area/{$area->id}")
            ->assertOk()
            ->assertJsonPath('data.0.id', $union->id);
    }

    public function test_compatibility_alias_routes_work(): void
    {
        $division = Division::query()->create([
            'name' => 'Khulna',
            'bn_name' => 'খুলনা',
            'is_active' => true,
        ]);

        $district = District::query()->create([
            'division_id' => $division->id,
            'name' => 'Jessore',
            'bn_name' => 'যশোর',
            'is_active' => true,
        ]);

        $area = Area::query()->create([
            'district_id' => $district->id,
            'name' => 'Sadar',
            'bn_name' => 'সদর',
            'is_active' => true,
        ]);

        Union::query()->create([
            'area_id' => $area->id,
            'name' => 'Arabpur',
            'bn_name' => 'আরবপুর',
            'is_active' => true,
        ]);

        $this->getJson('/api/locations/divisitions')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Khulna');

        $this->getJson("/api/locations/areas/{$district->id}")
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Sadar');

        $this->getJson("/api/locations/unions/{$area->id}")
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Arabpur');
    }
}
