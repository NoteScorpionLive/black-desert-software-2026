<?php
declare(strict_types=1);

final class Cfg_Black
{
    public const BUILD = 'gsfu-919cee';
    private const SCORES = ["core" => 8, "utils" => 2, "misc" => 4];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// xbuc-918e
