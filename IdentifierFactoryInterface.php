<?php declare(strict_types=1);
/*
 * This file is part of Ender\Identity.
 *
 * Copyright (c) Galactic-Shrine <support@galactic-shrine.com> and Contributors
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 */
namespace GalacticShrine\Ender\Contracts\Identity;

interface IdentifierFactoryInterface {

    public function Generate(): IdentifierInterface;
    
    public function FromString(string $Value): IdentifierInterface;
}
