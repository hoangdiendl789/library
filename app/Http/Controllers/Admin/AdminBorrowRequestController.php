<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Borrow_requests;
use App\Models\Borrow_return;
use App\Models\Borrow_return_detail;
use  App\Models\Borrow_request_detail;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AdminBorrowRequestController extends Controller
{
    public function index()
    {
        $requests = Borrow_requests::where('status', 'pending')
            ->join('users as u', 'Borrow_requests.user_id', '=', 'u.id')
            ->select('Borrow_requests.*', 'Borrow_requests.id as id_brq', 'u.*')
            ->orderBy('Borrow_requests.created_at', 'ASC')
            ->get();
        return view('admin/request/manager_request', compact('requests'));
    }
    public function showRequestDetail($id)
    {
        $requests_detail = Borrow_request_detail::where('borrow_requests_id', $id)
            ->join('book as b', 'Borrow_request_details.book_id', 'b.id')
            ->select('b.name', 'Borrow_request_details.*')
            ->get();
        return view('admin.request.manager_detail_request', compact('requests_detail'));
    }

    public function approve(Request $request, $id)
    {
        //kiem tra xem brdt co ton tai kh
        $exists_brd = Borrow_request_detail::where('borrow_requests_id', $id)
            ->exists();
        if (!$exists_brd) {
            return response()->json(['message' => 'Danh sách yêu cầu duyệt rỗng hãy huỷ bỏ yêu cầu.'], 221);
        }

        $exists = Borrow_requests::where('id', $id)
            ->where('status', 'approved')
            ->exists();
        if ($exists) {
            return response()->json(['message' => 'Yêu cầu đã được duyệt vui lòng không spam.']);
        }
        $approver_user_id = Auth::id();
        $description = $request->description;
        DB::beginTransaction();
        try {
            //cap nhat trang thai
            $borrow_requests = Borrow_requests::findOrFail($id);
            $borrow_requests->status = 'approved';
            $borrow_requests->save();

            //them du lieu vao bang borrow_return
            $br = new Borrow_return();
            $br->user_id = $borrow_requests->user_id;
            $br->borrow_date = $borrow_requests->borrow_date;
            $br->due_date = $borrow_requests->due_date;
            $br->description = $description;
            $br->approver_user_id = $approver_user_id;
            $br->save();
            DB::commit();

            $id_br = $br->id;

            // vao bang borrow_return_detail lay du lieu
            $brqd = Borrow_request_detail::where('borrow_requests_id', $id)
                ->get();

            if ($brqd) {
                $data = [];
                foreach ($brqd as $key => $value) {
                    $data[] =  [
                        'borrow_return_id' =>  $id_br,
                        'book_id' => $value->book_id,
                        'quantity' => $value->quantity,
                    ];
                }
                $brtd = Borrow_return_detail::insert($data);
            }
            DB::commit();
            return response()->json(['message' => 'Đã duyệt yêu cầu mượn.'], 200);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Yêu cầu mượn duyệt không thành công.'], 500);
        }
    }
//từ chối cho mượn danh sách
    public function reject(Request $request ,$id)
    {
        $description = $request->description;
        $request = Borrow_requests::findOrFail($id);
        $request->status = 'rejected';
        $request->description = $description;
        $request->save();
        return response()->json(['message' => 'Yêu cầu mượn đã bị từ chối.']);

    }
//từ chối  một sách cụ thể
    public function borrowRequestDetailReject($id)
    {
        $request = Borrow_request_detail::find($id);
        $request->delete();
        return response()->json(['message' => 'Đã bỏ thành công.'], 200);
    }
}
