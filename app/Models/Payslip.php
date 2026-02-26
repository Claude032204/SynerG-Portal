<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payslip extends Model
{
    public function employee()
    {
        return $this->belongsTo(\App\Models\Employee::class);
    }
}
