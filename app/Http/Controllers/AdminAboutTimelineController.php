<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanyTimeline;
use App\Models\Texttimeline;
use Illuminate\Support\Facades\Storage;

class AdminAboutTimelineController extends Controller
{
    /**
     * แสดงหน้ารายการ Timeline ทั้งหมด (Read)
     */
    public function show()
    {
        // ดึงข้อมูล timeline ทุกเรคอร์ด
        // ใช้ orderBy('created_at','desc') ถ้าต้องการเรียงล่าสุดก่อน (เพิ่มเติมได้)
        $timelines = CompanyTimeline::all();
        $alltext = Texttimeline::first();
            $Textone   = $alltext->TopicTH;
        $Texttwo   = $alltext->TopicEN;
        $Textthree = $alltext->TextTH;
        $Textfour  = $alltext->TextEN;
        $ids       = $alltext->id;

        // ส่งตัวแปร $timelines ไปยัง view
        return view('admin.abouttimeline', [
            'timelines' => $timelines,
             'Textone'    => $Textone,
            'Texttwo'    => $Texttwo,
            'Textthree'  => $Textthree,
            'Textfour'   => $Textfour,
            'ids'        => $ids,
        ]);
    }

    /**
     * บันทึกข้อมูลใหม่ลงฐานข้อมูล (Create)
     */
    public function increase(Request $request)
    {
        // 1. ตรวจสอบข้อมูลที่ส่งเข้ามา (Validation)
        $validated = $request->validate([
            'image'   => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'date_TH' => 'nullable|string|max:255',
            'date_EN' => 'nullable|string|max:255',
            'text_TH' => 'nullable|string',
            'text_EN' => 'nullable|string',
        ]);

        // 2. ตรวจสอบไฟล์รูปภาพ
        $file     = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();

        // 3. ย้ายไฟล์ไปเก็บใน public/images
        //    public_path('images') หมายถึงโฟลเดอร์ public/images
        $file->move(public_path('images'), $filename);

        // 4. สร้าง path ที่จะบันทึกลง DB (relative ต่อ public/)
        $path = 'images/' . $filename;

        // 5. สร้างเรคอร์ดใหม่ในตาราง company_timelines
        CompanyTimeline::create([
            'image'   => $path,
            'date_TH' => $validated['date_TH'] ?? null,
            'date_EN' => $validated['date_EN'] ?? null,
            'text_TH' => $validated['text_TH'] ?? null,
            'text_EN' => $validated['text_EN'] ?? null,
        ]);

        // 6. Redirect กลับไปหน้ารายการ พร้อมข้อความสำเร็จ
        return redirect()
            ->route('admin.abouttimeline.show')
            ->with('success', 'เพิ่ม Timeline ใหม่สำเร็จ');
    }

    /**
     * ลบข้อมูล Timeline และไฟล์รูปภาพ (Delete)
     */
    public function destroy($id)
    {
        // 1. หาเรคอร์ดตาม id หรือ 404 ถ้าไม่เจอ
        $timeline = CompanyTimeline::findOrFail($id);

        // 2. ลบไฟล์รูปภาพเดิม (ถ้ามี) จากโฟลเดอร์ public/images
        $imagePath = public_path($timeline->image);
        if (file_exists($imagePath)) {
            @unlink($imagePath);
        }

        // 3. ลบเรคอร์ดในฐานข้อมูล
        $timeline->delete();

        // 4. Redirect กลับพร้อมข้อความสำเร็จ
        return redirect()
            ->route('admin.abouttimeline.show')
            ->with('success', 'ลบ Timeline สำเร็จ');
    }

    /**
     * แสดงฟอร์มเพื่อแก้ไข Timeline (Update - View)
     */
    public function edit($id)
    {
        // 1. หาเรคอร์ดตาม id หรือ 404
        $timeline = CompanyTimeline::findOrFail($id);

        // 2. ส่งตัวแปร $timeline ไปยัง view สำหรับแสดงฟอร์มแก้ไข
        return view('admin.edit_timeline', [
            'timeline' => $timeline,
        ]);
    }

    /**
     * บันทึกการแก้ไข Timeline ลงฐานข้อมูล (Update - Action)
     */
    public function update(Request $request, $id)
    {
        // 1. Validate ข้อมูลที่ส่งเข้ามา
        $validated = $request->validate([
            'image'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'date_TH' => 'nullable|string|max:255',
            'date_EN' => 'nullable|string|max:255',
            'text_TH' => 'nullable|string',
            'text_EN' => 'nullable|string',
        ]);

        // 2. หาเรคอร์ดตาม id
        $timeline = CompanyTimeline::findOrFail($id);

        // 3. ถ้ามีการอัปโหลดรูปใหม่ ให้ลบรูปเดิมออกก่อน แล้วอัปโหลดไฟล์ใหม่
        if ($request->hasFile('image')) {
            // ลบรูปเก่าจาก public/images
            $oldImagePath = public_path($timeline->image);
            if (file_exists($oldImagePath)) {
                @unlink($oldImagePath);
            }

            // อัปโหลดรูปใหม่
            $file     = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $timeline->image = 'images/' . $filename;
        }

        // 4. อัปเดตข้อมูลส่วนที่เหลือ
        $timeline->date_TH = $validated['date_TH'] ?? $timeline->date_TH;
        $timeline->date_EN = $validated['date_EN'] ?? $timeline->date_EN;
        $timeline->text_TH = $validated['text_TH'] ?? $timeline->text_TH;
        $timeline->text_EN = $validated['text_EN'] ?? $timeline->text_EN;

        // 5. บันทึกลงฐานข้อมูล
        $timeline->save();

        // 6. Redirect กลับพร้อมข้อความสำเร็จ
        return redirect()
            ->route('admin.abouttimeline.show')
            ->with('success', 'อัปเดต Timeline สำเร็จ');
    }

       public function text(Request $request)
{
    // 1. Validate ข้อมูลที่มาจากฟอร์ม
    $validated = $request->validate([
        'TopicTH' => 'required|string|max:255',
        'TopicEN' => 'required|string|max:255',
        'TextTH'  => 'required|string',
        'TextEN'  => 'required|string',
    ]); 
  
    $all = Texttimeline::findOrFail($request->id); 
  

    // 3. ใส่ข้อมูลจาก $validated ลงไป
    $all->TopicTH = $validated['TopicTH'];
    $all->TopicEN = $validated['TopicEN'];
    $all->TextTH  = $validated['TextTH'];
    $all->TextEN  = $validated['TextEN'];
   


    if ($request->filled('TopicTH')) {
        $all->TopicTH = $request->TopicTH;
    }
    if ($request->filled('TopicEN')) {
        $all->TopicEN = $request->TopicEN;
    }
    if ($request->filled('TextTH')) {
        $all->TextTH = $request->TextTH;
    }
    if ($request->filled('TextEN')) {
        $all->TextEN = $request->TextEN;
    }
    

    // 5. บันทึกข้อมูลลงฐานข้อมูล
    $all->save();
   

    return redirect()
        ->route('admin.abouttimeline.show')
        ->with('success', 'บันทึกข้อมูลเรียบร้อยแล้ว');
  
}
}
