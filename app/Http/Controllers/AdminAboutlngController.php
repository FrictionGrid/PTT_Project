<?php

namespace App\Http\Controllers;

use App\Models\AboutlngInform;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminAboutlngController extends Controller
{
    /**
     * แสดงฟอร์มแก้ไข About Inform
     */
    public function edit()
    {
        // 1. ดึงหรือสร้าง record แรก
        $content = AboutlngInform::firstOrCreate(
            [],
            [
                'contentTH'    => '',
                'contentEN'    => '',
                'contenttwoTH' => '',
                'contenttwoEN' => '',
                'TopicTH'      => '',
                'TopicEN'      => '',
                'TextTH'       => '',
                'TextEN'       => '',
                'TexttwoTH'    => '',
                'TexttwoEN'    => '',
                'TopictwoTH'    => '',
                'TopictwoEN'    => '',

            ]
        );

        // 2. ส่งทั้งตัวแปร $content ให้ view ไปใช้โดยตรง
        return view('admin.aboutlng', compact('content'));
    }

    /**
     * บันทึกอัปเดตข้อมูลหลัก About Inform
     */
    public function update(Request $request, $id)
    {
        $rules = [
            'contentTH'    => 'nullable|string',
            'contentEN'    => 'nullable|string',
            'contenttwoTH' => 'nullable|string',
            'contenttwoEN' => 'nullable|string',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $content = AboutlngInform::findOrFail($id);

        foreach (['contentTH', 'contentEN', 'contenttwoTH', 'contenttwoEN'] as $field) {
            if ($request->filled($field)) {
                $content->$field = $request->input($field);
            }
        }

        $content->save();

        return redirect()
            ->route('admin.aboutinform.edit')
            ->with('success', 'บันทึกข้อมูล About Inform สำเร็จแล้ว');
    }

    /**
     * บันทึกอัปเดตข้อความ Header/Vision/Headline
     */
    public function text(Request $request, $id)
    {
        $rules = [
            'TopicTH'      => 'nullable|string|max:255',
            'TopicEN'      => 'nullable|string|max:255',
            'TextTH'     => 'nullable|string',
            'TextEN'     => 'nullable|string',
            'TexttwoTH'   => 'nullable|string',
            'TexttwoEN'   => 'nullable|string',
            'TopictwoTH'   => 'nullable|string',
            'TopictwoEN'   => 'nullable|string',
        ];
        $validated = $request->validate($rules);

        $content = AboutlngInform::findOrFail($id);

        // อัปเดตเฉพาะค่าที่กรอกใหม่
        $mapping = [
            'TopicTH'    => 'TopicTH',
            'TopicEN'    => 'TopicEN',
            'TextTH'   => 'TextTH',
            'TextEN'   => 'TextEN',
            'TexttwoTH' => 'TexttwoTH',
            'TexttwoEN' => 'TexttwoEN',
            'TopictwoTH' => 'TopictwoTH',
            'TopictwoEN' => 'TopictwoEN',
        ];
        foreach ($mapping as $input => $column) {
            if ($request->filled($input)) {
                $content->$column = $validated[$input];
            }
        }

        $content->save();

        return redirect()
            ->route('admin.aboutinform.edit')
            ->with('success', 'บันทึกข้อความ About Inform สำเร็จแล้ว');
    }
}
