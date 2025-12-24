<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BannerHome;
use App\Models\BannerHometext;
use Illuminate\Support\Facades\DB;

class AdminHomeController extends Controller
{
    /**
     * แสดงภาพ Banner ทั้งหมด
     */
    public function show()
    {
        $imagePaths = BannerHome::pluck('image', 'id');
        $alltext = BannerHometext::first();
        $Textone   = $alltext->headlineTH;
        $Texttwo   = $alltext->headlineEN;
        $Textthree = $alltext->contentTH;
        $Textfour  = $alltext->contentEN;
        $ids       = $alltext->id;

        return view('admin.homebanner', [
            'imagePaths' => $imagePaths,
            'Textone'    => $Textone,
            'Texttwo'    => $Texttwo,
            'Textthree'  => $Textthree,
            'Textfour'   => $Textfour,
            'ids'        => $ids,
        ]);
    }

    //… (เมธอด home, destroy, update, text ตามเดิม)

    /**
     * แสดงฟอร์มแก้ไข Banner (Edit – View)
     */
    public function edit($id)
    {
        // 1. หาเรคอร์ด BannerHome ตาม id (หรือ 404 หากไม่พบ)
        $banner = BannerHome::findOrFail($id);

        // 2. เตรียมตัวแปรสำหรับส่งไปยัง view
        //    เราต้องการแค่รูปเดิมและ id ไปให้ฟอร์ม (ถ้ามีข้อมูลอื่นก็ส่งเพิ่มได้)
        return view('admin.edit_homebanner', [
            'banner' => $banner,
        ]);
    }

    /**
     * บันทึกอัปเดต Banner (Update – Action)
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,gif,svg|max:2048',
        ]);

        $banner = BannerHome::findOrFail($id);

        // ถ้ามีไฟล์ใหม่อัปโหลดเข้ามา ให้ย้ายและอัปเดต path
        if ($request->hasFile('image')) {
            $file     = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('/images'), $filename);
            $data['image'] = 'images/' . $filename;
        } else {
            // ถ้าไม่ได้เลือกไฟล์ใหม่ ให้ไม่แก้ไขค่า image (เอาค่าเก่าไว้)
            unset($data['image']);
        }

        // 3. อัปเดตข้อมูล
        $banner->update($data);

        return redirect()
            ->route('admin.home')
            ->with('success', 'แก้ไข Banner สำเร็จ');
    }

        // text banner //
   public function text(Request $request)
{
    // 1. Validate ข้อมูลที่มาจากฟอร์ม
    $validated = $request->validate([
        'headlineTH' => 'required|string|max:255',
        'headlineEN' => 'required|string|max:255',
        'contentTH'  => 'required|string',
        'contentEN'  => 'required|string',
    ]); 
  
    $all = BannerHometext::findOrFail($request->id); 
  

    // 3. ใส่ข้อมูลจาก $validated ลงไป
    $all->headlineTH = $validated['headlineTH'];
    $all->headlineEN = $validated['headlineEN'];
    $all->contentTH  = $validated['contentTH'];
    $all->contentEN  = $validated['contentEN'];
   

    // 4. เช็คว่ามีการแก้ไขฟิลด์ optional หรือไม่ (topic_TH, topic_EN, text_TH, text_EN)
    if ($request->filled('topic_TH')) {
        $all->topic_TH = $request->topic_TH;
    }
    if ($request->filled('topic_EN')) {
        $all->topic_EN = $request->topic_EN;
    }
    if ($request->filled('text_TH')) {
        $all->text_TH = $request->text_TH;
    }
    if ($request->filled('text_EN')) {
        $all->text_EN = $request->text_EN;
    }
    

    // 5. บันทึกข้อมูลลงฐานข้อมูล
    $all->save();
   

    // 6. ส่งกลับ (redirect) ไปยังหน้า admin.home พร้อมข้อความสำเร็จ
    return redirect()
        ->route('admin.home')
        ->with('success', 'บันทึกข้อมูลเรียบร้อยแล้ว');
  
}
// input ข้อมูล //
    public function home(Request $request)
    {
        // 1. ตรวจสอบไฟล์ที่อัปโหลด
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,gif,svg|max:2048',
        ]);

        // 2. เตรียมไฟล์และสร้างชื่อไม่ซ้ำ
        $file     = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();

        // 3. ย้ายไฟล์ไปเก็บใน public/images (แน่ใจว่าโฟลเดอร์ public/images มีอยู่แล้ว)
        $file->move(public_path('/images'), $filename);

        // 4. สร้างค่า path ที่จะเก็บลง DB (relative ต่อ public/)
        $path = 'images/' . $filename;

        // 5. สร้างเรคอร์ดใหม่ในตาราง banners (ใช้ค่า path ที่เราเพิ่งตั้ง)
        $banner = BannerHome::create([
            'image' => $path,
        ]);

        // 4. รีไดเรกต์กลับไปหน้า listing พร้อม flash message
        return redirect()
            ->route('admin.homepost')
            ->with('success', 'เพิ่มรูป Banner สำเร็จ');
    }

    /**
     * ลบ Banner และไฟล์รูปภาพ
     */
    public function destroy($id)
    {
        // ค้นหา Banner ตาม id หรือแสดง 404
        $banner = BannerHome::findOrFail($id);

        // ลบ record จากฐานข้อมูล
        $banner->delete();

        // Redirect กลับพร้อมข้อความสำเร็จ
        return redirect()
            ->route('admin.home')
            ->with('success', 'ลบ Banner สำเร็จ');
    }

}
