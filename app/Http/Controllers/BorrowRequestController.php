<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\Models\Borrow_requests;
use  App\Models\Borrow_request_detail;
use  App\Models\Cart;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BorrowRequestController extends Controller
{
    public function sendRequest(Request $request, $user_id)
    {
        $data = $request->all();
        $borrow_date = $data['borrow_date'];
        $due_date = $data['due_date'];
        if (!empty($borrow_date) && !empty($borrow_date)) {

            $exists = Borrow_requests::where('user_id', $user_id)
                ->where('status', 'pending')
                ->exists();
            if ($exists) {
                return response()->json([
                    'message' => 'Bạn đã có một yêu cầu mượn sách chưa duyệt hãy đợi thêm.',
                ]);
            }

            DB::beginTransaction();
            try {
                $brq = new Borrow_requests();
                $brq->user_id =  $user_id;
                $brq->borrow_date =  $borrow_date;
                $brq->due_date =  $due_date;
                $brq->save();
                DB::commit();

                $id = $brq->id;
                $cart = Cart::where('user_id', $user_id)
                    ->get();
                if ($id) {
                    foreach ($cart as $key => $value) {
                        $brq_detail = new Borrow_request_detail();
                        $brq_detail->borrow_requests_id = $id;
                        $brq_detail->book_id = $value->book_id;
                        $brq_detail->quantity = $value->quantity;
                        $brq_detail->save();
                        $cart = Cart::find($value->id);
                        $cart->delete();
                    }

                    return response()->json([
                        'message' => 'Yêu cầu mượn sách thành công.',
                        'status' => 200
                    ]);
                }
            } catch (Exception $e) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Yêu cầu mượn sách thất bại.',
                ]);
            }
        } else {
            return response()->json([
                'message' => 'Không được bỏ trống ngày mượn hoặc trả.',
            ]);
        }
    }
    public function approved($id)
    {
        $approved = Borrow_requests::where('status', 'approved')
        ->where('user_id', $id  )
        ->join('users as u', 'borrow_requests.user_id', 'u.id')
        ->select('u.name as user_name', 'borrow_requests.*')
        ->get();
        return view('clients.list_approved', compact('approved'));
    }
    public function pending($id)
    {
        $pending = Borrow_requests::where('status', 'pending')
        ->where('user_id', $id  )
        ->join('users as u', 'borrow_requests.user_id', 'u.id')
        ->select('u.name as user_name', 'borrow_requests.*')
        ->get();
        return view('clients.list_pending_request', compact('pending'));
    }
    public function detailRequest($id)
    {
        $detail = Borrow_request_detail::where('borrow_requests_id', $id)
            ->join('book as b', 'Borrow_request_details.book_id', 'b.id')
            ->select('b.name', 'Borrow_request_details.*')
            ->get();
            return view('clients.list_request_detail', compact('detail'));
        }
    public function rejected($id)
    {
        $rejected = Borrow_requests::where('status', 'rejected')
        ->where('user_id', $id  )
        ->join('users as u', 'borrow_requests.user_id', 'u.id')
        ->select('u.name as user_name', 'borrow_requests.*')
        ->get();
        return view('clients.list_rejected', compact('rejected'));
    }
}
