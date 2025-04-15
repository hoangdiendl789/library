<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Book;
use App\Models\Count_view;
use App\Models\Borrow_return_detail;
use App\Models\Order;
use App\Models\OrderDetail;

class HomeController extends Controller
{
    public function index()
    {
        // 10 bản ghi có lượt mưa cao nhất
        $brd = OrderDetail::select(
            DB::raw('COUNT(order_details.book_id) as count_book'),
            DB::raw('ROUND(COALESCE(f.rating , 0)) as avg_rating'),
              'b.*')
        ->join('book as b', 'order_details.book_id', '=','b.id')
        ->leftJoin(DB::raw('(SELECT book_id, AVG(rating) as rating FROM feedback GROUP BY book_id) as f'), 'order_details.book_id', '=', 'f.book_id')   
        ->where('b.status', '=' , 1)
        ->where('b.quantity', '>' ,0)
        ->groupBy('order_details.book_id')
        ->orderBy('count_book', 'DESC')
        ->get();

        //bản ghi có lượt đánh giá cao nhất
        $book_rating = Book::where('status', '=' ,'1')
        ->where('quantity', '>' ,0)
        ->select('book.*', 
        DB::raw('AVG(COALESCE(fe.rating, 0)) as avg_rating') )
        ->leftJoin('feedback as fe', 'book.id', '=', 'fe.book_id')
        ->groupBy('book.id')
        ->orderBy( 'avg_rating', 'DESC')
        ->limit(3)
        ->get();

        ///san pham new
        $book_new = Book::where('status', '=' ,'1')
        ->where('quantity', '>' ,0)
        ->select('book.*', DB::raw('AVG(COALESCE(fe.rating)) as avg_rating'))
        ->leftjoin('feedback as fe', 'book.id' , '=' , 'fe.book_id')
        ->groupBy('book.id')
        ->orderBy('created_at', 'DESC')
        ->limit(3)
        ->get();

        ///list san pham dan ban
        $book = Book::where('status', '=' ,'1')
        ->where('quantity', '>' ,0)
        ->select('book.*', 'c.name as name_cate', 'f.name as fac_name',
        DB::raw('AVG(COALESCE(fe.rating)) as avg_rating'))
        ->leftJoin('feedback as fe', 'book.id' , '=', 'fe.book_id')
        ->join('categories as c', 'book.category_id' ,'=','c.id')
        ->join('factories as f', 'book.factory_id', '=', 'f.id')
        ->groupBy('book.id')
        ->limit(3)
        ->get();
        
        ////san pham noi bat
        $upset = Book::select(
            DB::raw('COUNT(cv.book_id) as max_view'),
            DB::raw('ROUND(AVG(COALESCE(fe.rating)), 0 ) as avg_rating'),
            'book.*'
            )
        ->leftJoin('feedback as fe' , 'book.id' , '=', 'fe.book_id')
        ->join('Count_views as cv', 'book.id' , '=', 'cv.book_id')
        ->where('book.status', '!=', '0')
        ->where('book.quantity', '>' ,0)
        ->groupBy('book.id')
        ->orderBy('cv.book_id', 'DESC')
        ->limit(3)
        ->get();
        return view('clients/index', compact('book', 'book_new', 'book_rating', 'upset', 'brd'));
    }
}
