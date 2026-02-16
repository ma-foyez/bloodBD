<?php

declare(strict_types=1);

namespace App\Http\Controllers\Backend\Location;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\District;
use App\Models\Division;
use App\Models\Union;
use Illuminate\Http\JsonResponse;

class LocationApiController extends Controller
{
    public function getDistricts(Division $division): JsonResponse
    {
        return response()->json($division->districts()->select('id', 'name')->get());
    }

    public function getAreas(District $district): JsonResponse
    {
        return response()->json($district->areas()->select('id', 'name')->get());
    }

    public function getUnions(Area $area): JsonResponse
    {
        return response()->json($area->unions()->select('id', 'name')->get());
    }
}
