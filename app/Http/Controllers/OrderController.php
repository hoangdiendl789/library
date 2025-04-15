<?php

namespace App\Http\Controllers;

use App\Mail\SuccessOrder;
use App\Models\Book;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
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
    public function historyOrder($user_id)
    {
        $order = Order::where('user_id', $user_id)
        ->join('users as u', 'orders.user_id', 'u.id')
        ->select('u.name as user_name', 'orders.*')
        ->orderBy('date', 'DESC')
        ->get();
        return view('clients.manager_history_order.order', compact('order'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }
    public function showResultOrder()
    {
        return view('clients.order.result_order');
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try{
        $carts = Cart::where('user_id', Auth::id())
        ->join('book as b', 'carts.book_id', '=', 'b.id')
        ->select('b.id as book_id', 'b.price as book_price', 'b.name as book_name','carts.quantity', 'carts.id as id_cart')
        ->get();
        $time = now()->format('Y-m-d H:i:s');
        $data = $request->all();
        $order = Order::create([
            'user_id' => Auth::id(),
            'guest_name' => $data['guest_name'],
            'total' => $data['total'],
            'address' => $data['address'],
            'phone' => $data['phone'],
            'date' => $time,
            'note' => $data['note'],
            'email' => $data['email'],
            'payment' => $data['payment']
        ]);
        foreach($carts as $key => $value){
            $orderDetail = OrderDetail::create([
                'order_id' => $order->id,
                'book_id' => $value->book_id,
                'price' => $value->book_price,
                'total_price' => $order->total / count($carts ),
                'quantity' => $value->quantity,
            ]);
            $cart = Cart::find($value->id_cart);
            $cart->delete();
            $book = Book::find($value->book_id);
            $quantity = $book->quantity -$value->quantity;
            $book->update([
                'quantity' =>  $quantity
            ]);
        }
        Mail::to($data['email'])->send(new SuccessOrder($carts, $data));
        return redirect()->route('result.order');
        
    }catch(Exception $e){
         dd(342);
        return redirect()->back();
     }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request)
    {
        $data = $request->all();
        $productCart= Cart::where('user_id', Auth::id())
        ->join('book as b', 'carts.book_id', '=', 'b.id')
        ->select('b.*', 'carts.quantity', 'carts.id as id_cart')
        ->get();
        $subtotal = 0;
        foreach ($productCart as $key => $value) {
            if ($value->sale_price != 0) {
                $price =$value->quantity * $value->sale_price;
                $subtotal += $price ;
            } else {
                $price =$value->quantity * $value->price;
                $subtotal += $price ;
            }
        }
        $tax = $subtotal / 10;
        return view('clients.order.checkout', compact('data','tax', 'productCart', 'subtotal'));
    }
    public function showDetail($order_id){
        $orderDetail = OrderDetail::join('book as b', 'order_details.book_id', 'b.id')
        ->where('order_id', $order_id)
        ->select('b.name as book_name', 'order_details.*')
        ->get();
        return view('clients.manager_history_order.order_detail', compact('orderDetail'));
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $order = Order::find($id);
        return view('clients.order.edit_order', compact('order'));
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
        try{
            $data = $request->all();
            $order = Order::find($id);
            $order->update([
                'guest_name' => $data['guest_name'],
                'address' => $data['address'],
                'phone' => $data['phone'],
                'note' => $data['note'],
            ]);
            return redirect()->route('history.order' , Auth::id());
        }catch(Exception $e){
            return redirect()->back();
        }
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
