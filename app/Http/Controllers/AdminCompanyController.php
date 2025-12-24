<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CompanyContent;
use Illuminate\Support\Facades\Validator;

class AdminCompanyController extends Controller
{
    /**
     * แสดงฟอร์มแก้ไข Company Content (About Us)
     *
     * GET /admin/company
     *
     * @return \Illuminate\View\View
     */
    public function edit()
    {
        // ดึงข้อมูลมา เราเก็บแค่แถวเดียว สมมติ id=1 หรือเรียงแถวแรก
        $content = CompanyContent::first();

        // ถ้ายังไม่มี row ใด ให้สร้าง row เปล่าไว้ก่อน
        if (! $content) {
            $content = CompanyContent::create([
                'contentTH	' => '',
                'contentEN' => '',
            ]);
        }

        // ส่งตัวแปร content_th, content_en ไปให้ view
        $contentTH  = $content->contentTH;
        $contentEN  = $content->contentEN;

        return view('admin.aboutcompany', compact('contentTH', 'contentEN'));
    }

    /**
     * รับค่าจากฟอร์มและอัปเดตข้อมูล Company Content
     *
     * PUT /admin/company
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        // 1. กำหนดกฎการ validate
        $rules = [
            'contentTH' => 'required|string|nullable',
            'contentEN' => 'required|string|nullable',
        ];

        // 2. ข้อความแจ้งเตือน (ภาษาไทย)
        $messages = [
            'contentTH.required' => 'กรุณากรอกรายละเอียดภาษาไทย',
            'contentEN.required' => 'กรุณากรอกรายละเอียดภาษาอังกฤษ',
        ];

        // 3. ตรวจสอบข้อมูลจาก Request
        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect()->back()
                             ->withErrors($validator)
                             ->withInput();
        }

        // 4. ดึงแถวแรกมา (ถ้ามี) หรือสร้างใหม่ถ้าไม่มี
        $content = CompanyContent::first();
        if (! $content) {
            $content = new CompanyContent();
        }

        // 5. กำหนดค่าใหม่จากฟอร์ม
        $content->contentTH = $request->input('contentTH');
        $content->contentEN = $request->input('contentEN');

        // 6. บันทึกลงฐานข้อมูล
        $content->save();

        // 7. รีไดเรกกลับไปหน้าแก้ไข พร้อม flash success
        return redirect()->route('admin.aboutcompany.edit')
                         ->with('success', 'บันทึกข้อมูล About Us สำเร็จแล้ว');
    }
}
