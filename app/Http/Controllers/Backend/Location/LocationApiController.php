<?php

declare(strict_types=1);

namespace App\Http\Controllers\Backend\Location;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\District;
use App\Models\Division;
use Illuminate\Http\JsonResponse;

class LocationApiController extends Controller
{
    public function getDistricts(Division $division): JsonResponse
    {
        return response()->json($division->districts()->active()->select('id', 'name')->get());
    }

    public function getAreas(District $district): JsonResponse
    {
        return response()->json($district->areas()->active()->select('id', 'name')->get());
    }

    public function getUnions(Area $area): JsonResponse
    {
        return response()->json($area->unions()->active()->select('id', 'name')->get());
    }
}
