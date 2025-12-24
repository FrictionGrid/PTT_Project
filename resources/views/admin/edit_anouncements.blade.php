@extends('admin.layer')

@section('content')
<div class="main-dashboard-bg">
    <div class="home-banner-container">
        {{-- หัวข้อหน้า --}}
        <div class="header">
            <a href="{{ route('admin.announcements.index') }}" class="btn-back">&larr; กลับไปยังรายการประกาศ</a>
        </div>

        {{-- Alert Success --}}
        @if(session('success'))
            <div id="alert-success" class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- ฟอร์มแก้ไขประกาศ --}}
        <form
            method="POST"
            action="{{ route('admin.announcements.update', $announcement->id) }}"
            enctype="multipart/form-data"
            autocomplete="off"
            class="form-banner"
        >
            @csrf
            @method('PUT')

            {{-- ประเภทประกาศ --}}
            <div class="input-group">
                <label for="category_id">ประเภทประกาศ</label>
                <select name="category_id" id="category_id">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ $announcement->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<div class="text-error">{{ $message }}</div>@enderror
            </div>

            {{-- เลขที่ประกาศ --}}
            <div class="input-group">
                <label for="announce_number">เลขที่ประกาศ</label>
                <input
                    type="text"
                    name="announce_number"
                    id="announce_number"
                    value="{{ old('announce_number', $announcement->announce_number) }}"
                >
                @error('announce_number')<div class="text-error">{{ $message }}</div>@enderror
            </div>

            {{-- ชื่อไทย --}}
            <div class="input-group">
                <label for="name_th">ชื่อไทย</label>
                <input
                    type="text"
                    name="name_th"
                    id="name_th"
                    value="{{ old('name_th', $announcement->name_th) }}"
                >
                @error('name_th')<div class="text-error">{{ $message }}</div>@enderror
            </div>

            {{-- ชื่ออังกฤษ --}}
            <div class="input-group">
                <label for="name_en">ชื่ออังกฤษ</label>
                <input
                    type="text"
                    name="name_en"
                    id="name_en"
                    value="{{ old('name_en', $announcement->name_en) }}"
                >
                @error('name_en')<div class="text-error">{{ $message }}</div>@enderror
            </div>

            {{-- วันที่ไทย/อังกฤษ --}}
            <div class="input-group" style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div>
                    <label for="date_th">วันที่ไทย</label>
                    <input
                        type="text"
                        name="date_th"
                        id="date_th"
                        value="{{ old('date_th', $announcement->date_th) }}"
                    >
                    @error('date_th')<div class="text-error">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="date_en">วันที่อังกฤษ</label>
                    <input
                        type="text"
                        name="date_en"
                        id="date_en"
                        value="{{ old('date_en', $announcement->date_en) }}"
                    >
                    @error('date_en')<div class="text-error">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- ไฟล์ PDF --}}
            <div class="input-group">
                <label>ไฟล์ PDF ปัจจุบัน</label>
                @if($announcement->pdf_file)
                    <a
                        href="{{ asset('public/'.$announcement->pdf_file) }}"
                        target="_blank"
                        class="img-preview-existing"
                    >
                        {{ basename($announcement->pdf_file) }}
                    </a>
                @else
                    <span class="no-data">ไม่มีไฟล์</span>
                @endif

                <label for="pdf_file_new" style="margin-top:12px;">เปลี่ยนไฟล์ PDF (ถ้ามี)</label>
                <input
                    type="file"
                    name="pdf_file"
                    id="pdf_file_new"
                    accept="application/pdf"
                    class="input-file"
                >
                @error('pdf_file')<div class="text-error">{{ $message }}</div>@enderror

                <small class="text-note">
                    ถ้าไม่เลือกไฟล์ใหม่ ระบบจะเก็บไฟล์เดิมไว้
                </small>
            </div>

            {{-- ปุ่มบันทึก / ยกเลิก --}}
            <div class="btn-row">
                <button type="submit" class="btn-save">อัปเดต</button>
                <a href="{{ route('admin.announcements.index') }}" class="btn-cancel">ยกเลิก</a>
            </div>
        </form>
    </div>
</div>


<style>
    /* ตั้งค่าพื้นฐานของหน้า */
    html, body {
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f3f4f6;
        color: #1B2374;
        line-height: 1.6;
        font-size: 16px; /* ขนาดตัวอักษรเหมาะสมแล้ว */
    }
    .main-dashboard-bg {
        background: #f3f4f6 !important;
        display: flex;
        justify-content: center; /* จัดให้อยู่กึ่งกลางแนวนอน */
        align-items: flex-start; /* จัดให้อยู่ด้านบนสุดแนวตั้ง */

    }

    .home-banner-container {
        max-width: 1500px;
        width: 100%;
        margin: 0 auto;
        /* ลด padding ด้านบน-ล่างลง เพื่อไม่ต้องเลื่อนลงเยอะ */
        padding: 20px 48px; /* แก้จาก 40px 48px มาเป็น 20px 48px */
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(50, 80, 100, 0.08);
    }

    /* ส่วนหัว (Header) */
    .header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px; /* ปรับลดจาก 32px มา 24px */
    }
    .btn-back {
        color: #1B2374;
        text-decoration: none;
        font-weight: 600;
        font-size: 1rem;
        padding: 8px 16px;
        border: 2px solid #1B2374;
        border-radius: 8px;
        transition: background 0.2s, color 0.2s, transform 0.1s;
    }
    .btn-back:hover {
        background: #1B2374;
        color: #ffffff;
        transform: translateY(-2px);
    }

    /* ข้อความแจ้งเตือนสำเร็จ */
    .alert-success {
        background: #eef9f4;
        color: #1B2374;
        padding: 14px 24px;
        border-radius: 8px;
        margin-bottom: 24px;
        border: 1px solid #d2ede6;
        font-weight: 500;
        font-size: 1rem;
        box-shadow: 0 2px 8px rgba(27, 35, 116, 0.1);
    }

    /* ฟอร์มแก้ไข Banner */
    .form-banner {
        display: flex;
        flex-direction: column;
        gap: 24px; 
    }

 

  .input-group {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  .input-group label {
    font-weight: 600;
    font-size: 1.1rem;
    color: #1B2374;
  }
  .text-danger { color: #e53e3e; }

  .tab-input,
  .tab-textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 1rem;
    background: #f9fafb;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
  }
  .tab-input:focus,
  .tab-textarea:focus {
    border-color: #1B2374;
    box-shadow: 0 0 0 3px rgba(27, 35, 116, 0.15);
  }

  .input-file {
    padding: 10px 12px;
    border-radius: 6px;
    background: #f6f8fa;
    border: 1px solid #d1d5db;
    font-size: 0.95rem;
    transition: border-color 0.2s, box-shadow 0.2s;
  }
  .input-file:focus {
    border-color: #1B2374;
    box-shadow: 0 0 0 3px rgba(27, 35, 116, 0.15);
    
  }


    /* ภาพปัจจุบัน */
    .current-image-preview img,
    .img-preview-existing {
        max-height: 120px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(27, 35, 116, 0.15);
        display: block;
    }
    .no-data {
        font-size: 0.95rem;
        color: #888888;
        font-style: italic;
    }

    /* ช่องอัปโหลดไฟล์ */
    .input-file {
        padding: 10px 12px;
        border-radius: 6px;
        background: #f6f8fa;
        border: 1px solid #d1d5db;
        font-size: 0.95rem;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .input-file:focus {
        outline: none;
        border-color: #1B2374;
        box-shadow: 0 0 0 3px rgba(27, 35, 116, 0.15);
    }

    /* ภาพตัวอย่างเมื่อเลือกใหม่ */
    .preview-image-new {
        display: none;
        max-height: 120px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(27, 35, 116, 0.15);
        margin-top: 12px;
        align-self: flex-start;
    }

    /* ข้อความแสดงข้อผิดพลาด */
    .text-error {
        color: #e53e3e;
        font-size: 0.95rem;
        padding: 4px 6px;
        margin-top: 4px;
        text-align: left;
    }

    /* ข้อความบอกโน้ตเพิ่มเติม */
    .text-note {
        font-size: 0.95rem;
        color: #666666;
        margin-top: 6px;
    }

    /* แถวปุ่มบันทึก / ยกเลิก */
    .btn-row {
        display: flex;
        gap: 16px;
        margin-top: 16px;
    }
    .btn-save,
    .btn-cancel {
        flex: 1;
        min-width: 0;
        height: 42px;
        font-size: 0.95rem;
        font-weight: 600;
        border-radius: 8px;
        box-sizing: border-box;
        text-align: center;
        line-height: 42px;
        text-decoration: none;
        transition: all 0.2s;
    }
    .btn-save {
        background: linear-gradient(90deg, #1B2374 0%, #15205B 100%);
        color: #ffffff;
        border: none;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(27, 35, 116, 0.2);
    }
    .btn-save:hover {
        opacity: 0.9;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(27, 35, 116, 0.25);
    }
    .btn-cancel {
        background: #ffffff;
        color: #1B2374;
        border: 2px solid #d1d5db;
        cursor: pointer;
        font-weight: 500;
        box-shadow: 0 2px 6px rgba(27, 35, 116, 0.1);
    }
    .btn-cancel:hover {
        background: #f3f4f6;
        color: #15205B;
        transform: translateY(-1px);
        border-color: #15205B;
        box-shadow: 0 4px 8px rgba(27, 35, 116, 0.15);
    }

    /* ปรับให้ Responsive เมื่อหน้าจอเล็กลง */
    @media (max-width: 1200px) {
        .home-banner-container {
            padding: 20px 24px; /* ลด padding บางส่วน */
        }
        .btn-row {
            flex-direction: column;
        }
    }
    @media (max-width: 900px) {
        .home-banner-container {
            padding: 16px 16px; /* ลด padding ให้เล็กลงอีก */
        }
        .header .btn-back {
            font-size: 0.95rem;
            padding: 6px 12px;
        }
        .form-banner {
            gap: 16px;
        }
        .btn-row {
            gap: 12px;
        }
        .btn-save,
        .btn-cancel {
            height: 38px;
            font-size: 0.9rem;
            line-height: 38px;
        }
    }
    @media (max-width: 600px) {
        .home-banner-container {
            padding: 12px 12px; /* ลด padding เหลือ 12px */
        }
        .header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
        .btn-row {
            gap: 8px;
        }
        .btn-save,
        .btn-cancel {
            height: 34px;
            font-size: 0.85rem;
            line-height: 34px;
        }
    }
</style>


@endsection