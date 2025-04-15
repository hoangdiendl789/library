<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrow_return extends Model
{
    use HasFactory;
    protected $table = 'borrow_returns';
    protected $fillable = ['user_id',  'return_date', 'borrow_date', 'approver_user_id' ,'description'];
}
 