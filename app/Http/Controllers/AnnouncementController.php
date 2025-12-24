<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    /** แสดงรายการประกาศ */
    public function index()
    {
        $announcements = Announcement::with('category')->get();
        return view('admin.announcements', compact('announcements'));
    }

    /** แสดงฟอร์มสร้าง */
    public function create()
    {
        $categories = Category::all();
        return view('admin.announcements_form', compact('categories'));
    }

    /** บันทึกประกาศใหม่ */
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'     => 'required|exists:categories,id',
            'announce_number' => 'required|string|max:255',
            'name_th'         => 'required|string|max:255',
            'name_en'         => 'required|string|max:255',
            'date_th'         => 'required|string|max:255',
            'date_en'         => 'required|string|max:255',
            'pdf_file'        => 'nullable|file|mimes:pdf|max:2048',
        ]);

        if ($file = $request->file('pdf_file')) {
            $data['pdf_file'] = $file->store('pdfs', 'public');
        }

        Announcement::create($data);
        return redirect()->route('admin.announcements.index')
                         ->with('success', 'เพิ่มประกาศสำเร็จ');
    }

    /** แสดงฟอร์มแก้ไข */
    public function edit(Announcement $announcement)
    {
        $categories = Category::all();
        return view('admin.edit_anouncements', compact('announcement', 'categories'));
    }

    /** อัปเดตประกาศ */
    public function update(Request $request, Announcement $announcement)
    {
        $data = $request->validate([
            'category_id'     => 'required|exists:categories,id',
            'announce_number' => 'required|string|max:255',
            'name_th'         => 'required|string|max:255',
            'name_en'         => 'required|string|max:255',
            'date_th'         => 'required|string|max:255',
            'date_en'         => 'required|string|max:255',
            'pdf_file'        => 'nullable|file|mimes:pdf|max:2048',
        ]);

        if ($file = $request->file('pdf_file')) {
            if ($announcement->pdf_file) {
                Storage::disk('public')->delete($announcement->pdf_file);
            }
            $data['pdf_file'] = $file->store('pdfs', 'public');
        }

        $announcement->update($data);
        return redirect()->route('admin.announcements.index')
                         ->with('success', 'อัปเดตประกาศสำเร็จ');
    }

    /** ลบประกาศ */
    public function destroy(Announcement $announcement)
    {
        if ($announcement->pdf_file) {
            Storage::disk('public')->delete($announcement->pdf_file);
        }
        $announcement->delete();
        return redirect()->route('admin.announcements.index')
                         ->with('success', 'ลบประกาศสำเร็จ');
    }
}