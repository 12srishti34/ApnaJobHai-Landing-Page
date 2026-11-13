<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerInquiry extends Model
{
    protected $fillable =[
        'name',
        'email',
        'mobile',
        'inquiry',
    ];
}
