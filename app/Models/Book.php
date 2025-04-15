<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'book';
    protected $timestamp = true;
    protected $fillable = [
        'name', 'price', 'author', 'decription', 'quantity', 
    'category_id', 'factory_id', 'ngay_xuat_ban', 'image', 'status'
    ];
}
