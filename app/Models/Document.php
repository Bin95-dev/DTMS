<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $table = 'documents';
    
    protected $fillable = [
        'requisitioner',
        'title',
        'content',
        'type',
        'remarks',
        'file_path', 
        'file_type'
    ];
}
