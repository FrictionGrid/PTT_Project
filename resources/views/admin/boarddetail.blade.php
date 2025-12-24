@extends('admin.layer')

@section('content')

    <div class="home-banner-container">
        {{-- วนลูปแต่ละ Board ที่โหลดมาพร้อม details --}}
        @if ($members->isNotEmpty())
            <div class="header">
                <span class="title">รายละเอียดของกรรมการ{{ $board->nameTH }}</span>
                <a href="{{ route('admin.boarddetail.create', ['id' => $board->id]) }}" class="add-btn">+
                    เพิ่มรายละเอียดใหม่</a>
            </div>

            <table class="w-full border-collapse mb-6">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-4 py-2">#</th>
                        <th class="px-4 py-2" style="width:30%;">หัวข้อ (TH)</th>
                        <th class="px-4 py-2" style="width:40%;">เนื้อหา (TH) </th>
                        <th class="px-4 py-2"style="width:20%;">จัดการ </th>
                    </tr>
                </thead>
                @foreach ($members as $key => $detail)
                    <tbody>
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $key + 1 }}</td>
                            <td class="px-4 py-2">{{ $detail->titleTH }}</td>
                            <td class="px-4 py-2"> {!! Str::words(strip_tags($detail->contentTH), 5, '...') !!}</td>
                            <td class="px-4 py-2 flex space-x-2 justify-center">
                                <a href="{{ route('admin.boarddetail.edit', ['id' => $detail->id]) }}"
                                    class="edit-btn">แก้ไข</a>
                                <form action="{{ route('admin.boarddetail.destroy', ['id' => $detail->id]) }}"
                                    method="POST" onsubmit="return confirm('ลบหัวข้อใช่หรือไม่?');"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">ลบ</button>
                                </form>
                            </td>
                        </tr>
                    </tbody>
                @endforeach
            </table>
        @else
            <p class="no-data">ยังไม่มีรายละเอียด</p>
        @endif
    </div>


    <style>
        body,
        .main-dashboard-bg {
            background: #f3f4f6 !important;
        }

        body,
        .main-dashboard-bg.top {
            background: #f3f4f6 !important;
            margin-top: -25px;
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
