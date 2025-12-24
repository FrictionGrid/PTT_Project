<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HomeService;

class AdminHomeServiceController extends Controller
{
    /**
     * แสดงหน้ารายการ HomeService (Read)
     */
    public function show()
    {
        // ดึงข้อมูล record แรก (สมมติมีแค่แถวเดียว)
        $homeService = HomeService::first();

        // ถ้ายังไม่มีเรคอร์ด ให้สร้าง placeholder เปล่า ๆ
        if (! $homeService) {
            $homeService = new HomeService([
                'contentTH' => null,
                'contentEN' => null,
                'image'     => null,
            ]);
        }

        return view('admin.homeservice', [
            'homeService' => $homeService,
        ]);
    }

    /**
     * แสดงฟอร์มแก้ไข HomeService (Edit – View)
     */
    public function edit($id)
    {
        // หาเรคอร์ดตาม id หรือ 404
        $homeService = HomeService::findOrFail($id);

        return view('admin.edit_servehome', [
            'homeService' => $homeService,
        ]);
    }

    /**
     * บันทึกการแก้ไข HomeService (Update)
     */
    public function update(Request $request, $id)
    {
        // หาเรคอร์ดตาม id
        $homeService = HomeService::findOrFail($id);

        // Validate ข้อมูล
        $validated = $request->validate([
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'contentTH' => 'nullable|string',
            'contentEN' => 'nullable|string',
        ]);

        // ถ้ามีการอัปโหลดรูปใหม่ ให้ลบรูปเก่าและอัปโหลดใหม่
        if ($request->hasFile('image')) {
            if ($homeService->image) {
                $oldImage = public_path($homeService->image);
                if (file_exists($oldImage)) {
                    @unlink($oldImage);
                }
            }
            $file     = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            // เก็บค่า relative path (public/images/...)
            $homeService->image = 'images/' . $filename;
        }

        // ถ้ามีข้อความใหม่ ให้อัปเดต (ถ้าไม่กรอก จะคงค่าเดิม)
        if ($request->filled('contentTH')) {
            $homeService->contentTH = $validated['contentTH'];
        }
        if ($request->filled('contentEN')) {
            $homeService->contentEN = $validated['contentEN'];
        }

        $homeService->save();

        return redirect()
            ->route('admin.homeservice.show')
            ->with('success', 'อัปเดตข้อมูลเรียบร้อย');
    }
}
