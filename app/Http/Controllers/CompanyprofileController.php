<?php

namespace App\Http\Controllers;

use App\Models\CompanyContent;
use App\Models\CompanyContenttwo;
use App\Models\companytimeline;
use App\Models\BannerAbout;
use App\Models\aboutbannertwo;
use App\Models\texttimeline;
use Illuminate\Support\Facades\App;

class CompanyprofileController extends Controller
{
    public function company()
    {
        $locale = session('locale', config('app.locale'));
        App::setLocale($locale); // สำคัญ  //


        $firstImage = BannerAbout::pluck('image');
        $secondImage = aboutbannertwo::pluck('image');
        $timelines = CompanyTimeline::orderBy('id', 'desc')->get()->reverse();;
        $Content = CompanyContent::orderBy('id', 'desc')->take(1)->first();
        $Contenttwo = CompanyContenttwo::orderBy('id', 'desc')->take(1)->first();
        $Contentthree = aboutbannertwo::orderBy('id', 'desc')->take(1)->first();
        $Contentfour = texttimeline::orderBy('id', 'desc')->take(1)->first();
        $imagePaths   = $firstImage->first();
        $imagePathtwos   = $secondImage->first();
        if ($Content) {
            if ($locale  === 'th') {
                $Textone = $Content->contentTH;
            } elseif ($locale === 'en') {
                $Textone = $Content->contentEN;
            }
        } else {
            $detail1 = null;
        }

        if ($Contenttwo) {
            if ($locale  === 'th') {
                $Texttwo = $Contenttwo->TopicTH;
            } elseif ($locale === 'en') {
                $Texttwo = $Contenttwo->TopicEN;
            }
        } else {
            $detail1 = null;
        }


        if ($Contenttwo) {
            if ($locale  === 'th') {
                $Textthree = $Contenttwo->Topic_TH;
            } elseif ($locale === 'en') {
                $Textthree = $Contenttwo->Topic_EN;
            }
        } else {
            $detail1 = null;
        }


        if ($Contenttwo) {
            if ($locale  === 'th') {
                $Textfour = $Contenttwo->contentTH;
            } elseif ($locale === 'en') {
                $Textfour = $Contenttwo->contentEN;
            }
        } else {
            $detail1 = null;
        }

        if ($Contenttwo) {
            if ($locale  === 'th') {
                $Textfive = $Contenttwo->headlineTH;
            } elseif ($locale === 'en') {
                $Textfive = $Contenttwo->headlineEN;
            }
        } else {
            $detail1 = null;
        }

        //

        if ($Contentthree) {
            if ($locale  === 'th') {
                $Textsix = $Contentthree->headlineTH;
            } elseif ($locale === 'en') {
                $Textsix = $Contentthree->headlineEN;
            }
        } else {
            $detail1 = null;
        }

        if ($Contentthree) {
            if ($locale  === 'th') {
                $Textseven = $Contentthree->contentTH;
            } elseif ($locale === 'en') {
                $Textseven = $Contentthree->contentEN;
            }
        } else {
            $detail1 = null;
        }

        if ($Contentfour) {
            if ($locale  === 'th') {
                $Texteight = $Contentfour->TopicTH;
            } elseif ($locale === 'en') {
                $Texteight = $Contentfour->TopicEN;
            }
        } else {
            $detail1 = null;
        }

        if ($Contentfour) {
            if ($locale  === 'th') {
                $Textnine = $Contentfour->TextTH;
            } elseif ($locale === 'en') {
                $Textnine = $Contentfour->TextEN;
            }
        } else {
            $detail1 = null;
        }


        return view('company-profile', [
            'timelines' => $timelines,
            'locale'    => $locale,
            'Textone'   => $Textone,
            'Texttwo'   => $Texttwo,
            'Textthree'   => $Textthree,
            'Textfour'   => $Textfour,
            'Textfive'   => $Textfive,
            'Textsix'   => $Textsix,
            'Textseven'   => $Textseven,
            'Texteight'   => $Texteight,
            'Textnine'   => $Textnine,
            'imagePaths'   => $imagePaths,
            'imagePathtwos'   => $imagePathtwos,

        ]);
    }
}
