<?php

// app/Http/Controllers/AdminBoardController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Board;
use App\Models\Boarddetail;
use Illuminate\Support\Facades\Storage;

  use Illuminate\Support\Facades\File; 


class AdminBoardController extends Controller
{
    public function index()
    {
        $members = Board::orderBy('id', 'asc')
            ->get();

        $details = Boarddetail::all();
        return view('admin.board', compact('members', 'details'));
    }

    public function create()
    {
        return view('admin.board_form');
    }

  public function store(Request $request)
{
    $data = $request->validate([
        'nameTH'       => 'required|string|max:255',
        'nameEN'       => 'nullable|string|max:255',
        'positionTH'   => 'required|string|max:255',
        'positionEN'   => 'nullable|string|max:255',
        'short_descTH' => 'nullable|string',
        'short_descEN' => 'nullable|string',
        'image'        => 'nullable|image',
    ]);

    if ($request->hasFile('image')) {
        $file     = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();
        // สร้างโฟลเดอร์ public/images/board ถ้ายังไม่มี
        $destPath = public_path('images/');
        if (! File::exists($destPath)) {
            File::makeDirectory($destPath, 0755, true);
        }
        // ย้ายไฟล์ไปที่ public/images/board
        $file->move($destPath, $filename);
        // บันทึก path ในฐานข้อมูล (relative to public)
        $data['image'] = 'images/' . $filename;
    }

    Board::create($data);

    return redirect()
        ->route('admin.board.index')
        ->with('success', 'เพิ่มกรรมการเรียบร้อย');
}

    public function edit($id)
    {
        $member = Board::findOrFail($id);
        return view('admin.edit_board', compact('member'));
    }

public function update(Request $request, $id)
{
    $member = Board::findOrFail($id);

    $data = $request->validate([
        'nameTH'       => 'required|string|max:255',
        'nameEN'       => 'nullable|string|max:255',
        'positionTH'   => 'required|string|max:255',
        'positionEN'   => 'nullable|string|max:255',
        'short_descTH' => 'nullable|string',
        'short_descEN' => 'nullable|string',
        'image'        => 'nullable|image',
    ]);

    if ($request->hasFile('image')) {
        // ลบไฟล์เก่าใน public ถ้ามี
        if ($member->image && File::exists(public_path($member->image))) {
            File::delete(public_path($member->image));
        }

        // สร้างชื่อไฟล์ใหม่ ให้ไม่ซ้ำกัน
        $file     = $request->file('image');
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());

        // ย้ายไฟล์ไปไว้ใน public/images
        $destinationPath = public_path('images');
        $file->move($destinationPath, $filename);

        // เก็บ path ที่จะใช้เข้าถึงไฟล์ภายนอก
        $data['image'] = 'images/' . $filename;
    }

    $member->update($data);

    return redirect()
        ->route('admin.board.index')
        ->with('success', 'อัปเดตข้อมูลกรรมการเรียบร้อย');
}

    public function destroy($id)
    {
        $member = Board::findOrFail($id);
        if ($member->image) {
            Storage::disk('public')->delete($member->image);
        }
        $member->delete();

        return redirect()->route('admin.board.index')->with('success', 'ลบกรรมการเรียบร้อย');
    }
    //detail//
    public function createdetail(Request $request)
    {

        $id = $request->query('id');

        $board = Board::findOrFail($id);

        return view('admin.boarddetail_form', compact('board'));
    }

    public function storedetail(Request $request)
    {
        $data = $request->validate([
            'titleTH' => 'required|string|max:255',
            'titleEN' => 'nullable|string|max:255',
            'contentTH' => 'required|string|max:255',
            'contentEN' => 'nullable|string|max:255',
            'board_id' => 'nullable|string',
        ]);


        Boarddetail::create($data);


        return redirect()->route('admin.board.index')->with('success', 'เพิ่มกรรมการเรียบร้อย');
    }

    public function editdetail($id)
    {
        //บรรทัดนี่ทำให้ตัวอื่นทำงานไมไ่ด้ //
        $member = Boarddetail::where('id', $id)->first();

        return view('admin.edit_boarddetail', compact('member'));
    }

    public function updatedetail(Request $request, $id)
    {

        $member = Boarddetail::find($id);
        $member->titleTH = $request->titleTH;
        $member->titleEN = $request->titleEN;
        $member->contentTH = $request->contentTH;
        $member->contentEN = $request->contentEN;
        $member->save();

        return redirect()
            ->route('admin.boarddetail.table', ['id' => $id])
            ->with('success', 'อัปเดตข้อมูลกรรมการเรียบร้อย');
    }


    public function destroydetail($id)
    {
        $detail = BoardDetail::findOrFail($id);
        $detail->delete();
        return back()->with('success', 'ลบหัวข้อเรียบร้อย');
    }
    public function table($id)
    {
        // สร้าง Collection ชื่อ $members
        $board = Board::where('id', $id)->first();
        $members = Boarddetail::where('board_id', $id)
            ->get();

        // ส่ง $members ไปยัง Blade ตามที่ใช้จริง
        return view('admin.boarddetail', compact('members', 'board'));
    }
}
