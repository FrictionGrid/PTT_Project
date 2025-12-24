<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HomeProcure;

class AdminProcureController extends Controller
{
    /**
     * แสดงหน้าข้อมูล Home Procurement (Read)
     */
    public function show()
    {
        // ดึงข้อมูล record แรก (สมมติมีแค่แถวเดียว)
        $homePro = HomeProcure::first();

        // ถ้ายังไม่มี record ให้สร้าง placeholder เปล่า ๆ
        if (! $homePro) {
            $homePro = new HomeProcure([
                'headlineTH' => null,
                'headlineEN' => null,
                'contentTH'  => null,
                'contentEN'  => null,
                'image'      => null,
            ]);
            // บันทึก placeholder ไว้ในฐานข้อมูล เพื่อให้มี ID สำหรับแก้ไข
            $homePro->save();
        }

        return view('admin.homepro', [
            'homePro' => $homePro,
        ]);
    }

    /**
     * แสดงฟอร์มแก้ไข Home Procurement (Edit – View)
     */
    public function edit($id)
    {
        // หา record ตาม id หรือ 404
        $homePro = HomeProcure::findOrFail($id);

        return view('admin.edit_homepro', [
            'homePro' => $homePro,
        ]);
    }

    /**
     * บันทึกการแก้ไข Home Procurement (Update)
     */
    public function update(Request $request, $id)
    {
        // หา record ตาม id
        $homePro = HomeProcure::findOrFail($id);

        // Validate ข้อมูล
        $validated = $request->validate([
            'image'      => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'headlineTH' => 'nullable|string',
            'headlineEN' => 'nullable|string',
            'contentTH'  => 'nullable|string',
            'contentEN'  => 'nullable|string',
        ]);

        // ถ้ามีการอัปโหลดรูปใหม่ ให้ลบรูปเก่าและอัปโหลดใหม่
        if ($request->hasFile('image')) {
            if ($homePro->image) {
                $oldImage = public_path($homePro->image);
                if (file_exists($oldImage)) {
                    @unlink($oldImage);
                }
            }
            $file     = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            // เก็บค่า relative path (public/images/...)
            $homePro->image = 'images/' . $filename;
        }

        // ถ้ามีข้อความใหม่ ให้อัปเดต (ถ้าไม่กรอก จะคงค่าเดิม)
        if ($request->filled('headlineTH')) {
            $homePro->headlineTH = $validated['headlineTH'];
        }
        if ($request->filled('headlineEN')) {
            $homePro->headlineEN = $validated['headlineEN'];
        }
        if ($request->filled('contentTH')) {
            $homePro->contentTH = $validated['contentTH'];
        }
        if ($request->filled('contentEN')) {
            $homePro->contentEN = $validated['contentEN'];
        }

        $homePro->save();

        return redirect()
            ->route('admin.homepro.show')
            ->with('success', 'อัปเดตข้อมูล Home Procurement เรียบร้อยแล้ว');
    }
}
