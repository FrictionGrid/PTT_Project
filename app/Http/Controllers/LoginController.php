<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
//use Illuminate\Support\Facades\Auth;// ยังไม่เข้าใจ

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    // ประมวลผลการเข้าสู่ระบบ 1.ดึงไอดีกับพลาสเเยกขาก array 2.ตรวจสอบว่าตรงกับ database มั้ย //
    public function login(Request $request)
    {
        $Account = $request->validate([
            'user_id' => ['required', 'string'],
            'password'   => ['required', 'string'],
        ]);

        if (Auth::attempt([
            'name'    => $Account['user_id'],
            'password' => $Account['password'],
        ])) {
            // $request->session()->regenerate(); // สร้าง session ID EX ตะกร้าสินค้า //
            // $token = $request->user()->createToken('admin-token')->plainTextToken; // สร้างความสามารถในการเข้าถึง , ตั้งค่าใน data base // // * การใช้ auth ต่างๆ //
            // session(['sanctum_token' => $token]); // ทำให้ไม่ต้อง Log in ซ้ำๆ // // ฟังชั่น log out สำคัญมั้ย ? //

            return redirect()->to('/start'); // รหัสผ่านถูกไปหน้าที่ต้องการ // 
        }
        // Login fail //
        return back()->withInput($request->only('id')) // กลับไปยังหน้าเดิม , ทำให้ ID มาเเปะซ้ำ //
            ->with('error', 'ไอดีหรือรหัสผ่านไม่ถูกต้อง'); // ส่ง ERRO ไป //
    }
    public function logout(Request $request) // ต้องมีปุ่ม log out มั้ย ? //
    {
        Auth::logout(); // เวลากดออก ต้องเข้ารหัสใหม่ //
        $request->session()->invalidate(); // ลบ action ที่เราทำทุกอย่าง EX กดซื้อของไว้ //
        $request->session()->regenerateToken(); // เปลี่ยน Token ส่งผลกับความปลอดภัย //
        return redirect()->route('login'); // กลับไปหน้า Log in //
    }
}
