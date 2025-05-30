<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;  
use App\Models\Service;
use Illuminate\Support\Facades\App;

class AdminWelcomeController extends Controller
{

    public function show()
    {
        return view('admin.homewelcome');
    }
    
        // input ข้อมูล //
        public function service(Request $request)
    {
        $request->validate([
            'contentTH' => 'required',
            'contentEN' => 'required',
        ]);
        Service::create([
            'contentTH' => $request->contentTH,
            'contentEN' => $request->contentEN,
        ]);
        return redirect()->route('admin.service')->with('success', 'บันทึกข้อมูลเรียบร้อย');
        
    }      
}
