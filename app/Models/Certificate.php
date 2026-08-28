<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;
    protected $fillable = ['student_id', 'template_id', 'cert_barcode'];

    public function student(){
    
        return $this->belongsTo(Student::class);
    }

    public function template(){
    
        return $this->belongsTo(Template::class);
    }
}
