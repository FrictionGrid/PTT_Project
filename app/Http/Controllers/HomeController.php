<?php

namespace App\Http\Controllers;


use App\Models\HomeWelcome;
use App\Models\BannerHome;
use App\Models\BannerHometext;
use App\Models\HomeService;
use App\Models\HomeProcure;
use App\Models\AboutLNGtext;
use App\Models\AboutLNG;
use Illuminate\Support\Facades\App;

class HomeController extends Controller
{
    public function home()
    {
        $locale = session('locale', config('app.locale'));
        App::setLocale($locale); // สำคัญ  //

        // banner pic //
        $picall = BannerHome::orderBy('id', 'desc')
            ->pluck('image');

        // banner part //
        $Band = BannerHometext::orderBy('id', 'desc')->take(1)->get();
        $Text = $Band[0] ?? null;
        if ($Text) {
            if ($locale  === 'th') {
                $Textone = $Text->headlineTH;
            } elseif ($locale === 'en') {
                $Textone = $Text->headlineEN;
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

        // service part text//

        // service part //
        $service = HomeService::orderBy('id', 'desc')->take(1)->get();
        $Textservice = $service[0] ?? null;
        if ($Textservice) {
            if ($locale  === 'th') {
                $Textfive = $Textservice->contentTH;
            } elseif ($locale === 'en') {
                $Textfive = $Textservice->contentEN;
            }
        } else {
            $detail1 = null;
        }
        $picsix = $Textservice->image;

        // about lng //
        $About = AboutLNG::orderBy('id', 'desc')
            ->limit(3)
            ->get();
        if (!$About->isEmpty()) {
            // record แถวแรก
            if (isset($About[0])) {
                $rec = $About[0];
                if ($locale === 'th') {
                    $TopicEight  = $rec->TopicTH;
                    $TextEight   = $rec->contentTH;
                } else {
                    $TopicEight  = $rec->TopicEN;
                    $TextEight   = $rec->contentEN;
                }
            }

            // record แถวที่สอง
            if (isset($About[1])) {
                $rec = $About[1];
                if ($locale === 'th') {
                    $TopicNine    = $rec->TopicTH;
                    $TextNine    = $rec->contentTH;
                } else {
                    $TopicNine     = $rec->TopicEN;
                    $TextNine    = $rec->contentEN;
                }
            }

            // record แถวที่สาม
            if (isset($About[2])) {
                $rec = $About[2];
                if ($locale === 'th') {
                    $TopicTen      = $rec->TopicTH;
                    $TextTen     = $rec->contentTH;
                } else {
                    $TopicTen     = $rec->TopicEN;
                    $TextTen     = $rec->contentEN;
                }
            }
        }
        $piceight = $About[0]->icon;
        $picnine = $About[1]->icon;
        $picten = $About[2]->icon;

        // about lng  text //
          $Abouttext = AboutLNGtext::orderBy('id', 'desc')->take(1)->get();
           $AboutText = $Abouttext[0] ?? null;
        if ($AboutText) {
            if ($locale  === 'th') {
                $Textele = $AboutText->TopicTH	;
            } elseif ($locale === 'en') {
                $Textele = $AboutText->TopicEN	;
            }
        } else {
            $detail1 = null;
        }
         if ($AboutText) {
            if ($locale  === 'th') {
                $Texttwel = $AboutText->TextTH;
            } elseif ($locale === 'en') {
                $Texttwel = $AboutText->TextEN;
            }
        } else {
            $detail1 = null;
        }



        // procure part //
        $Procure = HomeProcure::orderBy('id', 'desc')->take(1)->get();
        $TextProcure = $Procure[0] ?? null;
        if ($TextProcure) {
            if ($locale  === 'th') {
                $Textsix = $TextProcure->headlineTH;
            } elseif ($locale === 'en') {
                $Textsix = $TextProcure->headlineEN;
            }
        } else {
            $detail1 = null;
        }
        if ($TextProcure) {
            if ($locale  === 'th') {
                $Textseven = $TextProcure->contentTH;
            } elseif ($locale === 'en') {
                $Textseven = $TextProcure->contentEN;
            }
        } else {
            $detail1 = null;
        }
        $picseven = $TextProcure->image;





        // ส่ง $detail เป็น array  ไปที่ view
        return view('home', [
            'Textone' => $Textone,
            'Texttwo' => $Texttwo,
            'Textthree' => $Textthree,
            'Textfour' => $Textfour,
            'Textfive' => $Textfive,
            'Textsix' => $Textsix,
            'Textseven' => $Textseven,
            'picone' => $picone,
            'pictwo' => $pictwo,
            'picthree' => $picthree,
            'picfour' => $picfour,
            'picfive' => $picfive,
            'picsix' => $picsix,
            'picseven' => $picseven,
            'piceight' => $piceight,
            'picnine' => $picnine,
            'picten' => $picten,
            'picall' => $picall,
            'TopicEight' => $TopicEight,
            'TextEight' => $TextEight,
            'TopicNine' => $TopicNine,
            'TextNine' => $TextNine,
            'TopicTen' => $TopicTen,
            'TextTen' => $TextTen,
            'Textele' => $Textele,
            'Texttwel' => $Texttwel,

        ]);
    }
}
