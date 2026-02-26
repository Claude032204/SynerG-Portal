<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function payslips()
    {
        return $this->hasMany(\App\Models\Payslip::class);
    }
}

