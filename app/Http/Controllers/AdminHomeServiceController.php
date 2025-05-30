<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;  
use App\Models\Banner;
use Illuminate\Support\Facades\App;

class AdminHomeServiceController extends Controller
{

    public function show()
    {
        return view('admin.homeservice');
    }
    
        // input ข้อมูล //
        public function service(Request $request)
    {
        $request->validate([
            'contentTH' => 'required',
            'contentEN' => 'required',
        ]);
        Banner::create([
            'contentTH' => $request->contentTH,
            'contentEN' => $request->contentEN,
        ]);
        return redirect()->route('admin.homebanner')->with('success', 'บันทึกข้อมูลเรียบร้อย');
        
    }      
}
