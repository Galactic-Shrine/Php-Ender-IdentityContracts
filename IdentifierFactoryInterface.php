<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Contracts\Identity;

interface IdentifierFactoryInterface
{
    public function Generate(): IdentifierInterface;
    public function FromString(string $Value): IdentifierInterface;
}
