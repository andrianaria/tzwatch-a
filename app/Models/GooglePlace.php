<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GooglePlace extends Model
{
    use HasFactory;

    protected $fillable = ['place_id', 'name', 'date_connected', 'is_active']; // List of fillable attributes
}
