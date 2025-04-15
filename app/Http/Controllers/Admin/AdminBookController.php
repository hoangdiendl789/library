<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Categories;
use App\Models\Factories;
use Exception;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\CreateBookRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class AdminBookController extends Controller
{
    public function edit($id)
    {
        $book = Book::withTrashed()
        ->findOrFail($id);
        $date = date('Y-m-d', strToTIme($book->ngay_xuat_ban));
        $categories = Categories::all();
        $factories = Factories::all();
        return view('admin.book.edit_book', compact('categories', 'factories', 'book', 'date'));
    }

    public function update($id, CreateBookRequest $request)
    {
        $data = $request->all();
        $date = date('d-m-Y', strToTime($data['ngay_xuat_ban']));
        if ($request->avatar != "") {
            $data_image = $request->file('avatar')->getClientOriginalName();
            $name_book = $data['name'];
            $image = Time() . '-' . $name_book . '-' . $data_image;
            $success = $request->file('avatar')->storeAs('images',  $image, 'public');
            if ($success) {
                $path = 'images/' . $data['avatar_old'];
                if (Storage::disk('public')->exists($path)) {
                    $name_image = $image;
                    $a = Storage::disk('public')->delete($path);
                } else {
                    return redirect()->back()->withErrors(['error' => 'Không tìm thấy ảnh']);
                }
            } else {
                return redirect()->back( )->withErrors(['error' => 'Lưu ảnh thất bại']);
            }
        } else {
            $name_image = $data['avatar_old'];
        }
        DB::beginTransaction();
        try {
            $book = Book::where('id', $id)
            ->withTrashed()
                ->update([
                    'name' => $data['name'],
                    'price' => $data['price'],
                    'author' => $data['author'],
                    'decription' => $data['description'],
                    'quantity' => $data['quantity'],
                    'category_id' => $data['category'],
                    'factory_id' => $data['factory'],
                    'ngay_xuat_ban' => $date,
                    'image' => $name_image,
                    'status' => $data['status'],
                ]);
            DB::commit();
            return redirect()->route('manager-book')->with('message', 'Cập nhật thành công');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Cập nhật thông tin thất bại']);
        }
    }

    public function delete($id)
    {

        $book = Book::withTrashed()->find($id);
        if ($book && $book->trashed()) {
            return response()->json([
                'id' => $id,
                'status' => 1,
                'message' => 'Bản ghi đã bị xoá .'
            ]);
        } else {
            $book = Book::where('id', $id)
            ->delete();
            if($book){
                $deleted_sql = Book::withTrashed()
                ->where('id', $id)
                ->value('deleted_at');
                
                $date = date('d-m-Y H:i:s', strToTime($deleted_sql));
                return response()->json([
                    'status' => 0,
                    'deleted' =>  $date,
                    'message' =>  'xoá thành công.'
                ]);
            }else{
                return response()->json([
                    'message' =>  'xoá thất bại.'
                ]);
            }
           
        }
    }

   
    public function showCreateBook()
    {
        $categories = Categories::all();
        $factories = Factories::all();
        return view('admin.book.create_book', compact('categories', 'factories'));
    }

    public function store(CreateBookRequest $request)
    {
        $data  = $request->all();
        $date = date('d-m-Y', strToTime($data['ngay_xuat_ban']));
        $nameBook  = $data['name'];
        $image = $request->file('avatar')->getClientOriginalName();

        if ($image) {
            $nameImage = Time() . '-' . $nameBook . '-' . $image;
            $success = $request->file('avatar')->storeAs('images', $nameImage, 'public');
        }

        if (!$success) {
            return redirect()->back()->withErrors('errors', 'Lưu ảnh không thành công');
        }
        DB::beginTransaction();
        try {
            $book = new Book();
            $book->name =  $nameBook;
            $book->image =  $nameImage;
            $book->author = $data['author'];
            $book->price = $data['price'];
            $book->quantity = $data['quantity'];
            $book->ngay_xuat_ban = $date;
            $book->category_id = $data['category'];
            $book->factory_id = $data['factory'];
            $book->decription = $data['description'];
            $book->status = $data['status'];
            $book->save();
            DB::commit();
            return redirect()->route('create-book')->with('message', 'Thêm sách thành công');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => "Thêm không thành công "]);
        }
    }
    public function managerBook()
    {
        $book = Book::select('book.*', 'c.name as cateName', 'f.name as facName')
            ->join('categories as c', 'book.category_id', '=', 'c.id')
            ->join('factories as f', 'book.factory_id', '=', 'f.id')
            ->withTrashed()
            ->get();
        return view('admin.book.manager_book', compact('book'));
    }
}
