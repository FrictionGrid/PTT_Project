<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('register');
    }

    // ประมวลผลการสมัครสมาชิก //
    public function register(Request $request)
    {
        // dd($request->all());
        // Validate ข้อมูลจากฟอร์ม , เงื่อนไขการสร้างรหัส //
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users,name',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // สร้างผู้ใช้ใหม่และ hash รหัสผ่าน
        User::create([
            'name' => $validated['username'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        // ทุกอย่างสำเร็จ //
        return redirect()->route('register.form')
            ->with('status', 'สมัครสมาชิกสำเร็จ!');
    }
}