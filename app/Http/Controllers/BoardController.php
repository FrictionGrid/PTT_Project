<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Bannerboard;
use App\Models\structure;
use Illuminate\Support\Facades\App;

class BoardController extends Controller
{
    public function home()
    {
        // ตั้งค่า locale
        $locale = session('locale', config('app.locale'));
        App::setLocale($locale);

        //banner //
         $firstImage = Bannerboard::pluck('image');
          $imagePaths   = $firstImage->first();
         $secondImage = structure::pluck('image');
          $structures   = $secondImage->first();

        // ดึงข้อมูลบอร์ดทั้งหมด เรียงตาม id
        $boards    = Board::orderBy('id')->get();
        $chairman  = $boards->first();    // รายการแรก = ประธานกรรมการ
        $directors = $boards->skip(1);    // หลังจากนั้น = กรรมการ

        return view('board', compact('chairman', 'directors','locale' ,'imagePaths','structures'));
    }

    public function show(Board $board)
    {
        // ดึงรายละเอียดพร้อมกัน (eager load)
         $boards = Board::with('details')->get();
      

          $locale = session('locale', config('app.locale'));
        App::setLocale($locale);

        return view('boarddetail', compact('board','locale' ));
    }
}
