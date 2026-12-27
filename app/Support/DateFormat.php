<?php

namespace App\Support;

use Carbon\CarbonInterface;

class DateFormat
{
    private const MONTHS_LONG = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    private const MONTHS_SHORT = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    public static function short(?CarbonInterface $date): string
    {
        if ($date === null) {
            return '-';
        }

        return $date->day.' '.self::MONTHS_SHORT[$date->month].' '.$date->year;
    }

    public static function long(?CarbonInterface $date): string
    {
        if ($date === null) {
            return '-';
        }

        return $date->day.' '.self::MONTHS_LONG[$date->month].' '.$date->year;
    }

    public static function monthShort(?CarbonInterface $date): string
    {
        return $date === null ? '-' : self::MONTHS_SHORT[$date->month];
    }

    public static function day(?CarbonInterface $date): string
    {
        return $date === null ? '-' : str_pad((string) $date->day, 2, '0', STR_PAD_LEFT);
    }

    public static function timeRange(?CarbonInterface $start, ?CarbonInterface $end): string
    {
        if ($start === null) {
            return '-';
        }

        $range = $start->format('H.i');

        if ($end !== null) {
            $range .= ' - '.$end->format('H.i');
        }

        return $range.' WITA';
    }
}
