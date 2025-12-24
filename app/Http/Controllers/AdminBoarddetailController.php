<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Board;
use App\Models\Boarddetail;

class AdminBoarddetailController extends Controller
{
    public function store(Request $request)
    {

        
        $validated = $request->validate([
            'board_member_id' => 'required|exists:board_members,id',
            'title' => 'required',
            'content' => 'required'
        ]);

        BoardDetail::create($validated);
        return back()->with('success', 'เพิ่มหัวข้อเรียบร้อย');
    }

    public function update(Request $request, $id)
    {
        $detail = BoardDetail::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required',
            'content' => 'required'
        ]);

        $detail->update($validated);
        return back()->with('success', 'อัปเดตรายละเอียดเรียบร้อย');
    }

    public function destroy($id)
    {
        $detail = BoardDetail::findOrFail($id);
        $detail->delete();
        return back()->with('success', 'ลบหัวข้อเรียบร้อย');
    }
}
