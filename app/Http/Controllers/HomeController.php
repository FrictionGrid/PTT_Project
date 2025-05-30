<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\HomeWelcome;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class HomeController extends Controller
{
    public function home()
    {
        $locale = session('locale', config('app.locale'));
        App::setLocale($locale); // สำคัญ  //



        // banner part //
        $Band = Banner::orderBy('id', 'desc')->take(1)->get();
        $Text = $Band[0] ?? null;
        if ($Text) {
            if ($locale  === 'th') {
                $Textone = $Text->headlineTH;
            } elseif ($locale === 'en') {
                $Textone = $Text->headlinEN;
            }
        } else {
            $detail1 = null;
        }
        if ($Text) {
            if ($locale  === 'th') {
                $Texttwo = $Text->contentTH;
            } elseif ($locale === 'en') {
                $Texttwo = $Text->contentEN;
            }
        } else {
            $detail1 = null;
        }
        $picone = $Text->image1;
        $pictwo = $Text->image2;
        $picthree = $Text->image3;
        $picfour = $Text->image4;

        // welcome part //
        $home = HomeWelcome::orderBy('id', 'desc')->take(1)->get();
        if (!$home->isEmpty()) {
            $record = $home[0];
            if ($locale  === 'th') {
                $Textthree = $record->topic_TH;
                $Textfour = $record->text_TH;
            } elseif ($locale === 'en') {
                $Textthree = $record->topic_EN;
                $Textfour = $record->text_EN;
            }
        } else {
            $Textthree = null;
            $Textfour = null;
        }
        $picfive = $record->image;



        // ส่ง $detail เป็น array  ไปที่ view
        return view('home', [
            'Textone' => $Textone,
            'Texttwo' => $Texttwo,
            'Textthree' => $Textthree,
            'Textfour' => $Textfour,
            'picone' => $picone,
            'pictwo' => $pictwo,
            'picthree' => $picthree,
            'picfour' => $picfour,
            'picfive' => $picfive,
        ]);
    }
}
