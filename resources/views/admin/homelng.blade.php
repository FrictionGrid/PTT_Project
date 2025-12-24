@extends('admin.layer')

@section('title', 'Admin | จัดการไอคอนและหัวข้อ')

@push('styles')
    <!-- รวม CSS ทั้งหมด -->
    <style>
        /* พื้นหลังหลัก */
        body,
        .main-dashboard-bg {
            background: #f3f4f6 !important;
        }

        /* กล่องหลักรอบตารางและฟอร์ม */
        .home-banner-container,
        .section-container.home-banner-container {
            position: relative;
            top: -10px;
            max-width: 1500px;
            margin: 20px auto 0 auto;
            padding: 32px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(50, 80, 100, 0.07);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* หัวส่วน */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        .title {
            font-size: 2rem;
            font-weight: bold;
            color: #1B2374;
        }

        /* Alert */
        .alert-success {
            background: #eef2ff;
            color: #1B2374;
            padding: 10px 20px;
            border-radius: 6px;
            margin-bottom: 16px;
            border: 1px solid #c7d2fe;
            font-weight: 500;
            display: none;
        }

        /* ตารางรายการไอคอน */
        table {
            width: 100%;
            border-collapse: collapse;
            background: #f8fafc;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 32px;
        }
        th, td {
            padding: 16px 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: center;
        }
        th {
            background: #eef2ff;
            color: #1B2374;
            font-weight: 600;
            font-size: 1.4rem;
        }
        .icon-thumb {
            max-height: 60px;
            border-radius: 7px;
            box-shadow: 0 2px 6px rgba(27, 35, 116, 0.25);
            margin: 0 auto;
        }
        .no-data {
            color: #9ca3af;
            padding: 32px 0;
            font-size: 1.1rem;
            text-align: center;
        }

        /* ปุ่มแก้ไข / ลบ */
        .edit-btn {
            background: #1B2374;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 7px;
            font-size: 1.2rem;
            cursor: pointer;
            margin-right: 8px;
            transition: background 0.18s;
            text-decoration: none;
            display: inline-block;
        }
        .edit-btn:hover {
            background: #15205B;
        }
        .btn-delete {
            background: #e53e3e;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 7px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: background 0.15s;
        }
        .btn-delete:hover {
            background: #ba2323;
        }

        /* ======= CSS สำหรับแท็บภาษา (Header + Vision style) ======= */
        .nav-tabs {
            list-style: none;
            padding: 0;
            display: flex;
            border-bottom: 2px solid #e5e7eb;
            margin-bottom: 20px;
            margin-top: 20px;
        }
        .nav-tabs li {
            padding: 10px 20px;
            cursor: pointer;
            background: #f9fafb;
            color: #374151;
            margin-right: 4px;
            border-top-left-radius: 6px;
            border-top-right-radius: 6px;
            font-weight: 500;
            transition: background 0.2s;
            user-select: none;
        }
        .nav-tabs li.active {
            background: #1B2374;
            color: #ffffff;
        }
        .nav-tabs li:hover {
            background: #eef2ff;
        }
        .nav-tabs li:focus,
        .nav-tabs li:active,
        .nav-tabs li:focus-visible {
            outline: none !important;
            box-shadow: none !important;
        }

        .tab-content .tab-pane {
            display: none;
        }
        .tab-content .tab-pane.active {
            display: block;
        }

        .tab-input {
            width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #f9fafb;
            color: #1f2937;
            margin-top: 6px;
            font-size: 14px;
            outline: none;
            transition: border 0.15s, box-shadow 0.13s;
        }

        .text-confirm-container {
            text-align: right;
            margin-top: 20px;
        }
        .confirm-text-btn {
            background: linear-gradient(90deg, #1B2374 0%, #15205B 100%);
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .confirm-text-btn:hover {
            opacity: 0.85;
        }

        @media (max-width: 900px) {
            .section-container.home-banner-container,
            .home-banner-container {
                padding: 12px;
            }
            th, td {
                padding: 8px 6px;
                font-size: 0.92rem;
            }
            .nav-tabs {
                flex-wrap: wrap;
            }
            .confirm-text-btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
@endpush

@section('content')
<div class="main-dashboard-bg">

    {{-- กล่องที่ 1: ตารางรายการไอคอน --}}
    <div class="home-banner-container">
        <div class="header">
            <span class="title">Home About LNG</span>
        </div>

        @if(session('success'))
            <div class="alert-success" id="alert-success">{{ session('success') }}</div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Icon</th>
                    <th>Topic (TH)</th>
                    <th>Topic (EN)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $i => $item)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><img src="{{ asset($item->icon) }}" alt="icon" class="icon-thumb"></td>
                        <td>{{ $item->TopicTH }}</td>
                        <td>{{ $item->TopicEN }}</td>
                        <td>
                            <a href="{{ route('admin.homelng.edit', $item->id) }}" class="edit-btn">แก้ไข</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="no-data">ยังไม่มีข้อมูลไอคอน</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- กล่องที่ 2: ฟอร์มแก้ไขหัวข้อ --}}
    <div class="section-container home-banner-container">
        <div class="header">
            <span class="title">Home About Toppic</span>
        </div>

        <form id="topicForm" method="POST" action="{{ route('admin.homelng.text', $text->id) }}">
            @csrf
            @method('PUT')

            <ul class="nav-tabs" id="topicLangTabs">
                <li class="active" data-tab="topicTH">Header (ไทย)</li>
                <li data-tab="topicEN">Header (EN)</li>
            </ul>

            <div class="tab-content">
                <div id="topicTH" class="tab-pane active">
                    <label for="TopicTH">Header (ไทย)</label>
                    <input type="text" name="TopicTH" id="TopicTH" class="tab-input"
                        value="{{ old('TopicTH', $text->TopicTH) }}">
                    @error('TopicTH') <div class="text-error">{{ $message }}</div> @enderror
                </div>
                <div id="topicEN" class="tab-pane">
                    <label for="TopicEN">Header (EN)</label>
                    <input type="text" name="TopicEN" id="TopicEN" class="tab-input"
                        value="{{ old('TopicEN', $text->TopicEN) }}">
                    @error('TopicEN') <div class="text-error">{{ $message }}</div> @enderror
                </div>
            </div>

               <ul class="nav-tabs" id="topicLangTabs">
                <li class="active" data-tab="TextTH">Header (ไทย)</li>
                <li data-tab="TextEN">Header (EN)</li>
            </ul>

            <div class="tab-content">
                <div id="TextTH" class="tab-pane active">
                    <label for="TextTH">Header (ไทย)</label>
                    <input type="text" name="TextTH" id="TextTH" class="tab-input"
                        value="{{ old('TextTH', $text->TextTH) }}">
                    @error('TextTH') <div class="text-error">{{ $message }}</div> @enderror
                </div>
                <div id="TextEN" class="tab-pane">
                    <label for="TextEN">Header (EN)</label>
                    <input type="text" name="TextEN" id="TextEN" class="tab-input"
                        value="{{ old('TextEN', $text->TextEN) }}">
                    @error('TextEN') <div class="text-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="text-confirm-container">
                <button type="submit" class="confirm-text-btn">อัปเดตข้อความ</button>
            </div>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // แสดง alert-success ชั่วคราว
        const alertBox = document.getElementById('alert-success');
        if (alertBox) {
            alertBox.style.display = 'block';
            setTimeout(() => alertBox.style.display = 'none', 3000);
        }

        // Logic สำหรับแท็บทุกกล่อง
        document.querySelectorAll('.nav-tabs').forEach(nav => {
            const tabs = nav.querySelectorAll('li');
            let next = nav.nextElementSibling;
            while (next && !(next.classList && next.classList.contains('tab-content'))) {
                next = next.nextElementSibling;
            }
            if (!next) return;
            const panes = next.querySelectorAll('.tab-pane');
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    tabs.forEach(t => t.classList.remove('active'));
                    tab.classList.add('active');
                    panes.forEach(p => p.classList.remove('active'));
                    const pane = next.querySelector('#' + tab.dataset.tab);
                    if (pane) pane.classList.add('active');
                });
            });
        });
    });
</script>
@endpush