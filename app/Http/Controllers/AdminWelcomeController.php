<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Homewelcome; // ชื่อ Model ตามที่คุณใช้งาน (ปรับตามจริง)

class AdminWelcomeController extends Controller
{
    /**
     * แสดงหน้ารายการ Home Welcome (Read)
     */
    public function show()
    {
        // ดึงข้อมูล record แรก (สมมติมีแค่แถวเดียว)
        $homeWelcome = Homewelcome::first();

        // ถ้ายังไม่มี record ให้สร้าง placeholder เปล่า ๆ
        if (! $homeWelcome) {
            $homeWelcome = new Homewelcome([
                'topic_TH' => null,
                'topic_EN' => null,
                'text_TH'  => null,
                'text_EN'  => null,
                'image'    => null,
            ]);
        }

        return view('admin.homewelcome', [
            'homeWelcome' => $homeWelcome,
        ]);
    }

    /**
     * แสดงฟอร์มแก้ไข Home Welcome (Edit – View)
     */
    public function edit($id)
    {
        // หา record ตาม id หรือ 404
        $homeWelcome = Homewelcome::findOrFail($id);

        return view('admin.edit_homewelcome', [
            'homeWelcome' => $homeWelcome,
        ]);
    }

    /**
     * บันทึกการแก้ไข Home Welcome (Update)
     */
    public function update(Request $request, $id)
    {
        // หา record ตาม id
        $homeWelcome = Homewelcome::findOrFail($id);

        // Validate ข้อมูล
        $validated = $request->validate([
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'topic_TH'  => 'nullable|string',
            'topic_EN'  => 'nullable|string',
            'text_TH'   => 'nullable|string',
            'text_EN'   => 'nullable|string',
        ]);

        // ถ้ามีการอัปโหลดรูปใหม่ ให้ลบรูปเก่าและอัปโหลดใหม่
        if ($request->hasFile('image')) {
            if ($homeWelcome->image) {
                $oldImage = public_path($homeWelcome->image);
                if (file_exists($oldImage)) {
                    @unlink($oldImage);
                }
            }
            $file     = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            // เก็บค่า relative path (public/images/...)
            $homeWelcome->image = 'images/' . $filename;
        }

        // ถ้ามีข้อความใหม่ ให้อัปเดต (ถ้าไม่กรอก จะคงค่าเดิม)
        if ($request->filled('topic_TH')) {
            $homeWelcome->topic_TH = $validated['topic_TH'];
        }
        if ($request->filled('topic_EN')) {
            $homeWelcome->topic_EN = $validated['topic_EN'];
        }
        if ($request->filled('text_TH')) {
            $homeWelcome->text_TH = $validated['text_TH'];
        }
        if ($request->filled('text_EN')) {
            $homeWelcome->text_EN = $validated['text_EN'];
        }

        $homeWelcome->save();

        return redirect()
            ->route('admin.homewelcome.show')
            ->with('success', 'อัปเดตข้อมูล Home Welcome เรียบร้อยแล้ว');
    }
}
