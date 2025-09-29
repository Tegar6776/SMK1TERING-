<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    use HasFactory;

    protected $table = 'school_profiles';

    protected $fillable = [
        'name',
        'npsn',
        'address',
        'phone',
        'email',
        'website',
        'headmaster_name',
        'headmaster_welcome',
        'headmaster_image',
        'history',
        'vision',
        'mission',
        'organization_image',
        'accreditation',
    ];
}
