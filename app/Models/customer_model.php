<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class customer_model extends Model
{
    protected $fillable = [
        'name',
        'email',
        'course'
    ];
}
