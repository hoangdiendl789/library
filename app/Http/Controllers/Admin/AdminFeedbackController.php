<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feedback;
use Exception;

class AdminFeedbackController extends Controller
{
    public function feedback($id){
        $feedback = Feedback::where('book_id', $id)
        ->join('book as b', 'feedback.book_id', 'b.id')
        ->join('users as u', 'feedback.user_id', 'u.id')
        ->select('b.name as book_name', 'u.name as user_name', 'feedback.*')
        ->orderBy('created_at', 'DESC')
        ->get();
        return view('admin.book.manager_comment', compact('feedback'));
    }
    public function remove($id)
    {
        try{
            $comment = Feedback::find($id);
            $comment->delete();
            return response()->json(['message' => 'Xoá đánh giá thành công.']);
        }catch(Exception $e){
            return response()->json(['message' => 'Xoá đánh giá không thành công.']);
        }
        
    }
}
