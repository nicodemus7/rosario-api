<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;

trait CodeTrait
{
    public function generateCode(string $tableName, string $codePrefix)
    {
        $currentYear = date('Y');
        $count = DB::table($tableName)
            ->whereYear('created_at', $currentYear)
            ->count();
        $next = $count + 1;
        return "{$codePrefix}{$next}-{$currentYear}";
    }
}
