<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\GooglePlace;

class GooglePlacesService
{
    public static function isValidGooglePlaceId($placeId)
    {
        $apiKey = config('services.google.api_key');

        // How to get Place ID: https://developers.google.com/maps/documentation/javascript/examples/places-placeid-finder
        $url = "https://maps.googleapis.com/maps/api/place/details/json?place_id=$placeId&key=$apiKey";

        // Make a GET request to the Google Places API
        $response = Http::get($url);

        if ($response->successful()) {
            $data = $response->json();
            // Check if the response contains valid place data
            if (isset($data['status']) && $data['status'] === 'OK' && isset($data['result']['name'])) {
                return [
                    'valid' => true,
                    'name' => $data['result']['name'],
                ];
            }
        }

        return [
            'valid' => false,
            'name' => null,
        ]; // Request failed, or the place ID is not valid
    }

    public static function getReviewsFromGooglePlace($placeId)
    {
        $apiKey = config('services.google.api_key');
        $googlePlace = GooglePlace::where('place_id', $placeId)->first();
        $reviews = [];
        $nextPageToken = null;

        if ($googlePlace) {
            do {
                // Call the Google Places API to fetch reviews
                $response = Http::get("https://maps.googleapis.com/maps/api/place/details/json", [
                    'place_id' => $placeId,
                    'fields' => 'reviews',
                    'key' => $apiKey,
                    'pagetoken' => $nextPageToken,
                ]);

                $result = $response->json('result');
                if (isset($result['reviews'])) {
                    $reviews = array_merge($reviews, $result['reviews']);
                }


                $nextPageToken = $result['next_page_token'] ?? null;
            } while ($nextPageToken);
        }
        return $reviews;
    }
}
