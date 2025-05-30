<?php

namespace App\Http\Controllers;
use App\Models\contact;



use Illuminate\Support\Facades\App;

class ContractController extends Controller
{
  public function contract()
  {
    $locale = session('locale', config('app.locale'));
    App::setLocale($locale); // สำคัญ  //
    // contract part //
    $contact = Contact::orderBy('id', 'desc')->take(2)->get();
    $one = $contact[0] ?? null;
    $two = $contact[1] ?? null;
    
      if ($one) {
            if ($locale  === 'th') {
                $Nameone = $one->name_TH;
                $addressone = $one->address_TH;

            } elseif ($locale === 'en') {
                $Nameone = $one->name_EN;
                $addressone = $one->address_EN;
            }
        } else {
            $Nameone = null;
        }

        if ($two) {
            if ($locale  === 'th') {
                $Nametwo = $two->name_TH;
                $addresstwo = $two->address_TH;
            } elseif ($locale === 'en') {
                $Nametwo= $two->name_EN;
                $addresstwo = $two->address_TH;
            }
        } else {
            $Nametwo = null;
        }
         $picone = $one->image;
         $pictwo = $two->image;
         $telone = $one->phone;
         $teltwo = $two->phone;
         $mapone = $one->google_maps_link	;
         $maptwo = $two->google_maps_link	;
         $mailone = $one->email;
         $mailtwo = $two->email;
       


 return view('contract', [
            'Nameone' => $Nameone,
            'Nametwo' => $Nametwo,
            'addressone' => $addressone,
            'addresstwo' => $addresstwo,
            'picone' => $picone,
            'pictwo' => $pictwo,
            'telone' => $telone,
            'teltwo' =>  $teltwo,
            'mapone' => $mapone,
            'maptwo' => $maptwo,
            'mailone' => $mailone,
            'mailtwo' =>  $mailtwo,
            
        ]);
  }
}
