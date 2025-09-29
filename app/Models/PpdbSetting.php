<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpdbSetting extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'ppdb_title',
        'status',
        'start_date',
        'end_date',
        'registration_link',
        'brochure_path',
        'contact_person',
    ];

    protected $casts = [
        'contact_person' => 'array',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];
}
