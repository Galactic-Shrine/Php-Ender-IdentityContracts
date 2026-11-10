<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Contracts\Identity;

interface IdentifierInterface extends \Stringable
{
    public function GetType(): string;
    public function ToStorageString(): string;
}
