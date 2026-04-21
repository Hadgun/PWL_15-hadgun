<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanDetail extends Model
{
    public function loan()
    {
        return $this->belongsTo(LoanDetail::class, 'loan_detail_id');
    }
}
