<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\aboutbannertwo; 

class AdminAboutBannertwoController extends Controller
{
    /**
     * แสดงหน้ารายการ Home Welcome (Read)
     */
    public function show()
    {
        // ดึงข้อมูล record แรก (สมมติมีแค่แถวเดียว)
        $homeWelcome = aboutbannertwo::first();

        // ถ้ายังไม่มี record ให้สร้าง placeholder เปล่า ๆ
        if (! $homeWelcome) {
            $homeWelcome = new aboutbannertwo([
                'headlineTH' => null,
                'headlineEN' => null,
                  'contentTH' => null,
                'contentEN' => null,
                'image'    => null,
            ]);
        }

        return view('admin.aboutbannertwo', [
            'homeWelcome' => $homeWelcome,
        ]);
    }

    public function edit($id)
    {
        // หา record ตาม id หรือ 404
        $homeWelcome = aboutbannertwo::findOrFail($id);

        return view('admin.edit_aboutbannertwo', [
            'homeWelcome' => $homeWelcome,
        ]);
    }

    /**
     * บันทึกการแก้ไข Home Welcome (Update)
     */
    public function update(Request $request, $id)
    {
        // หา record ตาม id
        $homeWelcome = aboutbannertwo::findOrFail($id);

        // Validate ข้อมูล
        $validated = $request->validate([
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'headlineTH'  => 'nullable|string',
            'headlineEN'  => 'nullable|string',
            'contentTH'  => 'nullable|string',
            'contentEN'  => 'nullable|string',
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
        if ($request->filled('headlineTH')) {
            $homeWelcome->headlineTH = $validated['headlineTH'];
        }
        if ($request->filled('headlineEN')) {
            $homeWelcome->headlineEN = $validated['headlineEN'];
        }
        if ($request->filled('contentTH')) {
            $homeWelcome->contentTH = $validated['contentTH'];
        }
        if ($request->filled('contentEN')) {
            $homeWelcome->contentEN = $validated['contentEN'];
        }
        $homeWelcome->save();

        return redirect()
            ->route('admin.banner2.show')
            ->with('success', 'อัปเดตข้อมูล  เรียบร้อยแล้ว');
    }
}
