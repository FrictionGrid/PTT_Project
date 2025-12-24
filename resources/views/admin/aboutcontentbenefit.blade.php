@extends('admin.layer')

@section('title', 'Admin | อัปเดทเนื้อหา')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">

    <style>
        /* =========================
           ปรับโทนสีให้เข้ากับต้นฉบับ: 
           - พื้นหลังหลัก #f3f4f6
           - สีหลัก #1B2374 (น้ำเงินเข้ม)
           - กล่องพื้นหลัง #ffffff และเงาอ่อน
           ========================= */
        body,
        .main-dashboard-bg {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f3f4f6; /* เปลี่ยนจาก #f5f7fa เป็น #f3f4f6 */
            margin: 0;
            margin-top: -20px
        }

        /* =========================
           Navbar: ใช้สีหลัก #1B2374 
           ========================= */
        .navbar {
            background: #1B2374;
            height: 65px;
            display: flex;
            align-items: center;
            padding: 0 30px;
            color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 0 0 16px 16px;
            position: fixed;
            width: 100%;
            top: 0; left: 0;
            z-index: 20;
        }
        .navbar h1 {
            font-size: 24px;
            letter-spacing: 2px;
            margin: 0;
            font-weight: 600;
        }
        .navbar .right {
            margin-left: auto;
        }

        /* =========================
           ช่องเนื้อหา (Content) 
           ========================= */
        .contentone {
            min-height: calc(100vh - 65px);
            max-width: 1500px;
            margin: 0 auto;
            padding: 24px; /* เติมระยะขอบรอบ ๆ */
        }

        /* =========================
           กล่องฟอร์ม (Card-like wrapper) 
           ========================= */
        .admin-form-wrapper {
            background: #ffffff;
            margin: 0 auto;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(50, 80, 100, 0.07);
            padding: 36px 34px 30px 34px;
            position: relative;
        }

        /* =========================
           หัวข้อฟอร์ม (Title) 
           ========================= */
        .admin-form-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 22px;
            letter-spacing: 1px;
            color: #1B2374;
        }

        /* =========================
           ปุ่มบันทึก (Save Button) 
           - ไล่โทนสีจาก #1B2374 ไป #15205B
           ========================= */
        .btn-save {
            background: linear-gradient(90deg, #1B2374 0%, #15205B 100%);
            color: #fff;
            padding: 12px 34px;
            border-radius: 8px;
            border: none;
            font-size: 17px;
            font-weight: 600;
            transition: all 0.2s ease-in-out;
            margin-top: 24px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            cursor: pointer;
        }
        .btn-save:hover {
            opacity: 0.9;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }

        /* =========================
           กลุ่มฟอร์ม (Form Group) 
           ========================= */
        .form-group {
            margin-bottom: 36px;
        }
        .form-group label {
            margin-bottom: 12px;
            display: block;
            font-size: 17px;
            font-weight: 600;
            color: #1B2374;
        }

        /* =========================
           ปรับสไตล์ Summernote ให้คงโทนเดียวกับอินพุตอื่น ๆ 
           ========================= */
        .note-editor {
            border: 1px solid #d1d5db;
            border-radius: 12px;
            box-shadow: 0 1px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 0 !important;
        }
        .note-toolbar {
            border-radius: 12px 12px 0 0;
            border-bottom: 1px solid #d1d5db;
        }
        .note-editable {
            min-height: 130px;
            font-size: 16px;
            padding: 16px;
            background: #f7fafd;
        }

        /* =========================
           แจ้งเตือน Success / Error 
           ========================= */
        .alert-success {
            background: #eef9f4;
            color: #1B2374;
            padding: 10px 20px;
            border-radius: 6px;
            margin-bottom: 16px;
            border: 1px solid #d2ede6;
            font-weight: 500;
        }
        .alert-danger {
            background: #fdecea;
            color: #9b1c1c;
            padding: 10px 20px;
            border-radius: 6px;
            margin-bottom: 16px;
            border: 1px solid #f5c2c7;
            font-weight: 500;
        }

        /* =========================
           Media Queries (Responsive) 
           ========================= */
        @media (max-width: 900px) {
            .contentone {
    
                padding-top: 0;
                margin-left: 0;
                margin-right: 0;
            }
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                border-radius: 0;
                top: 0;
                overflow-y: visible;
            }
            .navbar {
                position: relative;
                border-radius: 0;
            }
            .admin-form-wrapper {
                margin: 20px 0 0 0;
                padding: 24px;
            }
            /* ให้ปุ่มเป็น full-width เมื่อจอเล็ก */
            .btn-save {
                display: block;
                width: 100%;
                text-align: center;
                padding: 14px 0;
            }
        }
    </style>
@endpush

@section('content')
    <div class="main-dashboard-bg">
        <div class="home-banner-container">
            <div class="contentone">
                <div class="admin-form-wrapper">
                    <div class="admin-form-title">Benefit Content </div>

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.contentbenefit.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="summernote-th" style="font-weight:600; color:#000000;">
                                เนื้อหา (ภาษาไทย)
                            </label>
                            <textarea
                                id="summernote-th"
                                name="contentTH"
                            >{!! old('contentTH', $contentTH ?? '') !!}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="summernote-en" style="font-weight:600; color:#000000;">
                                Content (English)
                            </label>
                            <textarea
                                id="summernote-en"
                                name="contentEN"
                            >{!! old('contentEN', $contentEN ?? '') !!}</textarea>
                        </div>

                        <!-- ห่อปุ่มด้วย div เพื่อจัด Right Alignment -->
                        <div style="text-align: right;">
                            <button type="submit" class="btn-save">บันทึก</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#summernote-th').summernote({
                height: 270,
                minHeight: 500,
                maxHeight: 500,
                focus: true,
                placeholder: 'พิมพ์เนื้อหาภาษาไทยที่นี่...'
            });
            $('#summernote-en').summernote({
                height: 270,
                minHeight: 500,
                maxHeight: 500,
                focus: false,
                placeholder: 'Type English content here...'
            });
        });
    </script>
@endpush
