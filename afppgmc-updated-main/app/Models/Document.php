<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    // Fillable fields for mass assignment
    protected $fillable = [
        'user_id',
        'document_number',
        'title',
        'content',
        'type',
        'file_path',
    ];

    // Relationship: a Document belongs to a User
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
