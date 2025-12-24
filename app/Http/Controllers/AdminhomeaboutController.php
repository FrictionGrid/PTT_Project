<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AboutLNGtext;
use App\Models\AboutLNG;
use Illuminate\Support\Facades\DB;

class AdminhomeaboutController extends Controller
{
    /**
     * แสดงภาพ Banner ทั้งหมด
     */
    public function show()
    {
        $items = AboutLNG::orderBy('id')->take(3)->get();   // ดึง 3 เรคอร์ดแรก
        $text  = AboutLNGtext::firstOrFail(); // ดึงเรคอร์ดเดียวสำหรับข้อความ
        return view('admin.homelng', compact('items', 'text'));
    }

    /**
     * แสดงฟอร์มแก้ไข Banner (Edit – View)
     */
    public function edit($id)
    {
        $item = AboutLNG::findOrFail($id);
        return view('admin.edit_homelng', compact('item'));
    }

    /**
     * บันทึกอัปเดต Banner (Update – Action)
     */ public function update(Request $request, $id)
{
    $item = AboutLNG::findOrFail($id);

    // 1. Validate ฟิลด์ทั้งหมด (รวม svg)
    $validated = $request->validate([
        'icon'      => 'nullable|file|mimes:jpeg,png,jpg,gif,svg|dimensions:max_width=512,max_height=512',
        'TopicTH'   => 'nullable|string|max:255',
        'TopicEN'   => 'nullable|string|max:255',
        'contentTH' => 'nullable|string',
        'contentEN' => 'nullable|string',
    ]);

    // 2. ถ้ามีไฟล์ใหม่ ให้ลบเก่า แล้วอัปโหลดไป public/icons
    if ($request->hasFile('icon')) {
        if ($item->icon && file_exists(public_path($item->icon))) {
            unlink(public_path($item->icon));
        }
        $file = $request->file('icon');
        $name = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('icons'), $name);
        $item->icon = 'icons/' . $name;
    }

    // 3. อัปเดตฟิลด์ข้อความ (ถ้ามีการกรอก)
    if (isset($validated['TopicTH']))   $item->TopicTH   = $validated['TopicTH'];
    if (isset($validated['TopicEN']))   $item->TopicEN   = $validated['TopicEN'];
    if (isset($validated['contentTH'])) $item->contentTH = $validated['contentTH'];
    if (isset($validated['contentEN'])) $item->contentEN = $validated['contentEN'];

    // 4. บันทึกทั้งหมดครั้งเดียว
    $item->save();

    return redirect()
        ->route('admin.homelng')
        ->with('success', 'อัปเดตไอเทมเรียบร้อยแล้ว');
}

    // text banner //
    public function text(Request $request)
    {
        // 1. Validate ข้อมูลที่มาจากฟอร์ม
        $validated = $request->validate([
            'TopicTH' => 'required|string|max:255',
            'TopicEN' => 'required|string|max:255',
              'TextTH' => 'required|string|max:255',
            'TextEN' => 'required|string|max:255',
        ]);

        $all = AboutLNGtext::findOrFail($request->id);


        // 3. ใส่ข้อมูลจาก $validated ลงไป
        $all->TopicTH = $validated['TopicTH'];
        $all->TopicEN = $validated['TopicEN'];
        $all->TextTH = $validated['TextTH'];
        $all->TextEN = $validated['TextEN'];



        // 4. เช็คว่ามีการแก้ไขฟิลด์ optional หรือไม่ (topic_TH, topic_EN, text_TH, text_EN)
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


        // 6. ส่งกลับ (redirect) ไปยังหน้า admin.home พร้อมข้อความสำเร็จ
        return redirect()
            ->route('admin.homelng')
            ->with('success', 'บันทึกข้อมูลเรียบร้อยแล้ว');
       
    }
}
