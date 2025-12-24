<?php


namespace App\Http\Controllers;

use App\Models\Bannerallabout;
use App\Models\AboutlngInform;
use Illuminate\Support\Facades\App;

class AboutAboutController extends Controller
{
    public function company()
    {
        // 1. อ่าน locale จาก session (fallback เป็น config('app.locale'))
        $locale = session('locale', config('app.locale'));
        App::setLocale($locale);

        // 2. ดึงภาพแรกจาก Bannerallabout
        $imagePath = Bannerallabout::pluck('image')->first();

        // 3. ดึงข้อมูล AboutlngInform แถวแรก
        $info = AboutlngInform::first();

        // 4. เลือกฟิลด์ภาษาอัตโนมัติ
        //    สมมติ locale มีค่า 'th' หรือ 'en'
        $suffix = strtoupper($locale); // 'TH' หรือ 'EN'
        // ถ้าไม่มีข้อมูล info ให้เป็น null
        $textone   = $info?->{"Topic{$suffix}"};
        $texttwo   = $info?->{"Text{$suffix}"};
        $textthree = $info?->{"Texttwo{$suffix}"};
        $textfour  = $info?->{"content{$suffix}"};
        $textfive  = $info?->{"Topictwo{$suffix}"};
        $textsix   = $info?->{"contenttwo{$suffix}"};

        // 5. ส่งข้อมูลไปยัง view
        return view('aboutlng', compact(
            'locale',
            'imagePath',
            'textone',
            'texttwo',
            'textthree',
            'textfour',
            'textfive',
            'textsix'
        ));
    }
}