<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\DB;

class AdminAuthorController extends Controller
{
    public function AuthorStatisticsByBook()
    {
        $author = Book::where('status', '=', '1')
        ->groupBy('author')
        ->select(DB::raw('COUNT(author)  as number'), 'author')
        ->get();
        return view('admin.book.book_per_author', compact('author'));
    }
}
