@extends('admin.layer')

@section('content')

<div class="main-dashboard-bg.top">
  <div class="home-banner-container">
    {{-- Header --}}
    <div class="header">
      <span class="title">Board of Directors</span>
      <a href="{{ route('admin.board.create') }}" class="add-btn">
        + เพิ่มกรรมการใหม่
      </a>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
      <div class="alert-success">{{ session('success') }}</div>
    @endif

    {{-- ตารางรายชื่อคณะกรรมการ --}}
    <table>
      <thead>
        <tr>
        
          <th style="width:5%;">ID </th>
          <th style="width:20%;">รูปภาพ</th>
          <th style="width:10%;">ชื่อ</th>
          <th style="width:10%;">ชื่อ</th>
          <th style="width:5%;">ตำแหน่ง</th>
          <th style="width:5%;">ตำแหน่ง</th>
          <th style="width:10%;">คำอธิบาย</th>
          <th style="width:10%;">คำอธิบาย</th>
          <th style="width:25%;">จัดการ</th>
        </tr>
      </thead>
      <tbody>
       @forelse($members as $member)
          <tr>
         
                  <td>{{ $loop->iteration }}</td>
            <td>
              @if($member->image)
                <img src="{{ asset('/'.$member->image) }}" class="img-banner" alt="ภาพกรรมการ">
              @else
                <span class="no-data">ไม่มีรูป</span>
              @endif
            </td>
            <td>{{ $member->nameTH}}</td>
            <td>{{ $member->nameEN}}</td>
            <td>{{ $member->positionTH}}</td>
             <td>{{ $member->positionEN}}</td>
            <td class="text-limit">{{ Str::limit($member->short_descTH, 60) }}</td>
            <td class="text-limit">{{ Str::limit($member->short_descEN, 60) }}</td>
            <td class="action-cell">
               <a href="{{ route('admin.boarddetail.table', $member->id) }}" class="edit-btns">จัดการข้อมูล</a>
              <a href="{{ route('admin.board.edit', $member->id) }}" class="edit-btn">แก้ไข</a>
                
             @if (! $loop->first)
  <form method="POST"
        action="{{ route('admin.board.destroy', $member->id) }}"
        onsubmit="return confirm('ยืนยันการลบกรรมการ?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn-delete">ลบ</button>
  </form>
@endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="no-data">ยังไม่มีข้อมูลกรรมการ</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- ใช้ CSS ร่วมกับหน้าจัดการ Timeline --}}
<style>
  body,
  .main-dashboard-bg {
    background: #f3f4f6 !important;
   
  }
  body,
   .main-dashboard-bg.top {
    background: #f3f4f6 !important;
    margin-top: -25px
  
  }

  .home-banner-container {
    position: relative;
    max-width: 1500px;
    margin: 15px auto 0 auto;
    padding: 32px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 2px 12px 0 rgba(50, 80, 100, 0.07);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  .header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
  }

  .title {
    font-size: 1.4rem;
    font-weight: bold;
    color: #1B2374;
  }

  .add-btn {
    background: linear-gradient(90deg, #1B2374 0%, #15205B 100%);
    color: #fff;
    border: none;
    padding: 11px 26px;
    border-radius: 7px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(27, 35, 116, 0.3);
    transition: background 0.18s, box-shadow 0.18s, transform 0.18s;
    text-decoration: none;
    display: inline-block;
  }

  .add-btn:hover,
  .add-btn:focus {
    background: linear-gradient(90deg, #15205B 0%, #0F183E 100%);
    box-shadow: 0 4px 12px rgba(21, 35, 60, 0.11);
    transform: translateY(-2px) scale(1.02);
  }

  .alert-success {
    background: #eef9f4;
    color: #1B2374;
    padding: 10px 20px;
    border-radius: 6px;
    margin-bottom: 16px;
    border: 1px solid #d2ede6;
    font-weight: 500;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    background: #f8fafc;
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 24px;
  }

  th,
  td {
    padding: 16px 12px;
    border-bottom: 1px solid #e5e7eb;
    text-align: center;
    vertical-align: middle;
    color: #1f2937;
    font-size: 1rem;
  }

  th {
    background: #eef2ff;
    color: #1B2374;
    font-weight: 600;
  }

  .img-banner {
    max-height: 60px;
    border-radius: 7px;
    box-shadow: 0 2px 6px rgba(27, 35, 116, 0.25);
    margin: 0 auto;
    height: 30px;
  }

  .text-limit {
    max-width: 200px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .no-data {
    color: #9ca3af;
    padding: 16px;
    font-size: 1rem;
  }

  .edit-btn {
    background: #3498db;
    color: #fff;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 1rem;
    cursor: pointer;
    transition: background 0.18s;
    text-decoration: none;
    display: inline-block;
  }

  .edit-btn:hover {
    background: #217dbb;
  }

  .edit-btns {
    background: #1B2374;
    color: #fff;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 1rem;
    cursor: pointer;
    transition: background 0.18s;
    text-decoration: none;
    display: inline-block;
  }

  .edit-btn:hovers {
    background: #1B2374;
  }
  .btn-delete {
    background: #e53e3e;
    color: #fff;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 1rem;
    cursor: pointer;
    transition: background 0.15s;
  }

  .btn-delete:hover {
    background: #ba2323;
  }

  .action-cell {
    display: flex;
    gap: 8px;
    justify-content: center;
    flex-wrap: wrap;
  }

  @media (max-width: 900px) {
    .home-banner-container {
      padding: 12px;
    }

    th,
    td {
      padding: 8px 6px;
      font-size: 0.92rem;
    }

    .header .title {
      font-size: 1.1rem;
    }
  }
</style>
@endsection
