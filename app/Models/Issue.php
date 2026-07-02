<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'mobile_number', 'complaint_details', 
        'complaint_date', 'zone', 'latitude', 'longitude', 'image'
    ];

    public function getImageAttribute($value)
{
    return $value ? asset('storage/' . $value) : null;
}

}

