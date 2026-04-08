<?php

namespace App\Http\Controllers\Api;

use App\Models\Area;
use App\Models\District;
use App\Models\Division;
use App\Models\Union;
use Illuminate\Http\JsonResponse;

class LocationController extends ApiController
{
    /**
     * Get all divisions.
     */
    public function getDivisions(): JsonResponse
    {
        $divisions = Division::active()->get(['id', 'name', 'bn_name', 'url']);

        return $this->successResponse($divisions, 'Divisions retrieved successfully.');
    }

    /**
     * Get all districts.
     */
    public function getDistricts(): JsonResponse
    {
        $districts = District::active()
            ->get(['id', 'division_id', 'name', 'bn_name', 'url']);

        return $this->successResponse($districts, 'Districts retrieved successfully.');
    }

    /**
     * Get all areas.
     */
    public function getAreas(): JsonResponse
    {
        $areas = Area::active()
            ->get(['id', 'district_id', 'name', 'bn_name', 'url']);

        return $this->successResponse($areas, 'Areas retrieved successfully.');
    }

    /**
     * Get all unions.
     */
    public function getUnions(): JsonResponse
    {
        $unions = Union::active()
            ->get(['id', 'area_id', 'name', 'bn_name', 'url']);

        return $this->successResponse($unions, 'Unions retrieved successfully.');
    }

    /**
     * Get districts by division ID.
     */
    public function getDistrictsByDivision(int $divisionId): JsonResponse
    {
        $districts = District::active()
            ->where('division_id', $divisionId)
            ->get(['id', 'division_id', 'name', 'bn_name', 'url']);

        return $this->successResponse($districts, 'Districts retrieved successfully.');
    }

    /**
     * Get areas by district ID.
     */
    public function getAreasByDistrict(int $districtId): JsonResponse
    {
        $areas = Area::active()
            ->where('district_id', $districtId)
            ->get(['id', 'district_id', 'name', 'bn_name', 'url']);

        return $this->successResponse($areas, 'Areas retrieved successfully.');
    }

    /**
     * Get unions by area ID.
     */
    public function getUnionsByArea(int $areaId): JsonResponse
    {
        $unions = Union::active()
            ->where('area_id', $areaId)
            ->get(['id', 'area_id', 'name', 'bn_name', 'url']);

        return $this->successResponse($unions, 'Unions retrieved successfully.');
    }

    /**
     * Compatibility alias for misspelled method naming.
     */
    public function getDivisition(): JsonResponse
    {
        return $this->getDivisions();
    }

    /**
     * Compatibility alias for alternative naming.
     */
    public function getAreaByDistricts(int $districtId): JsonResponse
    {
        return $this->getAreasByDistrict($districtId);
    }

    /**
     * Compatibility alias for alternative naming.
     */
    public function getUnionbyArea(int $areaId): JsonResponse
    {
        return $this->getUnionsByArea($areaId);
    }
}
