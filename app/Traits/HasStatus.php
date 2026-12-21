<?php

namespace App\Traits;

use App\Models\Status;

trait HasStatus
{

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function statusDetail()
    {
        return $this->belongsTo(Status::class);
    }

    // public function scopeActive($query)
    // {
    //     return $query->where('status_id', '=', Status::active()->id);
    // }
}
