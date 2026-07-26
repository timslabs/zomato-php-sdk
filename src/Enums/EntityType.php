<?php

declare(strict_types=1);

namespace Tims\Zomato\Enums;

enum EntityType: string
{
    case City = 'city';
    case Subzone = 'subzone';
    case Zone = 'zone';
    case Landmark = 'landmark';
    case Metro = 'metro';
    case Group = 'group';
}
