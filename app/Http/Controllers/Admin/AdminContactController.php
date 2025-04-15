<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\FeedbackContact;
use App\Mail\UpdateStatusOrder;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdminContactController extends Controller
{
    public function index(){
        $contacts = Contact::join('users as u', 'contacts.user_id', 'u.id')
        ->select('u.name as user_name', 'contacts.*')
        ->orderBy('created_at', 'DESC')
        ->get();
        return view('admin.contact.manager_contact', compact('contacts'));
    }
    public function update(Request $request,$id){
        $contacts = Contact::join('users as u', 'contacts.user_id', 'u.id')
                    ->where('contacts.id', $id)
                    ->select('u.name as user_name', 'contacts.*')
                    ->first();
            $array = [
                'name' => $contacts->user_name,
                'content' =>  $contacts->content,
                'content_feedback' =>  $request->input('content')
            ];
            Mail::to($contacts->user_email)->send(new FeedbackContact($array));
            $contacts->update([
                'status' => 1
            ]);
            return redirect()->route('list.contacts');
    }
}
