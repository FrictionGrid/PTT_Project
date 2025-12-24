<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Models\Category;

class ProcurementController extends Controller
{
    /**
     * แสดงหน้าประกาศ Procurement พร้อมฟังก์ชั่น Search, Filter by Category และ Pagination
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // เริ่มต้น query พร้อม eager load ความสัมพันธ์ category
        $query = Announcement::with('category');

        // ฟังก์ชั่นค้นหา (q) ใน announce_number, name_th, name_en
        if ($search = $request->input('q')) {
            $query->where(function ($q2) use ($search) {
                $q2->where('announce_number', 'like', "%{$search}%")
                   ->orWhere('name_th',          'like', "%{$search}%")
                   ->orWhere('name_en',          'like', "%{$search}%");
            });
        }

        // ฟังก์ชั่นกรองตามประเภท (category_id)
        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        // เรียงตามวันที่อังกฤษ (เก็บในคอลัมน์ date_en ที่เป็น YYYY-MM-DD) 
        // หรือสามารถเปลี่ยนเป็น created_at ได้ถ้าต้องการ
        $announcements = $query
            ->orderBy('date_en', 'desc')
            ->paginate(10)
            ->withQueryString(); // รักษา query string ของ q และ category_id

        // ดึงรายการประเภททั้งหมด เพื่อแสดงใน dropdown filter
        $categories = Category::all();

        // ส่งตัวแปรไปยัง view procurement.blade.php
        return view('procurement', [
            'announcements' => $announcements,
            'categories'    => $categories,
            'search'        => $search,
            'categoryId'    => $categoryId,
        ]);
    }
}