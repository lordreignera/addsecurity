<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SecurityInquiry extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'message'];
}
