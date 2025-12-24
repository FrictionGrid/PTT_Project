<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\benefitcontent;
use Illuminate\Support\Facades\Validator;

class AdminbenefitcontentController extends Controller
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
        $content = benefitcontent::first();

        // ถ้ายังไม่มี row ใด ให้สร้าง row เปล่าไว้ก่อน
        if (! $content) {
            $content = benefitcontent::create([
                'contentTH	' => '',
                'contentEN' => '',
            ]);
        }

        // ส่งตัวแปร content_th, content_en ไปให้ view
        $contentTH  = $content->contentTH;
        $contentEN  = $content->contentEN;

        return view('admin.aboutcontentbenefit', compact('contentTH', 'contentEN'));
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
        $content = benefitcontent::first();
        if (! $content) {
            $content = new benefitcontent();
        }

        // 5. กำหนดค่าใหม่จากฟอร์ม
        $content->contentTH = $request->input('contentTH');
        $content->contentEN = $request->input('contentEN');

        // 6. บันทึกลงฐานข้อมูล
        $content->save();

        // 7. รีไดเรกกลับไปหน้าแก้ไข พร้อม flash success
        return redirect()->route('admin.contentbenefit.edit')
                         ->with('success', 'บันทึกข้อมูล About Us สำเร็จแล้ว');
    }
}
