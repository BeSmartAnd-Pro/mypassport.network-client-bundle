<?php

declare(strict_types=1);

namespace BeSmartAndPro\MyPassport\Symfony;

use Symfony\Component\HttpKernel\Bundle\Bundle;

final class MyPassportClientBundle extends Bundle
{
    public function getPath(): string
    {
        return dirname(__DIR__);
    }
}
