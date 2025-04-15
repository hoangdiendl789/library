<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\BorrowReturn\Overdue;
use Illuminate\Http\Request;
use App\Models\Borrow_requests;
use App\Models\Borrow_return;
use App\Models\Borrow_return_detail;
use  App\Models\Borrow_request_detail;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class AdminBorrowReturnController extends Controller
{
    public function ListPendingReturn()
    {
        $borrow_return =Borrow_return::where('status', 'not paid')
        ->join('users as u', 'borrow_returns.user_id', 'u.id')
        ->join('users as ua', 'borrow_returns.approver_user_id', 'ua.id')
        ->select('u.name as name_user', 'ua.name as name_approver', 'borrow_returns.*')
        ->get();
        return view('admin.book_and_return.manager_list_pending_return', compact('borrow_return'));
        
    }
    public function completeReturn($id)
    {
        $borrow_return =Borrow_return::find($id);
        $borrow_return->status = 'complete';
        $borrow_return->return_date = now();
        $borrow_return->save();
        return response()->json(['message'=>'Trả sách thành công'], 200);

    }
    public function  overdueList()
    {
        $borrow_return =Borrow_return::where('due_date', '<', Carbon::now())
        ->where('status', 'not paid')
        ->join('users as u', 'borrow_returns.user_id', 'u.id')
        ->join('users as ua', 'borrow_returns.approver_user_id', 'ua.id')
        ->select('u.name as name_user', 'ua.name as name_approver', 'borrow_returns.*')
        ->get();

        $array = [];
        foreach($borrow_return as $key => $value){
            $due_date = Carbon::parse($value->due_date);
            $number_day = Carbon::now()->diffInDays($due_date);
            $array []= [
                'id' => $value->id ,
                'user_name' => $value->name_user, 
                'approver_name' => $value->name_approver, 
                'borrow_date' => $value->borrow_date, 
                'number_day_overdue' =>  $number_day, 
                'description' => $value->description 
            ];
        }
        return view('admin.book_and_return.list_overdue', compact('array'));
    }
    public function reminderOverdue($id)
    {
        try{
            $borrow_return =Borrow_return::select('u.name', 'u.email', 'borrow_returns.due_date')
            ->join('users as u', 'borrow_returns.user_id', 'u.id')
            -> where('borrow_returns.id', $id)
            ->first();
            $data = [
            'name' => $borrow_return->name,
            'due_date' =>  $borrow_return->due_date,
        ];
        Mail::to($borrow_return->email)->send(new Overdue($data));
        return response()->json(['message'=> 'Đã thông báo tới khách hàng'], 200);

        }catch(Exception $e){
            return response()->json(['message'=> 'Thông báo nhắc nhỡ không thành công']);
        }
        
    }
    public function completes()
    {
        $completes = Borrow_return::where('status', 'complete')
        ->join('users as u', 'borrow_returns.user_id', 'u.id')
        ->join('users as ua', 'borrow_returns.approver_user_id', 'ua.id')
        ->select('u.name as name_user', 'ua.name as name_approver', 'borrow_returns.*')
        ->get();
        return view('admin.book_and_return.list_returnted_complete', compact('completes'));
    }
}
