<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AboutBannerbenefit;
use Illuminate\Support\Facades\DB;

class AdminAboutbenefitController extends Controller
{
    /**
     * แสดงภาพ Banner ทั้งหมด
     */
    public function show()
    {
        $imagePaths = AboutBannerbenefit::pluck('image', 'id');
        $alltext = AboutBannerbenefit::first();
       

        return view('admin.aboutbenefit', [
            'imagePaths' => $imagePaths,
            
        ]);
    }

    //… (เมธอด home, destroy, update, text ตามเดิม)

    /**
     * แสดงฟอร์มแก้ไข Banner (Edit – View)
     */
    public function edit($id)
    {
        // 1. หาเรคอร์ด BannerHome ตาม id (หรือ 404 หากไม่พบ)
        $banner = AboutBannerbenefit::findOrFail($id);

        // 2. เตรียมตัวแปรสำหรับส่งไปยัง view
        //    เราต้องการแค่รูปเดิมและ id ไปให้ฟอร์ม (ถ้ามีข้อมูลอื่นก็ส่งเพิ่มได้)
        return view('admin.edit_bannerbenefit', [
            'banner' => $banner,
        ]);
    }
    /**
     * บันทึกอัปเดต Banner (Update – Action)
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,gif,svg|max:2048',
        ]);

        $banner = AboutBannerbenefit::findOrFail($id);

        // ถ้ามีไฟล์ใหม่อัปโหลดเข้ามา ให้ย้ายและอัปเดต path
        if ($request->hasFile('image')) {
            $file     = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('/images'), $filename);
            $data['image'] = 'images/' . $filename;
        } else {
            // ถ้าไม่ได้เลือกไฟล์ใหม่ ให้ไม่แก้ไขค่า image (เอาค่าเก่าไว้)
            unset($data['image']);
        }

        // 3. อัปเดตข้อมูล
        $banner->update($data);

        return redirect()
            ->route('admin.aboutbenefit.show')
            ->with('success', 'แก้ไข Banner สำเร็จ');
    }

}
