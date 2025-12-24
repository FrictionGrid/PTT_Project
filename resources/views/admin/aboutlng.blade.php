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
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-radius: 0 0 16px 16px;
            position: fixed;
            width: 100%;
            top: 0; left: 0; z-index:20;
        }
        .navbar h1 { font-size:24px; letter-spacing:2px; margin:0; font-weight:600; }


        /* ======= กล่องบน: Header + Vision + Headline ======= */
        .home-banner-container {
            max-width:1500px; margin:20px auto; padding:32px;
            background:#fff; border-radius:16px;
            box-shadow:0 2px 12px rgba(50,80,100,0.07);
        }
        .home-banner-container .nav-tabs {
            list-style:none; padding:0; display:flex;
            border-bottom:2px solid #e5e7eb; margin:20px 0;
        }
        .home-banner-container .nav-tabs li {
            padding:10px 20px; cursor:pointer;
            background:#f9fafb; color:#374151;
            margin-right:4px; border-top-left-radius:6px;
            border-top-right-radius:6px; font-weight:500;
            transition: background .2s;
        }
        .home-banner-container .nav-tabs li.active {
            background:#1B2374; color:#fff;
        }
        .home-banner-container .nav-tabs li:hover {
            background:#eef2ff;
        }
        .home-banner-container .tab-content .tab-pane { display:none; }
        .home-banner-container .tab-content .tab-pane.active { display:block; }
        .home-banner-container .tab-input,
        .home-banner-container .tab-textarea {
            width:100%; padding:10px;
            border:1px solid #d1d5db; border-radius:8px;
            margin-top:6px; font-size:14px;
            background:#f9fafb; outline:none;
        }
        .home-banner-container .text-error {
            color:#e53e3e; font-size:.97em; margin-top:4px;
        }
        .home-banner-container .text-confirm-container {
            text-align:right; margin-top:20px;
        }
        .home-banner-container .confirm-text-btn {
            background:linear-gradient(90deg,#1B2374 0%,#15205B 100%);
            color:#fff; padding:10px 20px; border:none;
            border-radius:8px; font-size:16px;
            cursor:pointer; transition:opacity .2s;
        }
        .home-banner-container .confirm-text-btn:hover {
            opacity:.85;
        }

        /* ======= กล่องล่าง: อัปเดทเนื้อหา (Summernote) ======= */
        .contentone {
            max-width:1500px; margin:0 auto 20px; padding:24px;
        }
        .admin-form-wrapper {
            background:#fff; border-radius:16px;
            box-shadow:0 2px 12px rgba(50,80,100,0.07);
            padding:36px;
        }
        .admin-form-title {
            font-size:22px; font-weight:700;
            color:#1B2374; margin-bottom:22px;
        }
        .alert-success {
            background:#eef9f4; color:#1B2374;
            padding:10px 20px; border-radius:6px;
            border:1px solid #d2ede6; margin-bottom:16px;
        }
        .alert-danger {
            background:#fdecea; color:#9b1c1c;
            padding:10px 20px; border-radius:6px;
            border:1px solid #f5c2c7; margin-bottom:16px;
        }
        .form-group { margin-bottom:36px; }
        .form-group label {
            display:block; font-size:17px;
            font-weight:600; color:#1B2374;
            margin-bottom:12px;
        }
        .btn-save {
            background:linear-gradient(90deg,#1B2374 0%,#15205B 100%);
            color:#fff; padding:12px 34px; border:none;
            border-radius:8px; font-size:17px;
            font-weight:600; box-shadow:0 2px 6px rgba(0,0,0,0.1);
            cursor:pointer; transition:all .2s ease;
        }
        .btn-save:hover {
            opacity:.9; transform:translateY(-2px);
            box-shadow:0 4px 12px rgba(0,0,0,0.15);
        }
        .note-editor {
            border:1px solid #d1d5db; border-radius:12px;
            box-shadow:0 1px 8px rgba(0,0,0,0.1);
        }
        .note-toolbar {
            border-radius:12px 12px 0 0;
            border-bottom:1px solid #d1d5db;
        }
        .note-editable {
            min-height:130px; font-size:16px;
            padding:16px; background:#f7fafd;
        }

        @media(max-width:900px){
            .btn-save { width:100%; text-align:center; }
        }
    </style>
@endpush
@section('content')
    <div class="navbar">
        <h1>ADMIN</h1>
    </div>

    <div class="main-dashboard-bg">

        {{-- ฟอร์ม 1: อัปเดทเนื้อหา (Summernote 4 ช่อง) --}}
        <div class="contentone">
            <div class="admin-form-wrapper">
                <div class="admin-form-title">อัปเดทเนื้อหา</div>

                @if(session('success'))
                    <div class="alert-success">{{ session('success') }}</div>
                @endif

                @if($errors->hasAny(['contentTH','contentEN','contenttwoTH','contenttwoEN']))
                    <div class="alert-danger">
                        <ul>
                            @foreach($errors->only(['contentTH','contentEN','contenttwoTH','contenttwoEN']) as $msg)
                                <li>{{ $msg }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.aboutinform.update', $content->id) }}">
                    @csrf @method('PUT')

                    {{-- Content ภาษาไทย --}}
                    <div class="form-group">
                        <label for="summernote-th">เนื้อหา (ภาษาไทย)</label>
                        <textarea id="summernote-th" name="contentTH" required>
                            {!! old('contentTH', $content->contentTH) !!}
                        </textarea>
                    </div>

                    {{-- Content ภาษาอังกฤษ --}}
                    <div class="form-group">
                        <label for="summernote-en">Content (English)</label>
                        <textarea id="summernote-en" name="contentEN" required>
                            {!! old('contentEN', $content->contentEN) !!}
                        </textarea>
                    </div>

                    {{-- Contenttwo ภาษาไทย --}}
                    <div class="form-group">
                        <label for="summernote-two-th">เนื้อหาเพิ่มเติม (ภาษาไทย)</label>
                        <textarea id="summernote-two-th" name="contenttwoTH">
                            {!! old('contenttwoTH', $content->contenttwoTH) !!}
                        </textarea>
                    </div>

                    {{-- Contenttwo ภาษาอังกฤษ --}}
                    <div class="form-group">
                        <label for="summernote-two-en">Additional Content (English)</label>
                        <textarea id="summernote-two-en" name="contenttwoEN">
                            {!! old('contenttwoEN', $content->contenttwoEN) !!}
                        </textarea>
                    </div>

                    <div style="text-align:right;">
                        <button type="submit" class="btn-save">บันทึก</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ฟอร์ม 2: อัปเดทข้อความ Header/Vision/Headline --}}
        <div class="home-banner-container">
            <form method="POST" action="{{ route('admin.aboutinform.text', $content->id) }}">
                @csrf @method('PUT')

                {{-- Header --}}
                <ul class="nav-tabs">
                    <li class="active" data-tab="TopicTH">Header (ไทย)</li>
                    <li data-tab="TopicEN">Header (EN)</li>
                </ul>
                <div class="tab-content">
                    <div id="TopicTH" class="tab-pane active">
                        <label>Header (ภาษาไทย)</label>
                        <input type="text" class="tab-input" name="TopicTH"
                               value="{{ old('TopicTH', $content->TopicTH) }}" required>
                        @error('TopicTH')<div class="text-error">{{ $message }}</div>@enderror
                    </div>
                    <div id="TopicEN" class="tab-pane">
                        <label>Header (English)</label>
                        <input type="text" class="tab-input" name="TopicEN"
                               value="{{ old('TopicEN', $content->TopicEN) }}" required>
                        @error('TopicEN')<div class="text-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- Vision --}}
                <ul class="nav-tabs">
                    <li class="active" data-tab="TextTH">Vision (ไทย)</li>
                    <li data-tab="TextEN">Vision (EN)</li>
                </ul>
                <div class="tab-content">
                    <div id="TextTH" class="tab-pane active">
                        <label>Vision (ภาษาไทย)</label>
                        <input type="text" class="tab-textarea" name="TextTH"
                               value="{{ old('TextTH', $content->TextTH) }}" required>
                        @error('TextTH')<div class="text-error">{{ $message }}</div>@enderror
                    </div>
                    <div id="TextEN" class="tab-pane">
                        <label>Vision (English)</label>
                        <input type="text" class="tab-textarea" name="TextEN"
                               value="{{ old('TextEN', $content->TextEN) }}" required>
                        @error('TextEN')<div class="text-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- Headline --}}
                <ul class="nav-tabs">
                    <li class="active" data-tab="TexttwoTH">Headline (ไทย)</li>
                    <li data-tab="TexttwoEN">Headline (EN)</li>
                </ul>
                <div class="tab-content">
                    <div id="TexttwoTH" class="tab-pane active">
                        <label>Headline (ภาษาไทย)</label>
                        <input type="text" class="tab-input" name="TexttwoTH"
                               value="{{ old('TexttwoTH', $content->TexttwoTH) }}" required>
                        @error('TexttwoTH')<div class="text-error">{{ $message }}</div>@enderror
                    </div>
                    <div id="TexttwoEN" class="tab-pane">
                        <label>Headline (English)</label>
                        <input type="text" class="tab-input" name="TexttwoEN"
                               value="{{ old('TexttwoEN', $content->TexttwoEN) }}" required>
                        @error('TexttwoEN')<div class="text-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                   {{-- Headline --}}
                <ul class="nav-tabs">
                    <li class="active" data-tab="TopictwoTH">Headline (ไทย)</li>
                    <li data-tab="TopictwoEN">Headline (EN)</li>
                </ul>
                <div class="tab-content">
                    <div id="TopictwoTH" class="tab-pane active">
                        <label>Headline (ภาษาไทย)</label>
                        <input type="text" class="tab-input" name="TopictwoTH"
                               value="{{ old('TopictwoTH', $content->TopictwoTH) }}" required>
                        @error('TopictwoTH')<div class="text-error">{{ $message }}</div>@enderror
                    </div>
                    <div id="TopictwoEN" class="tab-pane">
                        <label>Headline (English)</label>
                        <input type="text" class="tab-input" name="TopictwoEN"
                               value="{{ old('TopictwoEN', $content->TopictwoEN) }}" required>
                        @error('TopictwoEN')<div class="text-error">{{ $message }}</div>@enderror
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
    <!-- jQuery, Bootstrap, Summernote JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>

    <script>
    $(function() {
        // Initialize Summernote for all 4 editors
        $('#summernote-th, #summernote-two-th').summernote({
            height: 270,
            minHeight: 500,
            maxHeight: 500,
            focus: true,
            placeholder: 'พิมพ์เนื้อหาภาษาไทยที่นี่...'
        });
        $('#summernote-en, #summernote-two-en').summernote({
            height: 270,
            minHeight: 500,
            maxHeight: 500,
            focus: false,
            placeholder: 'Type English content here...'
        });

        // Tab switching logic
        $('.nav-tabs').each(function() {
            var $nav = $(this),
                $tabs = $nav.find('li'),
                $panes = $nav.next('.tab-content').find('.tab-pane');

            $tabs.click(function() {
                $tabs.removeClass('active');
                $(this).addClass('active');
                $panes.removeClass('active');
                $('#' + $(this).data('tab')).addClass('active');
            });
        });
    });
    </script>
@endpush