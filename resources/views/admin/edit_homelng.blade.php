@extends('admin.layer')

@push('styles')
    <style>
        /* ตั้งค่าพื้นฐานของหน้า */
        html,
        body {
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

        .home-banner-container {
            max-width: 1500px;
            width: 100%;
            margin: 0 auto;
            padding: 20px 48px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(50, 80, 100, 0.08);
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
            margin-bottom: 4px;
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

        .current-image-preview img,
        .icon-preview {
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

        .preview-image-new {
            display: none;
            max-height: 120px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(27, 35, 116, 0.15);
            margin-top: 12px;
            align-self: flex-start;
        }

        .text-error {
            color: #e53e3e;
            font-size: 0.95rem;
            padding: 4px 6px;
            margin-top: 4px;
            text-align: left;
        }

        .text-note {
            font-size: 0.95rem;
            color: #666666;
            margin-top: 6px;
        }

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
@endpush

@section('content')
    <div class="main-dashboard-bg">
        <div class="home-banner-container">
            <div class="header">
                <a href="{{ route('admin.homelng') }}" class="btn-back">← กลับ</a>
            </div>

            @if (session('success'))
                <div id="alert-success" class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.homelng.update', $item->id) }}" enctype="multipart/form-data"
                autocomplete="off" class="form-banner">
                @csrf
                @method('PUT')

                {{-- Icon ปัจจุบัน และอัปโหลดใหม่ --}}
                <div class="input-group">
                    <label for="icon">Icon ปัจจุบัน</label>
                    @if ($item->icon)
                        <div class="current-image-preview">
                            <img src="{{ asset($item->icon) }}" alt="Current Icon" class="icon-preview"
                                style="max-width: 100px; max-height: 100px;">
                        </div>
                    @else
                        <span class="no-data">ยังไม่มีไอคอน</span>
                    @endif

                    <label for="icon_new" style="margin-top: 12px;">เปลี่ยน Icon (ถ้ามี)</label>
                    <input type="file" id="icon_new" name="icon"
                        accept=".svg,image/png,image/jpeg,image/x-icon,image/webp" class="input-file">
                    @error('icon')
                        <div class="text-error">{{ $message }}</div>
                    @enderror

                    <img id="preview-icon-new" class="preview-image-new"
                        style="display: none; max-width: 100px; max-height: 100px; margin-top: 8px;" alt="Preview Icon">
                    <small class="text-note">
                        ถ้าไม่เลือก ระบบจะเก็บไอคอนเดิมไว้ ({{ $item->icon }})
                    </small>
                </div>
                {{-- หัวข้อภาษาไทย --}}
                <div class="input-group">
                    <label for="TopicTH">TopicTH</label>
                    <input type="text" id="TopicTH" name="TopicTH" value="{{ old('TopicTH', $item->TopicTH) }}"
                        class="tab-input @error('TopicTH') is-invalid @enderror" placeholder="Topic ภาษาไทย">
                    @error('TopicTH')
                        <div class="text-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- หัวข้อภาษาอังกฤษ --}}
                <div class="input-group">
                    <label for="TopicEN">TopicEN</label>
                    <input type="text" id="TopicEN" name="TopicEN" value="{{ old('TopicEN', $item->TopicEN) }}"
                        class="tab-input @error('TopicEN') is-invalid @enderror" placeholder="Topic English">
                    @error('TopicEN')
                        <div class="text-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- เนื้อหาภาษาไทย --}}
                <div class="input-group">
                    <label for="contentTH">contentTH</label>
                    <textarea id="contentTH" name="contentTH" rows="4" class="tab-textarea @error('contentTH') is-invalid @enderror"
                        placeholder="พิมพ์เนื้อหาภาษาไทย...">{{ old('contentTH', $item->contentTH) }}</textarea>
                    @error('contentTH')
                        <div class="text-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- เนื้อหาภาษาอังกฤษ --}}
                <div class="input-group">
                    <label for="contentEN">contentEN</label>
                    <textarea id="contentEN" name="contentEN" rows="4" class="tab-textarea @error('contentEN') is-invalid @enderror"
                        placeholder="Type content English...">{{ old('contentEN', $item->contentEN) }}</textarea>
                    @error('contentEN')
                        <div class="text-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- ปุ่มบันทึก / ยกเลิก --}}
                <div class="btn-row">
                    <button type="submit" class="btn-save">บันทึกการแก้ไข</button>
                    <a href="{{ route('admin.homelng') }}" class="btn-cancel">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const iconInput = document.getElementById('icon_new');
            const iconPreview = document.getElementById('preview-icon-new');

            iconInput?.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        iconPreview.src = e.target.result;
                        iconPreview.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                } else {
                    iconPreview.style.display = 'none';
                    iconPreview.src = '';
                }
            });
        });
    </script>
@endsection
