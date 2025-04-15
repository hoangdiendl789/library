<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Borrow_return_detail;
use App\Models\Feedback;
use App\Models\Categories;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    ///shop
    public function indexBookCategory($category)
    {
        $categories = Categories::all();
        $book = Book::where('status', '!=' , '0')
        ->where('category_id', '=', $category)
        ->select('book.*', DB::raw('ROUND(COALESCE(AVG(f.rating))) as avg_rating'))
        ->leftJoin('feedback as f', 'book.id', '=',  'f.book_id')
        ->groupBy('book_id')
        ->get();
        return view('clients.shop', compact('book', 'categories'));
    }

    ///shop
    public function index()
    {
        $book = Book::where('status', '!=' , '0')
        ->select('book.*', DB::raw('ROUND(COALESCE(AVG(f.rating))) as avg_rating'))
        ->leftJoin('feedback as f', 'book.id', '=',  'f.book_id')
        ->groupBy('book_id')
        ->get();
        $categories = Categories::all();
        return view('clients.shop', compact('book', 'categories'));
    }

    //so luong da muon
    public function show($id)
    {   
        $quantity_order = OrderDetail::where('book_id', $id)
        ->select(DB::raw('COALESCE(COUNT(book_id) , 0) as quantity_borrow'))
        ->value('quantity_borrow');

        $book = Book::select('book.*', 'f.name as fac_name', 'c.name as cate_name')
        ->join('categories as c', 'book.category_id', 'c.id')
        ->join('factories as f', 'book.factory_id', 'f.id')
        ->findOrFail($id);
        $date = date('d-m-Y H:i:s', strToTime( $book->created_at));
        //rating
        $rating =  Feedback::select(
            DB::raw('ROUND(AVG(rating) , 0) as avg_rating' ),
            DB::raw('COALESCE(COUNT(rating), 0) as sum_rating' ),
        )
        ->where('book_id', $id)
        ->first();

        $countRatingSql = Feedback::select(
            'rating', 
            DB::raw('COUNT(*) AS count_rating')
        )
        ->where('book_id', $id)
        ->groupBy('rating')
        ->orderBy('rating', 'DESC')
        ->get();

        $countRating = [
            '5' => 0,
            '4' => 0,
            '3' => 0,
            '2' => 0,
            '1' => 0
        ];
        foreach ($countRatingSql as $cnt) {
            if (isset($countRating[$cnt->rating])) {
                $countRating[$cnt->rating] = $cnt->count_rating; // Cập nhật số lượng nếu có
            }
        }

        //comment
        $feedback = Feedback::where('book_id', $id)
        ->join('book as b', 'feedback.book_id', '=', 'b.id')
        ->join('users as u', 'feedback.user_id', '=', 'u.id')
        ->select('u.name as name', 'feedback.comment as comment', 
            DB::raw("DATE_FORMAT(feedback.created_at, '%d-%m-%Y') as time"))
        ->orderBy('time', 'ASC')
        ->paginate(5);
        return view('clients.book.detail_book', compact('quantity_order', 'book', 'feedback', 'rating', 'countRating', 'date'));
    }
}
