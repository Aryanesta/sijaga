<?php

namespace App\Support\Surgicare\Patient;

final class GuideSectionDisplayLetter
{
    /**
     * Maps 1-based list position to a display letter: 1 → A, 2 → B, …, 27 → AA.
     */
    public static function fromListPosition(int $position): string
    {
        $n = max(1, $position);
        $result = '';

        while ($n > 0) {
            $n -= 1;
            $result = chr(97 + ($n % 26)).$result;
            $n = intdiv($n, 26);
        }

        return strtoupper($result);
    }
}
