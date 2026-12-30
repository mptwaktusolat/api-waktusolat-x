<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\api\BaseQueryController;
use App\Models\PrayerZone;
use App\Models\PrayerZoneNext;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;

/**
 * @group ZONES
 *
 * Get prayer time Zones & Location information.
 */
class ZonesController extends BaseQueryController
{
    /**
     * All Zones
     *
     * Return all zones information based on JAKIM Zones. See zones visually at https://peta.waktusolat.app/
     *
     * @return mixed|JsonResponse
     */
    public function index()
    {
        $data = PrayerZone::select('jakim_code as jakimCode', 'negeri', 'daerah')->get();

        return response()->json($data);
    }

    /**
     * All Zones for 2027 (TEMPORARY)
     *
     * FOR TESTING ONLY. DO NOT USE IN PRODUCTION. WILL BE REMOVED.
     *
     * Return all zones information based on JAKIM Zones that was updated for the year 2027. See announcement for details.
     *
     * @return mixed|JsonResponse
     */
    public function zonesNext()
    {
        $data = PrayerZoneNext::select('jakim_code as jakimCode', 'negeri', 'daerah')->get();

        return response()->json($data);
    }

    /**
     * All Zones for the given state
     *
     * Return all zones information based on JAKIM Zones from the given state (Negeri) initial.
     *
     * @urlParam state string required The state (negeri) initial. Eg: `prk` for Perak, `sbh` for Sabah etc.). Example: prk
     */
    public function getByState(string $state)
    {
        $data = PrayerZone::select('jakim_code as jakimCode', 'negeri', 'daerah')
            ->where('jakim_code', 'like', "{$state}%")
            ->get();

        return response()->json($data);
    }

    /**
     * Get zone by GPS coordinates.
     *
     * Return the zone information for the given coordinates.
     *
     * @urlParam lat number required The latitude coordinate. Example: 3.068498
     * @urlParam long number required The longitude coordinate. Example: 101.630263
     *
     * @return mixed|JsonResponse
     */
    public function getZoneFromCoordinate(float $lat, float $lng)
    {
        try {
            $zoneObject = $this->detectZoneFromCoordinate($lat, $lng);

            return response()->json($zoneObject);
        } catch (QueryException $e) {
            $message = $e->errorInfo[2] ?? $e->getMessage();

            return response()->json(['error' => $message], 500);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
