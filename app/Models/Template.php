<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    use HasFactory;
    protected $fillable = [
        'template_name',
        'certificate_title',
        'organization_name',
        'description',
        'logo_path',
        'certificate_date',
        'gender',
        'is_active',
        
    ];
}
