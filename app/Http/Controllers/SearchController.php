<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Categories;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function searchCategory($value, $category)
    {
        $categoriesS = Categories::all();
        $valueSearch =$value;
        $book = Book::where('name', 'like', "%".$valueSearch."%" )
        ->where('category_id', '=', $category)
        ->select('book.*', DB::raw('ROUND(COALESCE(AVG(f.rating))) as avg_rating'))
        ->leftJoin('feedback as f', 'book.id', '=',  'f.book_id')
        ->groupBy('f.book_id')
        ->get();
        $category_view = Categories::where('id',$category)
        ->value('name');
        return view('clients.search', compact('book', 'valueSearch', 'categoriesS', 'category_view'));
    }
    public function searchBook(Request $request)
    {
        $categoriesS = Categories::all();
        $valueSearch = $request->all()['value'];
        $book = Book::where('name', 'like', "%".$valueSearch."%" )
        ->select('book.*', DB::raw('ROUND(COALESCE(AVG(f.rating))) as avg_rating'))
        ->leftJoin('feedback as f', 'book.id', '=',  'f.book_id')
        ->groupBy('f.book_id')
        ->get();
        return view('clients.search', compact('book', 'valueSearch', 'categoriesS'));
    }
    public function create()
    {
        return view('clients.search');
    }
    public function bookOfCategory($category){
        $book = Book::where('category_id', '=', $category)
        ->select('book.*', DB::raw('ROUND(COALESCE(AVG(f.rating))) as avg_rating'))
        ->leftJoin('feedback as f', 'book.id', '=',  'f.book_id')
        ->groupBy('f.book_id')
        ->get();
        $categoriesS = Categories::all();
        $category_view = $category;
        return view('clients.list_book_category', compact('book','categoriesS', 'category_view'));
    }
}
