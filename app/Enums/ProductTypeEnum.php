<?php

namespace App\Enums;

use App\Traits\BaseEnum;

enum ProductTypeEnum: string
{
    use BaseEnum;

    case ACCESSORY = "accessory";
    case GOODS = "goods";
    case PRODUCT = "product";
}
