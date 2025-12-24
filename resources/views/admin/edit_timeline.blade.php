{{-- resources/views/admin/edit_timeline.blade.php --}}
@extends('admin.layer')

@section('content')
    <div class="main-dashboard-bg">
        <div class="home-banner-container">
            {{-- Header --}}
            <div class="header">
                <a href="{{ route('admin.abouttimeline.show') }}" class="btn-back">&larr; กลับไปยังรายการ Timeline</a>
                <span class="title">แก้ไข Timeline ID {{ $timeline->id }}</span>
            </div>

            {{-- Alert Success --}}
            @if(session('success'))
                <div id="alert-success" class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ฟอร์มสำหรับแก้ไข (Update) --}}
            <form method="POST"
                  action="{{ route('admin.abouttimeline.update', $timeline->id) }}"
                  enctype="multipart/form-data"
                  autocomplete="off"
                  class="form-banner">
                @csrf
                @method('PUT')

                {{-- ========== รูปภาพเดิม และอัปโหลดใหม่ ========== --}}
                <div class="input-group">
                    <label for="image">รูปภาพปัจจุบัน</label>
                    <div class="current-image-preview">
                        <img src="{{ asset($timeline->image) }}"
                             alt="Current Timeline Image"
                             class="img-preview-existing">
                    </div>
                    <label for="image_new">เปลี่ยนรูปภาพ (ถ้ามี)</label>
                    <input type="file"
                           id="image_new"
                           name="image"
                           accept="image/*"
                           class="input-file">
                    @error('image')
                        <div class="text-error">{{ $message }}</div>
                    @enderror
                    <img id="preview-image-new" class="preview-image-new" style="display:none;">
                    <small class="text-note">ถ้าไม่เลือกภาพใหม่ ระบบจะเก็บรูปเดิมไว้ ({{ $timeline->image }})</small>
                </div>

                {{-- ========== วันที่ (ภาษาไทย) ========== --}}
                <div class="input-group">
                    <label for="date_TH">วันที่ (ภาษาไทย)</label>
                    <input type="text"
                           id="date_TH"
                           name="date_TH"
                           value="{{ old('date_TH', $timeline->date_TH) }}"
                           placeholder="เช่น 1 มกราคม 2560"
                           class="tab-input @error('date_TH') is-invalid @enderror">
                    @error('date_TH')
                        <div class="text-error">{{ $message }}</div>
                    @enderror
                    <small class="text-note">ถ้าไม่กรอก ระบบจะเก็บค่าวันที่เดิม ({{ $timeline->date_TH }})</small>
                </div>

                {{-- ========== วันที่ (ภาษาอังกฤษ) ========== --}}
                <div class="input-group">
                    <label for="date_EN">วันที่ (ภาษาอังกฤษ)</label>
                    <input type="text"
                           id="date_EN"
                           name="date_EN"
                           value="{{ old('date_EN', $timeline->date_EN) }}"
                           placeholder="เช่น January 1, 2017"
                           class="tab-input @error('date_EN') is-invalid @enderror">
                    @error('date_EN')
                        <div class="text-error">{{ $message }}</div>
                    @enderror
                    <small class="text-note">ถ้าไม่กรอก ระบบจะเก็บค่าวันที่เดิม ({{ $timeline->date_EN }})</small>
                </div>

                {{-- ========== ข้อความ (ภาษาไทย) ========== --}}
                <div class="input-group">
                    <label for="text_TH">ข้อความ (ภาษาไทย)</label>
                    <textarea id="text_TH"
                              name="text_TH"
                              rows="4"
                              class="tab-textarea @error('text_TH') is-invalid @enderror"
                              placeholder="พิมพ์ข้อความ...">{{ old('text_TH', $timeline->text_TH) }}</textarea>
                    @error('text_TH')
                        <div class="text-error">{{ $message }}</div>
                    @enderror
                    <small class="text-note">ถ้าไม่กรอก ระบบจะเก็บข้อความเดิม</small>
                </div>

                {{-- ========== ข้อความ (ภาษาอังกฤษ) ========== --}}
                <div class="input-group">
                    <label for="text_EN">ข้อความ (ภาษาอังกฤษ)</label>
                    <textarea id="text_EN"
                              name="text_EN"
                              rows="4"
                              class="tab-textarea @error('text_EN') is-invalid @enderror"
                              placeholder="Type text...">{{ old('text_EN', $timeline->text_EN) }}</textarea>
                    @error('text_EN')
                        <div class="text-error">{{ $message }}</div>
                    @enderror
                    <small class="text-note">ถ้าไม่กรอก ระบบจะเก็บข้อความเดิม</small>
                </div>

                {{-- ========== ปุ่มบันทึก/ยกเลิก ========== --}}
                <div class="btn-row">
                    <button type="submit" class="btn-save">บันทึกการแก้ไข</button>
                    <a href="{{ route('admin.abouttimeline.show') }}" class="btn-cancel">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Styles โดยสรุปรักษาโครงสร้างคล้าย ๆ ของหน้าเพิ่ม เพื่อให้ UI สอดคล้องกัน --}}
    <style>
        body,
        .main-dashboard-bg {
            background: #f3f4f6 !important;
        }
        .home-banner-container {
            max-width: 800px;
            margin: 20px auto 0 auto;
            padding: 32px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(50, 80, 100, 0.07);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }
        .btn-back {
            color: #1B2374;
            text-decoration: none;
            font-weight: 500;
            padding: 6px 12px;
            border: 1px solid #1B2374;
            border-radius: 6px;
            transition: background 0.18s, color 0.18s;
        }
        .btn-back:hover {
            background: #1B2374;
            color: #ffffff;
        }
        .title {
            font-size: 1.4rem;
            font-weight: bold;
            color: #1B2374;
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
        .form-banner {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }
        .input-group {
            margin-bottom: 12px;
        }
        .input-group label {
            font-weight: 500;
            color: #1B2374;
            margin-bottom: 6px;
            display: block;
        }
        .current-image-preview img,
        .img-preview-existing {
            max-height: 80px;
            border-radius: 7px;
            box-shadow: 0 2px 6px rgba(27, 35, 116, 0.25);
            display: block;
            margin-bottom: 8px;
        }
        .input-file {
            padding: 7px 6px;
            border-radius: 5px;
            background: #f6f8fa;
            border: 1px solid #d1d5db;
            width: 100%;
        }
        .preview-image-new {
            display: none;
            max-height: 80px;
            border-radius: 7px;
            box-shadow: 0 2px 6px rgba(27, 35, 116, 0.25);
            margin-top: 8px;
            align-self: flex-start;
        }
        .text-error {
            color: #e53e3e;
            font-size: 0.97em;
            padding: 2px 4px;
            margin-top: 4px;
            text-align: left;
        }
        .text-note {
            display: block;
            margin-top: 4px;
            font-size: 0.87em;
            color: #666666;
        }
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
        .btn-row {
            display: flex;
            gap: 10px;
            margin-top: 12px;
        }
        .btn-save,
        .btn-cancel {
            flex: 1 1 0;
            min-width: 0;
            width: 48%;
            height: 40px;
            border-radius: 7px;
            font-size: 1.06em;
            font-weight: 600;
            box-sizing: border-box;
            margin-bottom: 0;
            text-align: center;
            line-height: 40px;
            text-decoration: none;
        }
        .btn-save {
            background: linear-gradient(90deg, #1B2374 0%, #15205B 100%);
            color: #fff;
            border: none;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .btn-save:hover {
            opacity: 0.85;
        }
        .btn-cancel {
            background: #f3f4f6;
            color: #1B2374;
            border: 1.3px solid #d1d5db;
            cursor: pointer;
            transition: background 0.13s, color 0.13s;
            font-weight: 500;
            text-decoration: none;
        }
        .btn-cancel:hover {
            background: #e5e8ec;
            color: #15205B;
        }
        @media (max-width: 900px) {
            .home-banner-container {
                padding: 12px;
            }
            .header .title {
                font-size: 1.1rem;
            }
            .form-banner {
                gap: 8px;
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
