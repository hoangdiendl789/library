<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    public function store(Request $request){
        try{
            $data = $request->all();
            $contact = Contact::create([
                'content' => $data['content'],
                'user_email' => Auth::user()->email,
                'user_id' => Auth::id()
            ]);
            return view('clients.contact');
        }catch(Exception $e){
           return redirect()->back();
        }
    }
}
