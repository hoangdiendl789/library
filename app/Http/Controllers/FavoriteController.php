<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\favorite;
use Exception;
use Illuminate\Support\Facades\DB;

class FavoriteController extends Controller
{
    public function index($id)
    {
        $favorite = favorite::where('user_id', $id)
        ->join('book as b', 'favorites.book_id', '=','b.id')
        ->select('b.*', 'favorites.id as id_f')
        ->get();
        return view('clients.book.list_favorite_book', compact('favorite'));
    }
    public function store($book_id, $user_id)
    {
        $fr_exists =favorite::where('user_id' , $user_id)
        ->where('book_id' , $book_id)
        ->exists();
        if(!$fr_exists){
            DB::beginTransaction();
            try{
                $fr = new favorite();
                $fr->book_id = $book_id;
                $fr->user_id = $user_id;
                $fr->save();
                DB::commit();
                return response()->json([
                    'message' => 'Yêu thích thành công.'
                ]);
            }catch(Exception $e){
                DB::rollBack();
                return response()->json([
                    'message' => 'Yêu thích không thành công.'
                ]);
            }
        }else{
            return response()->json([
                'message' => 'Bạn đã yêu thích sách này'
            ]);
        }
     }
     public function delete($id)
     {
       $fv = favorite::find($id);
       if($fv){
         $success = $fv->delete();
         if($success){
            return response()->json([
                'message' => 'Xoá yêu thích thành công'
            ]);
         }else{
            return response()->json([
                'message' => 'Xoá yêu thích không thành công'
            ]);
         }
       }else{
        return response()->json([
            'message' => 'Không tìm thấy sách yêu thích này'
        ]);
       }

     }
}
