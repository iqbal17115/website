<?php

namespace App\Enums;

use App\Traits\BaseEnum;

enum CertificateClientTypeEnum: string
{
    use BaseEnum;

    case CERTIFICATE = "certificate";
    case CLIENT = "client";
}
