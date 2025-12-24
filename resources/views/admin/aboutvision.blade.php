@extends('admin.layer')

@section('title', 'Admin | อัปเดทเนื้อหา')

@push('styles')
    <!-- CSS ร่วม (ปรับโทนสี, Summernote ฯลฯ) -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">

    <style>
        /* ======= โทนสีหลัก ======= */
        body,
        .main-dashboard-bg {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f3f4f6;
            margin: 0;
        }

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
            top: 0;
            left: 0;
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

        /* ======= กล่องบน: Header + Vision ======= */
        .home-banner-container {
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
        .home-banner-container .title {
            font-size: 2rem;
            font-weight: bold;
            color: #1B2374;
        }
        .home-banner-container .subtitle {
            font-size: 1.13rem;
            font-weight: 600;
            color: #1B2374;
        }
        .home-banner-container .nav-tabs {
            list-style: none;
            padding: 0;
            display: flex;
            border-bottom: 2px solid #e5e7eb;
            margin-bottom: 20px;
            margin-top: 20px;
        }
        .home-banner-container .nav-tabs li {
            padding: 10px 20px;
            cursor: pointer;
            background: #f9fafb;
            color: #374151;
            margin-right: 4px;
            border-top-left-radius: 6px;
            border-top-right-radius: 6px;
            transition: background 0.2s;
            font-weight: 500;
            user-select: none;
        }
        .home-banner-container .nav-tabs li.active {
            background: #1B2374;
            color: #ffffff;
        }
        .home-banner-container .nav-tabs li:hover {
            background: #eef2ff;
        }
        .home-banner-container .tab-content .tab-pane {
            display: none;
        }
        .home-banner-container .tab-content .tab-pane.active {
            display: block;
        }
        .home-banner-container .tab-input,
        .home-banner-container .tab-textarea {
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
        .home-banner-container .text-error {
            color: #e53e3e;
            font-size: 0.97em;
            padding: 2px 4px;
            margin-left: 2px;
            text-align: left;
        }
        .home-banner-container .text-confirm-container {
            text-align: right;
            margin-top: 20px;
        }
        .home-banner-container .confirm-text-btn {
            background: linear-gradient(90deg, #1B2374 0%, #15205B 100%);
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .home-banner-container .confirm-text-btn:hover {
            opacity: 0.85;
        }

        /* ======= กล่องล่าง: อัปเดทเนื้อหา (Summernote) ======= */
        .contentone {
            min-height: calc(100vh - 65px - 300px);
            max-width: 1500px;
            margin top: -10 px;
        
        }
        .admin-form-wrapper {
            background: #ffffff;
            margin: 0 auto;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(50, 80, 100, 0.07);
            padding: 36px 34px 30px 34px;
            position: relative;
        }
        .admin-form-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 22px;
            letter-spacing: 1px;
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
        .alert-danger {
            background: #fdecea;
            color: #9b1c1c;
            padding: 10px 20px;
            border-radius: 6px;
            margin-bottom: 16px;
            border: 1px solid #f5c2c7;
            font-weight: 500;
        }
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

        /* ======= Media Queries (Responsive) ======= */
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

        {{-- ======= กล่องล่าง: อัปเดทเนื้อหา (Summernote) ======= --}}
        <div class="contentone">
            <div class="admin-form-wrapper">
                <div class="admin-form-title">Company Vision</div>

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

                <form method="POST" action="{{ route('admin.aboutVision.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="summernote-th" style="font-weight:600; color:#000000;">
                            เนื้อหา (ภาษาไทย)
                        </label>
                        <textarea id="summernote-th" name="contentTH">{!! old('contentTH', $contentTH ?? '') !!}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="summernote-en" style="font-weight:600; color:#000000;">
                            Content (English)
                        </label>
                        <textarea id="summernote-en" name="contentEN">{!! old('contentEN', $contentEN ?? '') !!}</textarea>
                    </div>

                    <div style="text-align: right;">
                        <button type="submit" class="btn-save">บันทึก</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ======= กล่องบน: Header + Vision ======= --}}
        <div class="home-banner-container">
            
            <form id="headerVisionForm" method="POST" action="{{ route('admin.aboutVision.text', $ids) }}">
                @csrf
                @method('PUT')

                {{-- Header Tabs --}}
                <ul class="nav-tabs" id="headerTabs">
                    <li class="active" data-tab="TopicTH">Header (ไทย)</li>
                    <li data-tab="TopicEN">Header (EN)</li>
                </ul>
                <div class="tab-content">
                    <div id="TopicTH" class="tab-pane active">
                        <label>Header (ภาษาไทย)</label>
                        <input type="text" class="tab-input" name="TopicTH" id="TopicTH"
                            value="{{ old('TopicTH', $Textone) }}">
                        @error('TopicTH')
                            <div class="text-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div id="TopicEN" class="tab-pane">
                        <label>Header (English)</label>
                        <input type="text" class="tab-input" name="TopicEN" id="TopicEN"
                            value="{{ old('TopicEN', $Texttwo) }}">
                        @error('TopicEN')
                            <div class="text-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
        


    
                {{-- Vision Tabs --}}
                <ul class="nav-tabs" id="visionTabs">
                    <li class="active" data-tab="Topic_TH">Vision (ไทย)</li>
                    <li data-tab="Topic_EN">Vision (EN)</li>
                </ul>
                <div class="tab-content">
                    <div id="Topic_TH" class="tab-pane active">
                        <label>Vision (ภาษาไทย)</label>
                        <input type="text" class="tab-textarea" name="Topic_TH" id="Topic_TH"
                            value="{{ old('Topic_TH', $Textthree) }}">
                        @error('Topic_TH')
                            <div class="text-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div id="Topic_EN" class="tab-pane">
                        <label>Vision (English)</label>
                        <input type="text" class="tab-textarea" name="Topic_EN" id="Topic_EN"
                            value="{{ old('Topic_EN', $Textfour) }}">
                        @error('Topic_EN')
                            <div class="text-error">{{ $message }}</div>
                        @enderror
                    </div>
                      </div>

                  {{-- Header Tabs --}}
                <ul class="nav-tabs" id="headerTabs">
                    <li class="active" data-tab="headlineTH">Header (ไทย)</li>
                    <li data-tab="headlineEN">Header (EN)</li>
                </ul>
                <div class="tab-content">
                    <div id="headlineTH" class="tab-pane active">
                        <label>Header (ภาษาไทย)</label>
                        <input type="text" class="tab-input" name="headlineTH" id="headlineTH"
                            value="{{ old('headlineTH', $Textfive) }}">
                        @error('headlineTH')
                            <div class="text-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div id="headlineEN" class="tab-pane">
                        <label>Header (English)</label>
                        <input type="text" class="tab-input" name="headlineEN" id="headlineEN"
                            value="{{ old('headlineEN', $Textsix) }}">
                        @error('headlineEN')
                            <div class="text-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

        
                


                <div class="text-confirm-container">
                    <button type="submit" class="confirm-text-btn" id="confirmTextBtn">
                        อัปเดตข้อความ
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection

@push('scripts')
    <!-- JS เดิมของไฟล์ที่สอง (jQuery, Bootstrap, Summernote) -->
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

    <!-- JS สำหรับ Tab Switching -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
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
