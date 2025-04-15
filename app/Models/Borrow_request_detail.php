<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Borrow_request_detail extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['borrow_requests_id', 'book_id', 'quantity'];
}
