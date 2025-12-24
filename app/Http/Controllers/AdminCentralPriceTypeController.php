<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CentralPriceType;


class AdminCentralPriceTypeController extends Controller
{
    /**
     * Display a listing of the central price types.
     */
    public function index(){
        $types = CentralPriceType::all();
        return view('admin.centraltest', compact('types'));
    }

    /**
     * Show the form for creating a new central price type.
     */
    //public function create()
   // {
    //    return view('admin.types.central.create');
   // }

    /**
     * Store a newly created central price type in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nameth' => 'required|string|max:255',
        ]);

        CentralPriceType::create([
            'nameth' => $request->name,
        ]);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'เพิ่มประเภทราคากลางเรียบร้อย');
    }

    /**
     * Show the form for editing the specified central price type.
     */
   // public function edit(CentralPriceType $type)
    //{
   //     return view('admin.types.central.edit', compact('type'));
   // }

    /**
     * Update the specified central price type in storage.
     */
   // public function update(Request $request, CentralPriceType $type)
   // {
     //   $request->validate([
     //       'name' => 'required|string|max:255',
      //  ]);
//
      //  $type->update([
      //      'name' => $request->name,
      //  ]);
///
      //  return redirect()
       //     ->route('admin.central-types.index')
       //     ->with('success', 'แก้ไขประเภทราคากลางเรียบร้อย');
 //   }

    /**
     * Remove the specified central price type from storage.
     */
    public function destroy(CentralPriceType $type)
    {
        $type->delete();

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'ลบประเภทราคากลางเรียบร้อย');
    }
}
