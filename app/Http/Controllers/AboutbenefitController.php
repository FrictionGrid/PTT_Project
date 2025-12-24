<?php

namespace App\Http\Controllers;


use App\Models\AboutBannerbenefit;
use App\Models\benefitcontent;
use Illuminate\Support\Facades\App;

class AboutbenefitController extends Controller
{
    public function show()
    {
        $locale = session('locale', config('app.locale'));
        App::setLocale($locale); // สำคัญ  //


        $firstImage = AboutBannerbenefit::pluck('image');
        $Content = benefitcontent::orderBy('id', 'desc')->take(1)->first();
        $imagePaths   = $firstImage->first();
        if ($Content) {
            if ($locale  === 'th') {
                $Textone = $Content->contentTH;
            } elseif ($locale === 'en') {
                $Textone = $Content->contentEN;
            }
        } else {
            $detail1 = null;
        }
      



        return view('Aboutbenefit', [     
            'locale'    => $locale,
            'imagePaths'   => $imagePaths,
             'Textone'   => $Textone
        ]);
    }
}
