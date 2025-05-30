<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pro;

class ProcurementController extends Controller
{
    // ฟังก์ชั่นหน้าแสดงประกาศทั้งหมด + Search + Pagination
    public function index(Request $request)
    {
        $query = Pro::query();

        // ฟังก์ชั่นค้นหา (ตามชื่อ, เลขที่ประกาศ, เลขที่โครงการ)
        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('project_name', 'like', '%' . $search . '%')
                  ->orWhere('announce_no', 'like', '%' . $search . '%');
            });
        }

        $procurements = $query->orderBy('announce_date', 'desc')->paginate(10);

        return view('procurement', [
            'procurements' => $procurements,
            'total' => $procurements->total(),
            'search' => $search,
        ]);
    }
}