<?php

declare(strict_types=1);

namespace Tims\Zomato\Tests;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Tims\Zomato\ApiException;
use Tims\Zomato\Enums\EntityType;
use Tims\Zomato\Enums\Sort;
use Tims\Zomato\ZomatoClient;

final class ZomatoClientTest extends TestCase
{
    public function test_categories_sends_user_key_header(): void
    {
        $history = [];
        $client = $this->clientWithMock([
            new Response(200, ['Content-Type' => 'application/json'], '{"categories":[]}'),
        ], $history);

        $result = $client->categories();

        $this->assertSame(['categories' => []], $result);
        $this->assertCount(1, $history);
        $request = $history[0]['request'];
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame('/api/v2.1/categories', $request->getUri()->getPath());
        $this->assertSame('test-api-key', $request->getHeaderLine('user-key'));
        $this->assertSame('application/json', $request->getHeaderLine('Accept'));
    }

    public function test_search_builds_query_string(): void
    {
        $history = [];
        $client = $this->clientWithMock([
            new Response(200, ['Content-Type' => 'application/json'], '{"restaurants":[]}'),
        ], $history);

        $client->search([
            'entity_id' => 1,
            'entity_type' => EntityType::City,
            'q' => 'pizza',
            'cuisines' => [25, 55],
            'sort' => Sort::Rating,
            'count' => 10,
        ]);

        $query = $history[0]['request']->getUri()->getQuery();
        parse_str($query, $params);

        $this->assertSame('1', $params['entity_id']);
        $this->assertSame('city', $params['entity_type']);
        $this->assertSame('pizza', $params['q']);
        $this->assertSame('25,55', $params['cuisines']);
        $this->assertSame('rating', $params['sort']);
        $this->assertSame('10', $params['count']);
    }

    public function test_restaurant_requires_res_id(): void
    {
        $history = [];
        $client = $this->clientWithMock([
            new Response(200, ['Content-Type' => 'application/json'], '{"id":123}'),
        ], $history);

        $result = $client->restaurant(123);

        $this->assertSame(['id' => 123], $result);
        parse_str($history[0]['request']->getUri()->getQuery(), $params);
        $this->assertSame('123', $params['res_id']);
    }

    public function test_http_error_throws_api_exception(): void
    {
        $history = [];
        $client = $this->clientWithMock([
            new Response(403, [], '{"code":403,"status":"Forbidden"}'),
        ], $history);

        $this->expectException(ApiException::class);
        $this->expectExceptionCode(403);

        $client->categories();
    }

    public function test_locations_and_geocode_paths(): void
    {
        $history = [];
        $client = $this->clientWithMock([
            new Response(200, ['Content-Type' => 'application/json'], '{"location_suggestions":[]}'),
            new Response(200, ['Content-Type' => 'application/json'], '{"locality":{}}'),
            new Response(200, ['Content-Type' => 'application/json'], '{"entity_id":1}'),
        ], $history);

        $client->locations('Chelsea', ['count' => 5]);
        $client->geocode(40.74, -74.00);
        $client->locationDetails(36932, EntityType::Group);

        $this->assertSame('/api/v2.1/locations', $history[0]['request']->getUri()->getPath());
        $this->assertSame('/api/v2.1/geocode', $history[1]['request']->getUri()->getPath());
        $this->assertSame('/api/v2.1/location_details', $history[2]['request']->getUri()->getPath());
    }

    /**
     * @param  list<Response>  $responses
     * @param  list<array<string, mixed>>  $history
     */
    private function clientWithMock(array $responses, array &$history): ZomatoClient
    {
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($history));

        return new ZomatoClient(
            userKey: 'test-api-key',
            httpClient: new Client(['handler' => $stack, 'http_errors' => false]),
        );
    }
}
