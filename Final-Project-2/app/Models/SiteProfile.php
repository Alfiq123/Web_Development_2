<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteProfile extends Model
{
    protected $fillable = [
        'site_name',
        'tagline',
        'about_text',
        'email',
        'phone',
        'address',
        'logo',
    ];
}