<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TruckOffer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'truck_id',
        'load_city',
        'unload_city',
        'price',
        'comment',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function truck()
    {
        return $this->belongsTo(Truck::class);
    }
}