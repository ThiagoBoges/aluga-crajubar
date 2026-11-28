<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\GeocodingException;
use App\Exceptions\LocationNotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Requests\GeocodeAddressRequest;
use App\Models\Imovel;
use App\Services\NominatimGeocodingService;
use Illuminate\Http\JsonResponse;

class PropertyLocationController extends Controller
{
    public function geocode(GeocodeAddressRequest $request, NominatimGeocodingService $geocoding): JsonResponse
    {
        try {
            return response()->json([
                'location' => $geocoding->geocode($request->string('address')->toString()),
            ]);
        } catch (LocationNotFoundException $exception) {
            return response()->json(['message' => $exception->getMessage()], 404);
        } catch (GeocodingException $exception) {
            return response()->json(['message' => $exception->getMessage()], 503);
        }
    }

    public function show(Imovel $imovel): JsonResponse
    {
        if ($imovel->latitude === null || $imovel->longitude === null) {
            return response()->json(['message' => 'A localização deste imóvel ainda não está disponível.'], 404);
        }

        $latitude = $imovel->latitude;
        $longitude = $imovel->longitude;

        return response()->json([
            'imovel_id' => $imovel->id,
            'title' => $imovel->titulo,
            'location' => [
                'address' => implode(', ', array_filter([$imovel->endereco, $imovel->bairro, $imovel->cidade])),
                'latitude' => $latitude,
                'longitude' => $longitude,
                'map_url' => 'https://www.openstreetmap.org/?mlat='.$latitude.'&mlon='.$longitude.'#map=18/'.$latitude.'/'.$longitude,
                'provider' => 'OpenStreetMap',
                'attribution' => '© OpenStreetMap contributors',
            ],
        ]);
    }
}
