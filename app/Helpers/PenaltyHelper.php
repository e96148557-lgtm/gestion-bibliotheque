<?php

namespace App\Helpers;

class PenaltyHelper
{
    public static function calculatePenalty($expectedReturnDate, $actualReturnDate, $ratePerDay = 100)
    {
        $expected = \Carbon\Carbon::parse($expectedReturnDate);
        $actual = \Carbon\Carbon::parse($actualReturnDate);
        if ($actual->lessThanOrEqualTo($expected)) {
            return 0;
        }
        $daysLate = $expected->diffInDays($actual);
        return $daysLate * $ratePerDay;
    }
}
