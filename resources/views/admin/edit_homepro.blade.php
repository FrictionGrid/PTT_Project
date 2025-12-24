@extends('admin.layer')

@section('content')
<div class="main-dashboard-bg">
    <div class="home-banner-container">
        {{-- Header --}}
        <div class="header">
            <a href="{{ route('admin.homepro.show') }}" class="btn-back">&larr; กลับไปยังรายการ</a>
            <span class="title">แก้ไข Home Procurement ID {{ $homePro->id }}</span>
        </div>

        {{-- Alert Success --}}
        @if(session('success'))
            <div id="alert-success" class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- ฟอร์มแก้ไข (Update) --}}
        <form
            method="POST"
            action="{{ route('admin.homepro.update', $homePro->id) }}"
            enctype="multipart/form-data"
            autocomplete="off"
            class="form-banner"
        >
            @csrf
            @method('PUT')

            {{-- ========== รูปภาพปัจจุบัน และอัปโหลดใหม่ ========== --}}
            <div class="input-group">
                <label for="image">รูปภาพปัจจุบัน</label>
                @if($homePro->image)
                    <div class="current-image-preview">
                        <img src="{{ asset($homePro->image) }}" alt="Current Image" class="img-preview-existing">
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
                    ถ้าไม่เลือกภาพใหม่ ระบบจะเก็บรูปเดิมไว้ ({{ $homePro->image ?? 'ไม่มี' }})
                </small>
            </div>

            {{-- ========== หัวข้อภาษาไทย (Headline TH) ========== --}}
            <div class="input-group">
                <label for="headlineTH">Headline (ภาษาไทย)</label>
                <input
                    type="text"
                    id="headlineTH"
                    name="headlineTH"
                    value="{{ old('headlineTH', $homePro->headlineTH) }}"
                    placeholder="เช่น หัวข้อภาษาไทยของหน้า Procurement"
                    class="tab-input @error('headlineTH') is-invalid @enderror"
                >
                @error('headlineTH')
                    <div class="text-error">{{ $message }}</div>
                @enderror
                <small class="text-note">
                    ถ้าไม่กรอก ระบบจะเก็บค่าเดิม ({{ $homePro->headlineTH ?? 'ไม่มี' }})
                </small>
            </div>

            {{-- ========== หัวข้อภาษาอังกฤษ (Headline EN) ========== --}}
            <div class="input-group">
                <label for="headlineEN">Headline (ภาษาอังกฤษ)</label>
                <input
                    type="text"
                    id="headlineEN"
                    name="headlineEN"
                    value="{{ old('headlineEN', $homePro->headlineEN) }}"
                    placeholder="เช่น Procurement"
                    class="tab-input @error('headlineEN') is-invalid @enderror"
                >
                @error('headlineEN')
                    <div class="text-error">{{ $message }}</div>
                @enderror
                <small class="text-note">
                    ถ้าไม่กรอก ระบบจะเก็บค่าเดิม ({{ $homePro->headlineEN ?? 'ไม่มี' }})
                </small>
            </div>

            {{-- ========== เนื้อหา (Content TH) ========== --}}
            <div class="input-group">
                <label for="contentTH">Content (ภาษาไทย)</label>
                <textarea
                    id="contentTH"
                    name="contentTH"
                    rows="4"
                    class="tab-textarea @error('contentTH') is-invalid @enderror"
                    placeholder="พิมพ์เนื้อหาภาษาไทย..."
                >{{ old('contentTH', $homePro->contentTH) }}</textarea>
                @error('contentTH')
                    <div class="text-error">{{ $message }}</div>
                @enderror
                <small class="text-note">ถ้าไม่กรอก ระบบจะเก็บข้อความเดิม ({{ $homePro->contentTH ?? 'ไม่มี' }})</small>
            </div>

            {{-- ========== เนื้อหา (Content EN) ========== --}}
            <div class="input-group">
                <label for="contentEN">Content (ภาษาอังกฤษ)</label>
                <textarea
                    id="contentEN"
                    name="contentEN"
                    rows="4"
                    class="tab-textarea @error('contentEN') is-invalid @enderror"
                    placeholder="Type content in English..."
                >{{ old('contentEN', $homePro->contentEN) }}</textarea>
                @error('contentEN')
                    <div class="text-error">{{ $message }}</div>
                @enderror
                <small class="text-note">ถ้าไม่กรอก ระบบจะเก็บข้อความเดิม ({{ $homePro->contentEN ?? 'ไม่มี' }})</small>
            </div>

            {{-- ========== ปุ่มบันทึก/ยกเลิก ========== --}}
            <div class="btn-row">
                <button type="submit" class="btn-save">บันทึกการแก้ไข</button>
                <a href="{{ route('admin.homepro.show') }}" class="btn-cancel">ยกเลิก</a>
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
        font-size: 16px;
    }
    .main-dashboard-bg {
        background: #f3f4f6 !important;
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }

    /* Container หลักของหน้า */
    .home-banner-container {
        max-width: 1500px;
        width: 100%;
        margin: 0 auto;
        padding: 20px 48px;
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 4px 16px rgba(50, 80, 100, 0.08);
    }

    /* ส่วนหัว (Header) */
    .header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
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
    .title {
        font-size: 1.4rem;
        font-weight: bold;
        color: #1B2374;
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

    /* ฟอร์มแก้ไข Procurement */
    .form-banner {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    /* แต่ละกลุ่มข้อมูล (Input Group) */
    .input-group {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .input-group label {
        font-weight: 600;
        font-size: 1.1rem;
        color: #1f2937;
        margin-bottom: 4px;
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
        color: #1f2937;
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

    /* ปรับสีข้อความใน input/textarea */
    .tab-input,
    .tab-textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        margin-top: 6px;
        font-size: 14px;
        color: #1f2937;
        background: #f9fafb;
        outline: none;
        box-shadow: none;
        transition: border 0.15s, box-shadow 0.13s;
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
            padding: 20px 24px;
        }
        .btn-row {
            flex-direction: column;
        }
    }
    @media (max-width: 900px) {
        .home-banner-container {
            padding: 16px 16px;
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
            padding: 12px 12px;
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

{{-- Script สำหรับ Preview รูปภาพใหม่ก่อนอัปโหลด --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const imgInputNew = document.getElementById('image_new');
        const imgPreviewNew = document.getElementById('preview-image-new');

        if (imgInputNew) {
            imgInputNew.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imgPreviewNew.src = e.target.result;
                        imgPreviewNew.style.display = 'block';
                    }
                    reader.readAsDataURL(file);
                } else {
                    imgPreviewNew.style.display = 'none';
                    imgPreviewNew.src = '';
                }
            });
        }
    });
</script>
@endsection
