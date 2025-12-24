<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CompanyContenttwo;
use Illuminate\Support\Facades\Validator;

class AdminAboutVisionController extends Controller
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
        // 1. ดึงข้อมูลแถวแรก หรือถ้ายังไม่มี ให้สร้าง record ใหม่ขึ้นมา
        $content = CompanyContenttwo::firstOrCreate(
            [],     // เงื่อนไขค้นหา (ใช้ [] = “แถวใดก็ได้”)
            [
                'contentTH' => '',
                'contentEN' => '',
            ]
        );

        // 2. อ่านค่า id, contentTH, contentEN จาก Model ที่ได้แน่นอนแล้ว
        $ids       = $content->id;
        $contentTH = $content->contentTH;
        $contentEN = $content->contentEN;
        $Textone   = $content->TopicTH;
        $Texttwo   = $content->TopicEN;
        $Textthree = $content->Topic_TH;
        $Textfour  = $content->Topic_EN;
        $Textfive = $content->headlineTH;
        $Textsix  = $content->headlineEN;

        // 3. ส่งตัวแปรทั้งสามไปให้ View
        return view('admin.aboutvision', compact(
            'contentTH',
            'contentEN',
            'ids',
            'Textone',
            'Texttwo',
            'Textthree',
            'Textfour',
            'Textfive',
            'Textsix',
        ));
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
        $content = CompanyContenttwo::first();
        if (! $content) {
            $content = new CompanyContenttwo();
        }

        // 5. กำหนดค่าใหม่จากฟอร์ม
        $content->contentTH = $request->input('contentTH');
        $content->contentEN = $request->input('contentEN');

        // 6. บันทึกลงฐานข้อมูล
        $content->save();

        // 7. รีไดเรกกลับไปหน้าแก้ไข พร้อม flash success
        return redirect()->route('admin.aboutVision.edit')
            ->with('success', 'บันทึกข้อมูล About Us สำเร็จแล้ว');
    }
    public function text(Request $request)
    {
        // 1. Validate ข้อมูลที่มาจากฟอร์ม
        $validated = $request->validate([
            'TopicTH' => 'required|string|max:255',
            'TopicEN' => 'required|string|max:255',
            'Topic_TH'  => 'required|string',
            'Topic_EN'  => 'required|string',
            'headlineTH'  => 'required|string',
            'headlineEN'  => 'required|string',
        ]);



        $all = CompanyContenttwo::findOrFail($request->id);

        $all->TopicTH = $validated['TopicTH'];
        $all->TopicEN = $validated['TopicEN'];
        $all->Topic_TH = $validated['Topic_TH'];
        $all->Topic_EN = $validated['Topic_EN'];
           $all->headlineTH = $validated['headlineTH'];
        $all->headlineEN = $validated['headlineEN'];




        if ($request->filled('TopicTH')) {
            $all->TopicTH = $request->TopicTH;
        }
        if ($request->filled('topic_EN')) {
            $all->TopicEN = $request->TopicEN;
        }
        if ($request->filled('Topic_TH')) {
            $all->Topic_TH  = $request->Topic_TH;
        }
        if ($request->filled('Topic_EN')) {
            $all->Topic_EN = $request->Topic_EN;
        }
          if ($request->filled('headlineTH')) {
            $all->headlineTH  = $request->headlineTH;
        }
        if ($request->filled('HeadlineEN')) {
            $all->headlineEN = $request->headlineEN;
        }


        // 5. บันทึกข้อมูลลงฐานข้อมูล
        $all->save();


        // 6. ส่งกลับ (redirect) ไปยังหน้า admin.home พร้อมข้อความสำเร็จ
        return redirect()
            ->route('admin.aboutVision.edit')
            ->with('success', 'บันทึกข้อมูลเรียบร้อยแล้ว');
    }
}
