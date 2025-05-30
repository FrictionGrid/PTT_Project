<?php

namespace App\Http\Controllers;


use App\Models\companytimeline;
use Illuminate\Support\Facades\App;

class CompanyprofileController extends Controller
{
    public function company()
    {
        $locale = session('locale', config('app.locale'));
        App::setLocale($locale); // สำคัญ  //

         $timelines = CompanyTimeline::orderBy('id', 'desc')->get();



      return view('company-profile', compact('timelines', 'locale'));

        
    }
}
