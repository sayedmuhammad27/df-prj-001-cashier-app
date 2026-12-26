<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Financial extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'amount',
        'description',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
