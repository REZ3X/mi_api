<?php

namespace App\Http\Controllers;

use App\Models\Item;

class AnalyticsController extends Controller
{
    /**
     * Return counts grouped by item status.
     */
    public function status()
    {
        $counts = Item::query()
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return response()->json([
            'barangBaik' => (int) ($counts['baik'] ?? 0),
            'barangRusak' => (int) ($counts['rusak'] ?? 0),
            'dilelang' => (int) ($counts['dilelang'] ?? 0),
            'tidakDipakai' => (int) ($counts['tidak dipakai'] ?? 0),
        ]);
    }
}