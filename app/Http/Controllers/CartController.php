<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\DiscountCode;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy($cart)
    {
        $sql = Cart::find($cart);
        if ($sql) {
            $sql->delete();
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'message' => 'xoá thất bại',
            ]);
        }
    }
    public function reduce($cart)
    {

        $sql = Cart::find($cart);
        $quantitysql = $sql['quantity'];
        $quantity_new = $quantitysql - 1;
        if ($quantity_new == 0) {
            $sql->delete();
            return response()->json([
                'status' => 300,
            ]);
        }
        $cart = Cart::where('id',  $cart)
            ->update([
                'quantity' => $quantity_new,
            ]);
            return redirect() ->route('cart', Auth::id());
    }
    public function increase($cart)
    {

        $sql = Cart::find($cart);
        $quantitysql = $sql['quantity'];
        $quantity_new = $quantitysql + 1;
        $cart = Cart::where('id',  $cart)
            ->update([
                'quantity' => $quantity_new,
            ]);
            return redirect() ->route('cart', Auth::id());
    }
    public function index(Request $request,$id)
    {
        $data = $request->all();
        $carts = Cart::where('user_id', '=', $id)
        ->join('book as b', 'carts.book_id', '=', 'b.id')
        ->select('b.*', 'carts.quantity', 'carts.id as id_cart')
        ->get();
        $discountValue = "";
        $percent = 0;
        $subtotal = 0;
        $discount = 0;
        foreach ($carts as $key => $value) {
            if ($value->sale_price != 0) {
                $price =$value->quantity * $value->sale_price;
                $subtotal += $price ;
            } else {
                $price =$value->quantity * $value->price;
                $subtotal += $price ;
            }
        }
        $tax = $subtotal / 10;
        $total = $subtotal + $tax + 30000;
        if($data ){
            $code = $data['coupon_code'];
            $discountCode = DiscountCode::where('code', $code)->first();
            if( $discountCode){
                $totalDiscount = $total*(1-($discountCode->discount_value/100));
                $discount =  $total - $totalDiscount;
                $total = $totalDiscount;
                $discountValue =  $discountCode->code;
                $percent =  $discountCode->discount_value;
            }else{
                $discountValue = "Mã giảm giá không đúng";
            }
        }
        return view('clients.cart', compact('carts', 'subtotal', 'tax', 'total' , 'discount', 'discountValue', 'percent'));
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store($book, $quantity, $user)
    {
        $quantityBook = Book::where('id',$book)->value('quantity');
        $quantityBookCart = Cart::where('book_id', $book)
        ->where('user_id', Auth::id())
        ->value('quantity');
        if($quantityBookCart){
            $quantity = $quantityBookCart + $quantity;
            if( $quantity >$quantityBook ){
                return response()->json([
                    'message' => '(Thất bại) Số lượng sách này trong giỏ hàng + số lượng thêm lớn hơn số lượng sách còn.'
                ]);
            }
        }
        if($quantity >  $quantityBook){
            return response()->json([
                'message' => 'Mặt hàng này chỉ còn '. $quantityBook . ' sản phẩm.'
            ]);
        }
        $cart_exists = Cart::where('user_id', $user)
            ->where('book_id', $book)
            ->exists();
        if ($cart_exists) {
            $sql = Cart::where('user_id', $user)
                ->where('book_id', $book)
                ->get();
            $quantitysql = $sql[0]['quantity'];
            $id = $sql[0]['id'];
            $quantity_new = $quantitysql + $quantity;
            $cart = Cart::where('id',  $id)
                ->update([
                    'quantity' => $quantity_new,
                ]);
            if ($cart) {
                return response()->json([
                    'message' => 'Đã cập nhật số lượng cho giỏ hàng.'
                ]);
            } else {
                return response()->json([
                    'message' => 'Cập nhật số lượng cho giỏ hàng thất bại.'
                ]);
            }
        } else {
            DB::beginTransaction();
            try {
                $cart = new Cart();
                $cart->book_id = $book;
                $cart->quantity = $quantity;
                $cart->user_id = $user;
                $cart->save();
                DB::commit();
                return response()->json([
                    'message' => 'Thêm vào giỏ hàng thành công.'
                ]);
            } catch (Exception $e) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Thêm vào giỏ hàng thất bại.'
                ]);
            }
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
}
