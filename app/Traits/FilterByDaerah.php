<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait FilterByDaerah
{
    /**
     * Scope to filter data by current user's daerah
     * Admin utama dapat melihat semua data
     */
    public function scopeFilterByUserDaerah(Builder $query)
    {
        $user = auth()->user();

        // Admin utama bisa melihat semua
        if ($user && $user->is_main_admin) {
            return $query;
        }

        // User biasa hanya bisa melihat daerah mereka
        if ($user && $user->daerah_id) {
            return $query->where('daerah_id', $user->daerah_id);
        }

        return $query;
    }
}
