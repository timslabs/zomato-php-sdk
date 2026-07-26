# zomato-php-sdk

PHP SDK for the [Zomato Restaurant API](https://www.zomato.com/developer/integration/docs/api-documentation) (v2.1).

## Requirements

- PHP 8.1+ (compatible with 8.1, 8.2, 8.3, and 8.4)
- ext-json
- Guzzle 7

## Installation

```bash
composer require tims/zomato-php-sdk
```

## Authentication

Create an API key in the Zomato developer portal. Every request sends it as the `user-key` header.

```php
use Tims\Zomato\ZomatoClient;

$zomato = new ZomatoClient(getenv('ZOMATO_USER_KEY'));
```

## Usage

```php
use Tims\Zomato\Enums\EntityType;
use Tims\Zomato\Enums\Sort;
use Tims\Zomato\ZomatoClient;

$zomato = new ZomatoClient($userKey);

// Common
$categories = $zomato->categories();
$cities = $zomato->cities(['q' => 'Mumbai', 'count' => 5]);
$collections = $zomato->collections(['city_id' => 3]);
$cuisines = $zomato->cuisines(['city_id' => 3]);
$establishments = $zomato->establishments(['city_id' => 3]);

// Locations
$suggestions = $zomato->locations('Chelsea', ['count' => 10]);
$geo = $zomato->geocode(40.742051, -74.004821);
$details = $zomato->locationDetails(36932, EntityType::Group);

// Restaurants
$restaurant = $zomato->restaurant(16506740);
$menu = $zomato->dailyMenu(16506740);
$reviews = $zomato->reviews(16506740, ['start' => 0, 'count' => 10]);

$results = $zomato->search([
    'entity_id' => 1,
    'entity_type' => EntityType::City,
    'q' => 'pizza',
    'cuisines' => [25, 55],
    'sort' => Sort::Rating,
    'count' => 20,
]);
```

Responses are decoded JSON arrays. HTTP errors throw `Tims\Zomato\ApiException`.

## API coverage

| Method | Endpoint |
|--------|----------|
| `categories()` | `GET /categories` |
| `cities()` | `GET /cities` |
| `collections()` | `GET /collections` |
| `cuisines()` | `GET /cuisines` |
| `establishments()` | `GET /establishments` |
| `geocode()` | `GET /geocode` |
| `locations()` | `GET /locations` |
| `locationDetails()` | `GET /location_details` |
| `restaurant()` | `GET /restaurant` |
| `dailyMenu()` | `GET /dailymenu` |
| `reviews()` | `GET /reviews` |
| `search()` | `GET /search` |

Base URL: `https://developers.zomato.com/api/v2.1`

## Laravel

A Laravel wrapper (`laravel-zomato`) will be published separately once this SDK is stable.

## License

This package is open-sourced software licensed under the [MIT license](LICENSE).

Copyright (c) 2026 TIMS.
