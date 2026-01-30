<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'concert_id',
        'quantity',
        'total_price',
        'status'
    ];

    public function concert()
    {
        return $this->belongsTo(Concert::class);
    }
}
