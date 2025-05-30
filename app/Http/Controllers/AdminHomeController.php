<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\BannerHome;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB; 


class AdminHomeController extends Controller
{
    /**
     * แสดงภาพ Banner ทั้งหมด
     */
    public function show()
    {
        // ดึงเฉพาะคอลัมน์ 'image' มาเก็บในคอลเลกชัน
          $imagePaths = BannerHome::select('id','image')->get();

        // ส่งตัวแปรไปยัง view
        return view('admin.homebanner', [
            'imagePaths' => $imagePaths,
        ]);
    }

    // input ข้อมูล //
    public function home(Request $request)
    {
        $validated = $request->validate([
            'image'     => 'required|image|mimes:jpeg,png,gif,svg|max:2048',
        ]);

        // 2. เก็บไฟล์ภาพลง storage/public/banners พร้อมคืนชื่อไฟล์
        $path = $request->file('image')->store('banners', 'public');
        //    - จะเก็บไปยัง storage/app/public/banners/xxxx.ext
        //    - ต้องรัน php artisan storage:link ไว้แล้ว เพื่อให้ asset('storage/...') ใช้ได้

        // 3. สร้างเรคอร์ดใหม่ในตาราง banners
        $banner = BannerHome::create([
            'image'     => $path,
        ]);

        // 4. รีไดเรกต์กลับไปหน้า listing พร้อม flash message
        return redirect()
            ->route('admin.homepost')
            ->with('success', 'เพิ่มรูป Banner สำเร็จ');
    }

    /**
     * ลบ Banner และไฟล์รูปภาพ
     */
      public function destroy($id)
    {
        // ค้นหา Banner ตาม id หรือแสดง 404
        $banner = Banner::findOrFail($id);

        // ลบ record จากฐานข้อมูล
        $banner->delete();

        // Redirect กลับพร้อมข้อความสำเร็จ
        return redirect()
            ->route('admin.home')
            ->with('success', 'ลบ Banner สำเร็จ');
    }   
}
