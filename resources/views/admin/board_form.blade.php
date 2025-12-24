@extends('admin.layer')

@section('content')
<div class="main-dashboard-bg">
  <div class="home-banner-container">
    {{-- Header --}}
    <div class="header">
      <a href="{{ route('admin.board.index') }}" class="btn-back">&larr; กลับไปยังรายการ</a>
      <span class="title">{{ isset($member) ? 'แก้ไข' : 'เพิ่ม' }} กรรมการ</span>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
      <div class="alert-success">{{ session('success') }}</div>
    @endif

    {{-- Form --}}
    <form method="POST"
          action="{{ isset($member) ? route('admin.board.update', $member->id) : route('admin.board.store') }}"
          enctype="multipart/form-data"
          class="form-banner"
          autocomplete="off">
      @csrf
      @if(isset($member))
        @method('PUT')
      @endif

      {{-- ชื่อไทย --}}
      <div class="input-group">
        <label for="nameTH">ชื่อ (ไทย) <span class="text-danger">*</span></label>
        <input type="text" id="nameTH" name="nameTH"
               value="{{ old('nameTH', $member->nameTH ?? '') }}"
               class="tab-input @error('nameTH') is-invalid @enderror">
        @error('nameTH')<div class="text-error">{{ $message }}</div>@enderror
      </div>

      {{-- ชื่ออังกฤษ --}}
      <div class="input-group">
        <label for="nameEN">ชื่อ (EN) <span class="text-danger">*</span></label>
        <input type="text" id="nameEN" name="nameEN"
               value="{{ old('nameEN', $member->nameEN ?? '') }}"
               class="tab-input @error('nameEN') is-invalid @enderror">
        @error('nameEN')<div class="text-error">{{ $message }}</div>@enderror
      </div>

      {{-- ตำแหน่งไทย --}}
      <div class="input-group">
        <label for="positionTH">ตำแหน่ง (ไทย) <span class="text-danger">*</span></label>
        <input type="text" id="positionTH" name="positionTH"
               value="{{ old('positionTH', $member->positionTH ?? '') }}"
               class="tab-input @error('positionTH') is-invalid @enderror">
        @error('positionTH')<div class="text-error">{{ $message }}</div>@enderror
      </div>

      {{-- ตำแหน่งอังกฤษ --}}
      <div class="input-group">
        <label for="positionEN">ตำแหน่ง (EN) <span class="text-danger">*</span></label>
        <input type="text" id="positionEN" name="positionEN"
               value="{{ old('positionEN', $member->positionEN ?? '') }}"
               class="tab-input @error('positionEN') is-invalid @enderror">
        @error('positionEN')<div class="text-error">{{ $message }}</div>@enderror
      </div>

      {{-- รูปภาพ --}}
      <div class="input-group">
        <label for="image">รูปภาพ</label>
        @if(isset($member) && $member->image)
          <img src="{{ asset('storage/'.$member->image) }}" class="preview-image">
        @endif
        <input type="file" id="image" name="image"
               accept="image/*" class="input-file">
        @error('image')<div class="text-error">{{ $message }}</div>@enderror
      </div>

      {{-- คำอธิบายไทย --}}
      <div class="input-group">
        <label for="short_descTH">คำอธิบาย (ไทย)</label>
        <textarea id="short_descTH" name="short_descTH" rows="4"
                  class="tab-textarea @error('short_descTH') is-invalid @enderror"
                  placeholder="พิมพ์คำอธิบาย...">{{ old('short_descTH', $member->short_descTH ?? '') }}</textarea>
        @error('short_descTH')<div class="text-error">{{ $message }}</div>@enderror
      </div>

      {{-- คำอธิบายอังกฤษ --}}
      <div class="input-group">
        <label for="short_descEN">คำอธิบาย (EN)</label>
        <textarea id="short_descEN" name="short_descEN" rows="4"
                  class="tab-textarea @error('short_descEN') is-invalid @enderror"
                  placeholder="พิมพ์คำอธิบาย...">{{ old('short_descEN', $member->short_descEN ?? '') }}</textarea>
        @error('short_descEN')<div class="text-error">{{ $message }}</div>@enderror
      </div>

      {{-- ปุ่ม --}}
      <div class="btn-row">
        <button type="submit" class="btn-save">{{ isset($member) ? 'อัปเดต' : 'บันทึก' }}</button>
        <a href="{{ route('admin.board.index') }}" class="btn-cancel">ยกเลิก</a>
      </div>
    </form>
  </div>
</div>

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
</style>
@endsection
