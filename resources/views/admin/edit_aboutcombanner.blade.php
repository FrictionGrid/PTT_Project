@extends('admin.layer')

@section('content')
<div class="main-dashboard-bg">
    <div class="home-banner-container">
        {{-- Header --}}
        <div class="header">
            <a href="{{ route('admin.aboutbanner') }}" class="btn-back">&larr; กลับไปยังรายการ Home Banner</a>
        </div>

        {{-- Alert Success --}}
        @if(session('success'))
            <div id="alert-success" class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- ฟอร์มสำหรับแก้ไข Banner --}}
        <form
            method="POST"
            action="{{ route('admin.aboutbanner.update', $banner->id) }}"
            enctype="multipart/form-data"
            autocomplete="off"
            class="form-banner"
        >
            @csrf
            @method('PUT')

            {{-- ========== รูปภาพเดิม และอัปโหลดใหม่ ========== --}}
            <div class="input-group">
                <label for="image">รูปภาพปัจจุบัน</label>
                @if($banner->image)
                    <div class="current-image-preview">
                        <img src="{{ asset($banner->image) }}" alt="Current Banner Image" class="img-preview-existing">
                    </div>
                @else
                    <span class="no-data">ยังไม่มีภาพ</span>
                @endif

                <label for="image_new" style="margin-top:12px;">เปลี่ยนรูปภาพ (ถ้ามี)</label>
                <input
                    type="file"
                    id="image_new"
                    name="image"
                    accept="image/*"
                    class="input-file"
                >
                @error('image')
                    <div class="text-error">{{ $message }}</div>
                @enderror

                <img id="preview-image-new" class="preview-image-new" style="display:none;">
                <small class="text-note">
                    ถ้าไม่เลือกภาพใหม่ ระบบจะเก็บรูปเดิมไว้ 
                </small>
            </div>

            {{-- ========== ปุ่มบันทึก/ยกเลิก ========== --}}
            <div class="btn-row">
                <button type="submit" class="btn-save">บันทึกการแก้ไข</button>
                <a href="{{ route('admin.aboutbanner') }}" class="btn-cancel">ยกเลิก</a>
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
        /* ลบ min-height: 100vh; ออก เพื่อให้ความสูงยืดตามเนื้อหาจริง */
        display: flex;
        justify-content: center; /* จัดให้อยู่กึ่งกลางแนวนอน */
        align-items: flex-start; /* จัดให้อยู่ด้านบนสุดแนวตั้ง */

    }

    /* Container หลักของหน้า */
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
        gap: 24px; /* ถ้าจำเป็นให้ลดเหลือ 16px ก็ได้ แต่ 24px ไม่ได้เยอะมาก */
    }

    /* แต่ละกลุ่มข้อมูล (Input Group) */
 .input-group input:not([type="file"]),
.input-group textarea,
.input-group select {
  padding: 10px 12px;
  border-radius: 6px;
  background: #f6f8fa;
  border: 1px solid #d1d5db;
  font-size: 0.95rem;
  transition: border-color 0.2s, box-shadow 0.2s;
}

/* สไตล์เวลาฟิลด์โฟกัส */
.input-group input:not([type="file"]):focus,
.input-group textarea:focus,
.input-group select:focus {
  outline: none;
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
