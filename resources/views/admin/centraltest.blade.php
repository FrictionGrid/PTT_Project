@extends('admin.layer')

@section('content')
<!-- หัวข้อและปุ่มเพิ่ม -->
<div class="flex justify-between items-center mb-4">
  <h1 class="text-xl font-semibold">จัดการประเภทราคากลาง</h1>
  {{-- <a href="{{ route('admin.central-types.create') }}" class="btn btn-primary">เพิ่มประเภท</a> --}}
</div>

<!-- แสดงข้อความสำเร็จ -->
@if(session('success'))
  <div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif

<!-- ตารางแสดงรายการประเภท -->
<table class="table-auto w-full">
  <thead>
    <tr>
      <th class="px-4 py-2">ID</th>
      <th class="px-4 py-2">ชื่อประเภท</th>
        <th class="px-4 py-2">ชื่อประเภท</th>
      <th class="px-4 py-2">วันที่สร้าง</th>
      <th class="px-4 py-2">Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach($types as $type)
    <tr>
      <td class="border px-4 py-2">{{ $type->id }}</td>
      <td class="border px-4 py-2">{{ $type->nameTH }}</td>
      <td class="border px-4 py-2">{{ $type->nameEN }}</td>
       <td class="border px-4 py-2">{{ $type->dateTH}}</td>
      <td class="border px-4 py-2 space-x-2">
        <!-- ปุ่มแก้ไข -->
        {{-- <a href="{{ route('admin.central-types.edit', $type) }}" class="btn btn-sm btn-warning">แก้ไข</a> --}}
        <!-- ฟอร์มลบ -->
        <form action="{{ route('admin.announcements.destroy', $type) }}" method="POST" class="inline">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('แน่ใจหรือไม่ที่จะลบ?')">
            ลบ
          </button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection


