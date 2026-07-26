<?php

declare(strict_types=1);

namespace Tims\Zomato\Enums;

enum Sort: string
{
    case Cost = 'cost';
    case Rating = 'rating';
    case RealDistance = 'real_distance';
}
