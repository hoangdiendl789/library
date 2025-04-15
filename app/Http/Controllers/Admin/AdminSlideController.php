<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slide;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminSlideController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $slides = Slide::all();
        return view('admin.slide.list_slide', compact('slides'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.slide.add_slide');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data  = $request->all();
        $image = $request->file('avatar')->getClientOriginalName();

        if ($image) {
            $nameImage = Time() . '-' . $image;
            $success = $request->file('avatar')->storeAs('images', $nameImage, 'public');
        }

        if (!$success) {
            return redirect()->back()->withErrors('errors', 'Lưu ảnh không thành công');
        }
        DB::beginTransaction();
        try {
            $slide =  Slide::create([
               'title' =>  $data['title'],
               'path' =>  $nameImage,
               'description' => $data['description']
            ]);
            DB::commit();
            return redirect()->back()->with('message', 'Thêm slide thành công');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => "Thêm không thành công "]);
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
        $slide = Slide::find($id);
        return view('admin.slide.edit_slide', compact('slide'));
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
         $data = $request->all();
        if ($request->avatar != "") {
            $data_image = $request->file('avatar')->getClientOriginalName();
            $image = Time() . '-' . $data_image;
            $success = $request->file('avatar')->storeAs('images',  $image, 'public');
            $name_image = $image;
        } else {
            $name_image = $data['avatar_old'];
        }
        DB::beginTransaction();
        try {
            $slide = Slide::find($id);
            $slide->update([
                'title' =>  $data['title'],
                'path' =>  $name_image,
                'description' => $data['description']
             ]);
            DB::commit();
            return redirect()->back()->with('message', 'Cập nhật thành công');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Cập nhật thông tin thất bại']);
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
        $slide = Slide::find($id);
        $slide->delete();
        return redirect()->route('list.slide');
    }
}
