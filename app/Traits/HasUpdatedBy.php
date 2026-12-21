<?php

namespace App\Traits;

use App\Models\User;


trait HasUpdatedBy
{

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}