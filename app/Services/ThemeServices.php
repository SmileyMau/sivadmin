<?php

namespace App\Services;

use Carbon\Carbon;

class ThemeService
{
    /**
     * Obtiene el tema correspondiente para la fecha actual o una fecha dada.
     */
    public function getActiveTheme(Carbon $date = null): string
    {
        $date = $date ?? Carbon::now();
        $year = $date->year;
        $themes = config('themes.festividades', []);

        foreach ($themes as $themeName => $range) {
            $start = Carbon::createFromFormat('Y-m-d', $year . '-' . $range['inicio'])->startOfDay();
            $end = Carbon::createFromFormat('Y-m-d', $year . '-' . $range['fin'])->endOfDay();

            if ($start->gt($end)) {
               
                if ($date->gte($start) || $date->lte($end->addYear())) {
                    return $themeName;
                }
                continue;
            }
            
            if ($date->between($start, $end)) {
                return $themeName;
            }
        }

        return config('themes.default', 'default');
    }
}
