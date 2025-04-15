<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Count_view;
use Exception;
use Illuminate\Support\Facades\DB;

class CountViewConller extends Controller
{
    public function store($id)
    {
        DB::beginTransaction();
        try{
            $cv = Count_view::where('book_id', $id)->first();
            if( $cv ){
                $cv->view_number =  $cv->view_number + 1;
                $cv->save();
            }else{
                $cv = new Count_view();
                $cv->book_id = $id;
                $cv->view_number = 1;
                $cv->save();
            }
            DB::commit();
            return response()->json([
                'message' => 'Thêm view thành công.'
            ]);
        }catch(Exception $e){
            DB::rollBack();
            return response()->json([
                'message' => 'Thêm view thất bại.'
            ]);
        }
   
    }
}
