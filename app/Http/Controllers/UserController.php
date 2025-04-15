<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\CreateUserRequest;
use Illuminate\Support\Facades\DB;
use App\Mail\ConfigCreateUser;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function blog()
    {
        return view('user.blog');
    }
    public function edit($id)
    {
        $user = User::find($id);
        $birthday = date('Y-m-d', strToTime($user->birthday));
        return view('user.edit_user', compact('user', 'birthday'));

    }
    public function update($id , Request $request)
    {
        $data = $request->all();
        $date = date('d-m-Y', strToTime($data['birthday']));
        if ($request->avatar != "") {
            $data_image = $request->file('avatar')->getClientOriginalName();
            $name_book = $data['fullname'];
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
            $user = user::where('id', $id)
            ->withTrashed()
                ->update([
                    'name' => $data['fullname'],
                    'birthday' => $data['birthday'],
                    'address' => $data['address'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'avatar' =>  $name_image,
                ]);
            DB::commit();
            return redirect()->back()->with('message', 'Cập nhật thành công');

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Cập nhật thông tin thất bại']);
        }
    }
    public function showFormCreate()
    {
        return view('user.register');
    }

    public function showLogin()
    {
        return view('user.login');
    }

    public function store(CreateUserRequest $request)
    {
        $data = $request->all();
        $formattedDate = date('d-m-Y', strtotime($data['birthday']));
        $userName = $data['user_name'];
        $password = Hash::make($data['password']);
        $imageInput = $request->file('avatar');

        if ($imageInput) {
            $image = $request->file('avatar')->getClientOriginalName();
            $imageName = time() . '-' . $userName . '-' . $image;
            $flag = $request->file('avatar')->storeAs('images', $imageName, 'public');
            $url = asset('storage/' . $flag);
        } else {
            $imageName = null;
        }

        if (isset($flag) && $flag == false) {
            return redirect()->rollback()->withErrors('errorImage', 'Lưu ảnh không thành công');
        }

        DB::beginTransaction();
        try {
            $user = new User();
            $user->name = $data['name'];
            $user->avatar =  $imageName;
            $user->phone = $data['phone'];
            $user->user_name = $data['user_name'];
            $user->address = $data['address'];
            $user->birthday = $formattedDate;
            $user->password = $password;
            $user->email = $data['email'];
            $user->save();
            DB::commit();
            return redirect()->route('show-form-create')->with('message', ['Đã tạo tài khoản: ', $data['user_name']]);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception("Lỗi phát sinh:  $e");
            return redirect()->rollback()->withErrors('error', $e->getMessge());
        }
    }

    public function login(Request $request)
    {
        $data = $request->all();
        $userName = $data['user_name'];
        $password = $data['password'];
        if (Auth::attempt(['user_name' => $userName, 'password' => $password])) {
            if (Auth::check() && Auth::user()->role == 1) {
                return redirect()->route('home-admin');
            }
            return redirect()->route('home');
        } else {
            return redirect()->back()->withErrors(['password' => 'Mật khẩu chưa đúng']);
        }
    }
    
    public function Logout()
    {
        Auth::logout();
        return redirect()->route('home');
    }
}
