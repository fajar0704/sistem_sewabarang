<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Overdue extends Model
{
    use HasFactory;

    public function customer():BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function trans():BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }
}
