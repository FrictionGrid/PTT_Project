@extends('admin.layer')

@section('content')
<div class="main-dashboard-bg">
    <div class="home-banner">
        {{-- Header --}}
        <div class="header">
            <span class="title">Home Welcome</span>
            <a href="{{ route('admin.homewelcome.edit', $homeWelcome->id) }}" class="edit-btn">
                แก้ไขข้อมูล
            </a>
        </div>

        {{-- Alert Success --}}
        @if(session('success'))
            <div id="alert-success" class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- ตารางแสดงข้อมูล Home Welcome --}}
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width:30%;">Banner</th>
                        <th style="width:17%;">Topic (TH)</th>
                        <th style="width:17%;">Topic (EN)</th>
                        <th style="width:18%;">Text (TH)</th>
                        <th style="width:18%;">Text (EN)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            @if($homeWelcome->image)
                                <img src="{{ asset($homeWelcome->image) }}" class="banner-img" alt="Banner">
                            @else
                                <span class="no-data">ยังไม่มีภาพ</span>
                            @endif
                        </td>
                        <td class="text-cell">{{ $homeWelcome->topic_TH ?? '-' }}</td>
                        <td class="text-cell">{{ $homeWelcome->topic_EN ?? '-' }}</td>
                        <td class="text-cell">{{ $homeWelcome->text_TH ?? '-' }}</td>
                        <td class="text-cell">{{ $homeWelcome->text_EN ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Styles --}}
<style>
    body, .main-dashboard-bg {
        background: #f3f4f6 !important;
    }
    .home-banner {
        position: relative;
        max-width: 1500px;
        margin: 10px auto 0 auto;
        padding: 32px;
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(50, 80, 100, 0.07);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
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
    .edit-btn {
       background: linear-gradient(90deg, #1B2374 0%, #15205B 100%);
       color: #fff;
       border: none;
       padding: 14px 30px;
       border-radius: 7px;
       font-size: 1.1rem;
       font-weight: 600;
       cursor: pointer;
       box-shadow: 0 2px 8px rgba(27, 35, 116, 0.3);
       transition: opacity 0.2s, transform 0.1s;
    }
    .edit-btn:hover {
       opacity: 0.85;
       transform: translateY(-1px);
    }
    .alert-success {
        background: #eef9f4;
        color: #1B2374;
        padding: 12px 24px;
        border-radius: 6px;
        margin-bottom: 20px;
        border: 1px solid #d2ede6;
        font-size: 1.05rem;
        font-weight: 500;
    }

    /* Table Wrapper for horizontal scroll on small screens */
    .table-wrapper {
        overflow-x: auto;
        margin-top: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: #f8fafc;
        border-radius: 12px;
        overflow: hidden;
        min-width: 600px; /* ทำให้เมื่อจอเล็กจนถึงจุดหนึ่ง จะ scroll */
    }
    th, td {
        padding: 20px 16px;
        border-bottom: 1px solid #e5e7eb;
        text-align: center;
        font-size: 1.1rem;
        line-height: 1.5;
        color: #111827;
    }
    th {
        background: #eef2ff;
        color: #1B2374;
        font-weight: 600;
    }
    tr:nth-child(even) {
        background: #ffffff;
    }
    tr:hover {
        background: #f1f5f9;
    }
    .banner-img {
        max-height: 120px;
        width: auto;
        border-radius: 7px;
        box-shadow: 0 2px 6px rgba(27, 35, 116, 0.25);
    }
    .no-data {
        color: #9ca3af;
        font-size: 1rem;
    }
    .text-cell {
        word-break: break-word;
        white-space: normal;
    }

    @media (max-width: 900px) {
        .home-banner-container {
            padding: 16px;
        }
        .edit-btn {
            padding: 10px 16px;
            font-size: 1rem;
        }
        th, td {
            padding: 12px 8px;
            font-size: 1rem;
        }
        .banner-img {
            max-height: 80px;
        }
    }
</style>
@endsection
