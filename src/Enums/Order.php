<?php

declare(strict_types=1);

namespace Tims\Zomato\Enums;

enum Order: string
{
    case Asc = 'asc';
    case Desc = 'desc';
}
