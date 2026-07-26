<?php

declare(strict_types=1);

namespace Tims\Zomato;

use GuzzleHttp\ClientInterface;
use Tims\Zomato\Enums\EntityType;
use Tims\Zomato\Enums\Order;
use Tims\Zomato\Enums\Sort;
use Tims\Zomato\Http\HttpClient;

/**
 * Zomato Restaurant API v2.1 client.
 *
 * Auth: pass your API key as the `user-key` header (developer portal).
 * Base URL: https://developers.zomato.com/api/v2.1
 *
 * @see https://www.zomato.com/developer/integration/docs/api-documentation
 */
class ZomatoClient
{
    private HttpClient $http;

    /**
     * @param  array<string, mixed>  $guzzleOptions
     */
    public function __construct(
        string $userKey,
        ?ClientInterface $httpClient = null,
        array $guzzleOptions = [],
        string $baseUrl = HttpClient::BASE_URL,
    ) {
        $this->http = new HttpClient($userKey, $httpClient, $guzzleOptions, $baseUrl);
    }

    public function http(): HttpClient
    {
        return $this->http;
    }

    /**
     * GET /categories — list of restaurant categories.
     *
     * @return array<string, mixed>
     *
     * @throws ApiException
     */
    public function categories(): array
    {
        return $this->http->get('categories');
    }

    /**
     * GET /cities — find Zomato city IDs and details.
     *
     * @param  array{
     *     q?: string|null,
     *     lat?: float|null,
     *     lon?: float|null,
     *     city_ids?: string|list<int|string>|null,
     *     count?: int|null
     * }  $params
     * @return array<string, mixed>
     *
     * @throws ApiException
     */
    public function cities(array $params = []): array
    {
        return $this->http->get('cities', $params);
    }

    /**
     * GET /collections — Zomato collections in a city.
     *
     * @param  array{
     *     city_id?: int|string|null,
     *     lat?: float|null,
     *     lon?: float|null,
     *     count?: int|null
     * }  $params
     * @return array<string, mixed>
     *
     * @throws ApiException
     */
    public function collections(array $params = []): array
    {
        return $this->http->get('collections', $params);
    }

    /**
     * GET /cuisines — cuisines available in a city.
     *
     * @param  array{
     *     city_id?: int|string|null,
     *     lat?: float|null,
     *     lon?: float|null
     * }  $params
     * @return array<string, mixed>
     *
     * @throws ApiException
     */
    public function cuisines(array $params = []): array
    {
        return $this->http->get('cuisines', $params);
    }

    /**
     * GET /establishments — restaurant types in a city.
     *
     * @param  array{
     *     city_id?: int|string|null,
     *     lat?: float|null,
     *     lon?: float|null
     * }  $params
     * @return array<string, mixed>
     *
     * @throws ApiException
     */
    public function establishments(array $params = []): array
    {
        return $this->http->get('establishments', $params);
    }

    /**
     * GET /geocode — location details for coordinates.
     *
     * @return array<string, mixed>
     *
     * @throws ApiException
     */
    public function geocode(float $lat, float $lon): array
    {
        return $this->http->get('geocode', [
            'lat' => $lat,
            'lon' => $lon,
        ]);
    }

    /**
     * GET /locations — search locations by keyword.
     *
     * @param  array{
     *     lat?: float|null,
     *     lon?: float|null,
     *     count?: int|null
     * }  $params
     * @return array<string, mixed>
     *
     * @throws ApiException
     */
    public function locations(string $query, array $params = []): array
    {
        return $this->http->get('locations', array_merge($params, [
            'query' => $query,
        ]));
    }

    /**
     * GET /location_details — Foodie/Nightlife index and top restaurants for a location.
     *
     * @return array<string, mixed>
     *
     * @throws ApiException
     */
    public function locationDetails(int|string $entityId, string|EntityType $entityType): array
    {
        return $this->http->get('location_details', [
            'entity_id' => $entityId,
            'entity_type' => $entityType,
        ]);
    }

    /**
     * GET /restaurant — restaurant details by Zomato restaurant ID.
     *
     * @return array<string, mixed>
     *
     * @throws ApiException
     */
    public function restaurant(int|string $resId): array
    {
        return $this->http->get('restaurant', [
            'res_id' => $resId,
        ]);
    }

    /**
     * GET /dailymenu — daily menu for a restaurant.
     *
     * @return array<string, mixed>
     *
     * @throws ApiException
     */
    public function dailyMenu(int|string $resId): array
    {
        return $this->http->get('dailymenu', [
            'res_id' => $resId,
        ]);
    }

    /**
     * GET /reviews — restaurant reviews.
     *
     * @param  array{
     *     start?: int|null,
     *     count?: int|null
     * }  $params
     * @return array<string, mixed>
     *
     * @throws ApiException
     */
    public function reviews(int|string $resId, array $params = []): array
    {
        return $this->http->get('reviews', array_merge($params, [
            'res_id' => $resId,
        ]));
    }

    /**
     * GET /search — search restaurants.
     *
     * @param  array{
     *     entity_id?: int|string|null,
     *     entity_type?: string|EntityType|null,
     *     q?: string|null,
     *     start?: int|null,
     *     count?: int|null,
     *     lat?: float|null,
     *     lon?: float|null,
     *     radius?: float|null,
     *     cuisines?: string|list<int|string>|null,
     *     establishment_type?: int|string|null,
     *     collection_id?: int|string|null,
     *     category?: string|list<int|string>|null,
     *     sort?: string|Sort|null,
     *     order?: string|Order|null
     * }  $params
     * @return array<string, mixed>
     *
     * @throws ApiException
     */
    public function search(array $params = []): array
    {
        return $this->http->get('search', $params);
    }
}
