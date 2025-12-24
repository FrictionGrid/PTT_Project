{{-- resources/views/admin/board_form.blade.php --}}
@extends('admin.layer')

@section('content')
<div class="main-dashboard-bg">
  <div class="home-banner-container">
    {{-- Header --}}
    <div class="header">
      <a href="{{ route('admin.board.index') }}" class="btn-back">
        &larr; กลับไปยังรายการ
      </a>
      <span class="title">
        {{ isset($member) ? 'แก้ไข' : 'เพิ่ม' }} กรรมiiiii
      </span>
    </div>

    {{-- Success Message --}}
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

      {{-- ชื่อ --}}
      <div class="input-group">
        <label>ชื่อ <span class="text-danger">*</span></label>
        <input type="text" name="nameTH"
               value="{{ old('nameTH', $member->nameTH ?? '') }}"
               class="tab-input @error('nameTH') is-invalid @enderror"
               required>
        @error('nameTH')<div class="text-error">{{ $message }}</div>@enderror
      </div>
       <div class="input-group">
        <label>ชื่อ <span class="text-danger">*</span></label>
        <input type="text" name="nameEN"
               value="{{ old('nameEN', $member->nameEN ?? '') }}"
               class="tab-input @error('nameEN') is-invalid @enderror"
               required>
        @error('nameEN')<div class="text-error">{{ $message }}</div>@enderror
      </div>

      {{-- ตำแหน่ง --}}
      <div class="input-group">
        <label>ตำแหน่ง <span class="text-danger">*</span></label>
        <input type="text" name="positionTH"
               value="{{ old('positionTH', $member->positionTH ?? '') }}"
               class="tab-input @error('positionTH') is-invalid @enderror"
               required>
        @error('positionTH')<div class="text-error">{{ $message }}</div>@enderror
      </div>
      <div class="input-group">
        <label>ตำแหน่ง <span class="text-danger">*</span></label>
        <input type="text" name="positionEN"
               value="{{ old('positionEN', $member->positionEN ?? '') }}"
               class="tab-input @error('positionEN') is-invalid @enderror"
               required>
        @error('positionEN')<div class="text-error">{{ $message }}</div>@enderror
      </div>

      {{-- รูปภาพ --}}
      <div class="input-group">
        <label>รูปภาพ</label>
        @if(isset($member) && $member->image)
          <img src="{{ asset('/'.$member->image) }}"
               class="preview-image"
               style="display: block;">
        @endif
        <input type="file" name="image"
               accept="image/*"
               class="input-file @error('image') is-invalid @enderror">
        @error('image')<div class="text-error">{{ $message }}</div>@enderror
        <img id="preview-image-new" class="preview-image" style="display:none;">
      </div>

      {{-- คำอธิบาย --}}
      <div class="input-group">
        <label>คำอธิบาย</label>
        <textarea name="short_descTH" rows="4"
                  class="tab-textarea @error('short_descTH') is-invalid @enderror"
                  placeholder="พิมพ์คำอธิบาย...">{{ old('short_descTH', $member->short_descTH ?? '') }}</textarea>
        @error('short_descTH')<div class="text-error">{{ $message }}</div>@enderror
      </div>
       <div class="input-group">
        <label>คำอธิบาย</label>
        <textarea name="short_descEN" rows="4"
                  class="tab-textarea @error('short_descEN') is-invalid @enderror"
                  placeholder="พิมพ์คำอธิบาย...">{{ old('short_descEN', $member->short_descEN ?? '') }}</textarea>
        @error('short_descEN')<div class="text-error">{{ $message }}</div>@enderror
      </div>


      {{-- ปุ่ม --}}
      <div class="btn-row">
        <button type="submit" class="btn-save">
          {{ isset($member) ? 'อัปเดต' : 'บันทึก' }}
        </button>
        <a href="{{ route('admin.board.index') }}" class="btn-cancel">
          ยกเลิก
        </a>
      </div>
    </form>
  </div>
</div>

{{-- CSS --}}
<style>
  /* พื้นหลังหลัก */
  html, body,
  .main-dashboard-bg {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f3f4f6 !important;
    color: #1B2374;
  }

  /* Container หลัก */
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

  /* Header */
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

  /* Alert Success */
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

  /* ฟอร์ม */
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
  .text-danger {
    color: #e53e3e;
  }

  /* Input / Textarea */
  .tab-input,
  .tab-textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 1rem;
    background: #f9fafb;
    color: #1f2937;
    transition: border-color 0.2s, box-shadow 0.2s;
    outline: none;
  }
  .tab-input:focus,
  .tab-textarea:focus {
    border-color: #1B2374;
    box-shadow: 0 0 0 3px rgba(27, 35, 116, 0.15);
  }

  /* File Input */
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

  /* Preview Image */
  .preview-image {
    display: block;
    max-height: 120px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(27, 35, 116, 0.15);
    object-fit: cover;
  }

  /* Error Message */
  .text-error {
    color: #e53e3e;
    font-size: 0.95rem;
    margin-top: 4px;
  }

  /* ปุ่ม */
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
    text-align: center;
    line-height: 42px;
    transition: all 0.2s;
    cursor: pointer;
  }
  .btn-save {
    background: linear-gradient(90deg, #1B2374 0%, #15205B 100%);
    color: #ffffff;
    border: none;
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
    box-shadow: 0 2px 6px rgba(27, 35, 116, 0.1);
  }
  .btn-cancel:hover {
    background: #f3f4f6;
    color: #15205B;
    transform: translateY(-1px);
    border-color: #15205B;
    box-shadow: 0 4px 8px rgba(27, 35, 116, 0.15);
  }

  /* Responsive */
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

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const input = document.querySelector('input[name="image"]');
    const preview = document.getElementById('preview-image-new');

    if (!input || !preview) return;

    input.addEventListener('change', (e) => {
      const file = e.target.files[0];
      if (!file || !file.type.startsWith('image/')) {
        preview.style.display = 'none';
        preview.src = '';
        return;
      }
      const reader = new FileReader();
      reader.onload = (evt) => {
        preview.src = evt.target.result;
        preview.style.display = 'block';
      };
      reader.readAsDataURL(file);
    });
  });
</script>
@endpush
