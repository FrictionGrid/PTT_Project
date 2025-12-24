@extends('admin.layer')

@section('title', isset($member) ? 'แก้ไขกรรมการ' : 'เพิ่มกรรมการ')

@push('styles')
<style>
  html, body,
  .main-dashboard-bg {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f3f4f6 !important;
    color: #1B2374;
  }

  .home-banner-container {
    max-width: 1500px;
    width: 100%;
    margin: 20px auto;
    padding: 20px 48px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 4px 16px rgba(50, 80, 100, 0.08);
    display: flex;
    flex-direction: column;
    gap: 24px;
  }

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
  }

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

  .preview-image {
    display: block;
    max-height: 120px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(27, 35, 116, 0.15);
    object-fit: cover;
  }

  .text-error {
    color: #e53e3e;
    font-size: 0.95rem;
    margin-top: 4px;
  }

  .btn-row {
    display: flex;
    gap: 16px;
    margin-top: 16px;
  }
  .btn-save,
  .btn-cancel {
    flex: 1;
    height: 42px;
    font-size: 0.95rem;
    font-weight: 600;
    border-radius: 8px;
    text-align: center;
    line-height: 42px;
    cursor: pointer;
    transition: all 0.2s;
  }
  .btn-save {
    background: linear-gradient(90deg, #1B2374 0%, #15205B 100%);
    color: #fff;
    border: none;
    box-shadow: 0 4px 12px rgba(27, 35, 116, 0.2);
  }
  .btn-save:hover {
    opacity: 0.9;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(27, 35, 116, 0.25);
  }
  .btn-cancel {
    background: #fff;
    color: #1B2374;
    border: 2px solid #d1d5db;
    box-shadow: 0 2px 6px rgba(27, 35, 116, 0.1);
  }
  .btn-cancel:hover {
    background: #f3f4f6;
    color: #15205B;
    transform: translateY(-1px);
    border-color: #15205B;
    box-shadow: 0 4px 8px rgba(27, 35, 116, 0.15);
  }

  @media (max-width: 1200px) {
    .home-banner-container { padding: 20px 24px; }
    .form-banner { gap: 16px; }
    .btn-row { flex-direction: column; }
  }
  @media (max-width: 900px) {
    .home-banner-container { padding: 16px; }
    .btn-save, .btn-cancel { height: 38px; font-size: 0.9rem; line-height: 38px; }
    .tab-input, .tab-textarea { font-size: 0.95rem; }
  }
  @media (max-width: 600px) {
    .home-banner-container { padding: 12px; }
    .header { flex-direction: column; align-items: flex-start; gap: 8px; }
    .btn-save, .btn-cancel { height: 34px; font-size: 0.85rem; line-height: 34px; }
  }

  /* ปรับขนาด textarea ตามที่กำหนดไว้ */
  .tab-textarea {
    min-height: 120px;
    resize: vertical;
  }
</style>
    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="main-dashboard-bg">
  <div class="home-banner-container">
    {{-- Header --}}
    <div class="header">
      <a href="{{ route('admin.board.index') }}" class="btn-back">&larr; กลับไปยังรายการ</a>
      <span class="title">{{ isset($member) ? 'แก้ไข' : 'เพิ่ม' }} เพิ่มรายละเอียดใหม่</span>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
      <div class="alert-success">{{ session('success') }}</div>
    @endif

    {{-- Form --}}
    <form method="POST"
          action="{{ isset($member) ? route('admin.boarddetail.update', $member->id) : route('admin.boarddetail.store') }}"
          enctype="multipart/form-data"
          class="form-banner"
          autocomplete="off">
      @csrf
      @if(isset($member))
        @method('PUT')
      @endif

      {{-- หัวข้อไทย --}}
      <div class="input-group">
        <label for="titleTH">หัวข้อ (ไทย) <span class="text-danger">*</span></label>
        <input type="text" id="titleTH" name="titleTH"
               value="{{ old('titleTH', $member->titleTH ?? '') }}"
               class="tab-input @error('titleTH') is-invalid @enderror">
        @error('titleTH')<div class="text-error">{{ $message }}</div>@enderror
      </div>

      {{-- หัวข้ออังกฤษ --}}
      <div class="input-group">
        <label for="titleEN">หัวข้อ (EN) <span class="text-danger">*</span></label>
        <input type="text" id="titleEN" name="titleEN"
               value="{{ old('titleEN', $member->titleEN ?? '') }}"
               class="tab-input @error('titleEN') is-invalid @enderror">
        @error('titleEN')<div class="text-error">{{ $message }}</div>@enderror
      </div>

      {{-- เนื้อหาไทย --}}
      <div class="input-group">
        <label for="contentTH">เนื้อหา (ไทย) <span class="text-danger">*</span></label>
        <textarea id="contentTH" name="contentTH"
                  class="tab-textarea @error('contentTH') is-invalid @enderror"
                  placeholder="พิมพ์เนื้อหา...">{{ old('contentTH', $member->contentTH ?? '') }}</textarea>
        @error('contentTH')<div class="text-error">{{ $message }}</div>@enderror
      </div>

      {{-- เนื้อหาอังกฤษ --}}
      <div class="input-group">
        <label for="contentEN">เนื้อหา (EN) <span class="text-danger">*</span></label>
        <textarea id="contentEN" name="contentEN"
                  class="tab-textarea @error('contentEN') is-invalid @enderror"
                  placeholder="Enter content...">{{ old('contentEN', $member->contentEN ?? '') }}</textarea>
        @error('contentEN')<div class="text-error">{{ $message }}</div>@enderror
      </div>

     {{-- ซ่อนค่า board_id ไว้ในฟิลด์จริงที่ส่งไป—ผู้ใช้แก้ไม่ได้ --}}
<input type="hidden" name="board_id" value="{{ $board->id }}">


      {{-- Buttons --}}
      <div class="btn-row">
        <button type="submit" class="btn-save">{{ isset($member) ? 'อัปเดต' : 'บันทึก' }}</button>
        <a href="{{ route('admin.board.index') }}" class="btn-cancel">ยกเลิก</a>
      </div>
    </form>
  </div>
</div>

<style>
  /* Existing styles omitted for brevity */
  .note-editor { border: 1px solid #d1d5db; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
  .note-toolbar { border-radius: 8px 8px 0 0; }
  .note-editable { background: #f9fafb; min-height: 200px; }
</style>
@endsection

@push('scripts')
  <!-- jQuery & Bootstrap JS (if not already loaded) -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <!-- Summernote JS -->
  <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>
  <script>
    $(document).ready(function() {
      $('#contentTH').summernote({
        height: 300,
        placeholder: 'พิมพ์เนื้อหาไทยที่นี่...',
        toolbar: [
          ['style', ['bold','italic','underline','clear']],
          ['font', ['fontname','fontsize','color']],
          ['para', ['ul','ol','paragraph']],
          ['insert', ['link','picture']],
          ['view', ['fullscreen','codeview']]
        ]
      });
      $('#contentEN').summernote({
        height: 300,
        placeholder: 'Type English content here...',
        toolbar: [
          ['style', ['bold','italic','underline','clear']],
          ['font', ['fontname','fontsize','color']],
          ['para', ['ul','ol','paragraph']],
          ['insert', ['link','picture']],
          ['view', ['fullscreen','codeview']]
        ]
      });
    });
  </script>
@endpush
