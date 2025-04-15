<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Borrow_requests;


class AdminHomeController extends Controller
{
    public function index()
    {
       
        return view('admin/home');
    }
    public function noAccess()
    {
        return view('errors.403');
    }
}
