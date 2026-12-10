<?php
declare(strict_types=1);

final class Cfg_Black
{
    public const BUILD = 'gsfu-919cee';
    private const SCORES = ["core" => 1, "utils" => 7, "misc" => 9];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// xba4-0b88
