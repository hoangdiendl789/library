<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\UpdateStatusOrder;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::join('users as u', 'orders.user_id', 'u.id')
            ->select('u.name as user_name', 'orders.*')
            ->orderBy('date', 'DESC')
            ->get();
        return view('admin.order.manager_order', compact('orders'));
    }
    public function update(Request $request, $id)
    {
        $order = Order::where('orders.id', $id)
            ->join('users as u', 'orders.user_id', 'u.id')
            ->select('u.name as user_name', 'u.email as user_email', 'orders.*')
            ->first();
        $name = $order->user_name;
        $email = $order->user_email;
        $data = $request->all();
        $statusOld = $order->status;
        $order->update([
            'status' => $data['status']
        ]);
        switch ($statusOld) {
            case 0:
                $statusOld = "Mới";
                break;
            case 1:
                $statusOld = "Đang giao";
                break;
            case 2:
                $statusOld = "Đã giao";
                break;
            case 3:
                $statusOld = "Bị huỷ";
                break;
        }
        $statusNew = $order->status;
        switch ($statusNew) {
            case 0:
                $statusNew = "Mới";
                break;
            case 1:
                $statusNew = "Đang giao";
                break;
            case 2:
                $statusNew = "Đã giao";
                break;
            case 3:
                $statusNew = "Bị huỷ";
                break;
        }
        $array = [
            'id' => $order->id,
            'name' => $name,
            'truoc' =>  $statusOld,
            'sau' =>  $statusNew
        ];
        Mail::to($email)->send(new UpdateStatusOrder($array));
        return redirect()->route('manager.order');
    }
}
