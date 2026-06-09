<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaction extends Model
{
    /** @use HasFactory<\Database\Factories\TransactionFactory> */
    use HasFactory;

    protected $fillable = [
        'start_date',
        'end_date',
        'price',
        'amount',
        'status',
        'snap_token',
    ];

    public function customer():BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function item():BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
    public function overdue():HasOne
    {
        return $this->hasOne(Overdue::class);
    }
}
