<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;
use Exception;
use Illuminate\Support\Facades\DB;

class FeedbackController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create(Request $request, $book_id, $user_id)
    {
        $fb = Feedback::where('user_id', $user_id)
        ->where('book_id', $book_id)
        ->get();
        if($fb->isEmpty()){
            $comment = $request->all()['comment'];
            return view('clients.feedback_rating', compact('book_id', 'user_id', 'comment'));
        }else{
            return redirect()->back()->withErrors(['error' => 'Mỗi khách hàng chỉ được đánh giá một lần']);

        }
      
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $book_id, $user_id, $comment)
    {
        $rating = $request->all()['rating'];
        DB::beginTransaction();
        try{
            $fb = Feedback::create([
                'book_id' =>$book_id,
                'user_id' =>$user_id,
                'comment' =>$comment,
                'rating' => $rating,
             ]);
             DB::commit();
             return redirect()->route('book-detail', ['id' => $book_id])->withErrors(['error' => 'Thêm bình luận thành công']);
        }catch(Exception $e){
            DB::rollBack();
            return redirect()->route('book-detail', ['id' => $book_id])->withErrors(['error' => 'Thêm bình luận không thành công']);
        }
       
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
