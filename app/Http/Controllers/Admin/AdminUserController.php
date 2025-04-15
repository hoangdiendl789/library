<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class AdminUserController extends Controller
{
    public function manager()
    {
      
        $user = User::where('role', '!=', '1')->withTrashed()->get();
        return view('admin.user.manager_user', compact('user'));
    }
    public function delete($id)
    {
        $user = User::find($id);
        if($user){
            $success = $user->delete();
            if($success){
                $sql = User::where('id', $id)
                ->withTrashed()
                ->value('deleted_at');
                $delete = date('d-m-Y H:i:s', strToTime( $sql));
                return response()->json([
                    'delete' =>  $delete,
                    'message' => 'Xoá người dùng thành công.'
            ]);
           }else{
            return response()->json([
                'message' => 'Xoá người dùng không thành công.'
            ]);
           }
        }else{
            return response()->json([
                'message' => ' Không tìm thấy người dùng.'
            ]);
        }
    }
}
