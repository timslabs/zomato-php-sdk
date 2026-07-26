<?php

declare(strict_types=1);

namespace Tims\Zomato\Http;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface;
use Tims\Zomato\ApiException;

/**
 * Low-level HTTP transport for Zomato API v2.1.
 */
final class HttpClient
{
    public const BASE_URL = 'https://developers.zomato.com/api/v2.1';

    private ClientInterface $http;

    /**
     * @param  array<string, mixed>  $guzzleOptions
     */
    public function __construct(
        private readonly string $userKey,
        ?ClientInterface $http = null,
        array $guzzleOptions = [],
        private readonly string $baseUrl = self::BASE_URL,
    ) {
        if ($userKey === '') {
            throw new \InvalidArgumentException('Zomato user-key (API key) is required.');
        }

        $this->http = $http ?? new Client(array_merge([
            'http_errors' => false,
            'timeout' => 30,
            'headers' => [
                'user-key' => $userKey,
                'Accept' => 'application/json',
            ],
        ], $guzzleOptions));
    }

    public function getUserKey(): string
    {
        return $this->userKey;
    }

    public function getBaseUrl(): string
    {
        return rtrim($this->baseUrl, '/');
    }

    /**
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     *
     * @throws ApiException
     */
    public function get(string $path, array $query = []): array
    {
        $url = $this->getBaseUrl().'/'.ltrim($path, '/');

        try {
            $response = $this->http->request('GET', $url, [
                'headers' => [
                    'user-key' => $this->userKey,
                    'Accept' => 'application/json',
                ],
                'query' => $this->normalizeQuery($query),
            ]);
        } catch (GuzzleException $e) {
            throw new ApiException('HTTP request failed: '.$e->getMessage(), 0, previous: $e);
        }

        return $this->decode($response);
    }

    /**
     * @param  array<string, mixed>  $query
     * @return array<string, scalar|list<scalar>>
     */
    private function normalizeQuery(array $query): array
    {
        $out = [];

        foreach ($query as $key => $value) {
            if ($value === null) {
                continue;
            }

            if ($value instanceof \BackedEnum) {
                $out[$key] = $value->value;

                continue;
            }

            if (is_bool($value)) {
                $out[$key] = $value ? 'true' : 'false';

                continue;
            }

            if (is_array($value)) {
                $out[$key] = implode(',', array_map(
                    static fn ($item): string => $item instanceof \BackedEnum
                        ? (string) $item->value
                        : (string) $item,
                    $value,
                ));

                continue;
            }

            $out[$key] = $value;
        }

        return $out;
    }

    /**
     * @return array<string, mixed>
     *
     * @throws ApiException
     */
    private function decode(ResponseInterface $response): array
    {
        $status = $response->getStatusCode();
        $raw = (string) $response->getBody();
        $headers = $response->getHeaders();

        if ($status >= 400) {
            throw new ApiException(
                $raw !== '' ? $raw : 'Zomato API request failed',
                $status,
                $headers,
                $raw,
            );
        }

        if ($raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        if (! is_array($decoded)) {
            throw new ApiException(
                'Unable to decode Zomato API JSON response.',
                $status,
                $headers,
                $raw,
            );
        }

        return $decoded;
    }
}
