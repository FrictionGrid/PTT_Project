@extends('admin.layer')

@section('content')
    <div class="main-dashboard-bg">
        <div class="home-banner-container">
            {{-- Header --}}
            <div class="header">
                <span class="title">Company Timeline</span>
                <button class="add-btn" onclick="openModal()">+ เพิ่ม Timeline ใหม่</button>
            </div>

            {{-- Alert Success --}}
            @if(session('success'))
                <div id="alert-success" class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ตารางแสดงรายการ Timeline (Read) --}}
            <table>
                <thead>
                    <tr>
                        <th style="width:5%;">#</th>
                        <th style="width:25%;">รูปภาพ</th>
                        <th style="width:10%;">วันที่ (TH)</th>
                        <th style="width:10%;">วันที่ (EN)</th>
                        <th style="width:10%;">ข้อความ (TH)</th>
                        <th style="width:10%;">ข้อความ (EN)</th>
                        <th style="width:30%;">จัดการข้อมูล</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($timelines as $item)
                        <tr>
                            <td height="92.8" >{{ $loop->iteration }}</td>
                            <td height="92.8" >
                                <img src="{{ asset($item->image) }}" class="img-banner" alt="Timeline {{ $item->id }}">
                            </td>
                            <td height="92.8" >{{ $item->date_TH }}</td>
                            <td height="92.8" >{{ $item->date_EN }}</td>
                            <td height="92.8" class="text-limit">{{ Str::limit($item->text_TH, 60) }}</td>
                            <td height="92.8" class="text-limit">{{ Str::limit($item->text_EN, 60) }}</td>
                            <td height="92.8" class="action-cell">
                                <a href="{{ route('admin.abouttimeline.edit', $item->id) }}" class="edit-btn custom-h30">
                                    แก้ไข
                                </a>
                                <form action="{{ route('admin.abouttimeline.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('ยืนยันการลบ Timeline ID {{ $item->id }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">ลบ</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="no-data">ยังไม่มี Timeline</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Modal for Adding Timeline --}}
            <div class="modal-backdrop" id="modal-backdrop" onclick="closeModal()"></div>
            <div class="modal" id="addModal">
                <div class="modal-box">
                    <div class="modal-title">เพิ่ม Timeline ใหม่</div>
                    <form method="POST" action="{{ route('admin.abouttimeline.increase') }}"
                          enctype="multipart/form-data"
                          autocomplete="off"
                          class="form-banner">
                        @csrf

                        {{-- รูปภาพ --}}
                        <div class="input-group">
                            <label for="image">อัปโหลดรูปภาพ <span class="text-danger">*</span></label>
                            <input type="file"
                                   id="image"
                                   name="image"
                                   accept="image/*"
                                   required
                                   class="input-file">
                            @error('image')
                                <div class="text-error">{{ $message }}</div>
                            @enderror
                            <img id="preview-image" class="preview-image" style="display:none;">
                        </div>

                        {{-- วันที่ภาษาไทย --}}
                        <div class="input-group">
                            <label for="date_TH">วันที่ (ภาษาไทย)</label>
                            <input type="text"
                                   id="date_TH"
                                   name="date_TH"
                                   value="{{ old('date_TH') }}"
                                   placeholder="เช่น 1 มกราคม 2560"
                                   class="tab-input @error('date_TH') is-invalid @enderror">
                            @error('date_TH')
                                <div class="text-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- วันที่ภาษาอังกฤษ --}}
                        <div class="input-group">
                            <label for="date_EN">วันที่ (ภาษาอังกฤษ)</label>
                            <input type="text"
                                   id="date_EN"
                                   name="date_EN"
                                   value="{{ old('date_EN') }}"
                                   placeholder="เช่น January 1, 2017"
                                   class="tab-input @error('date_EN') is-invalid @enderror">
                            @error('date_EN')
                                <div class="text-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- ข้อความภาษาไทย --}}
                        <div class="input-group">
                            <label for="text_TH">ข้อความ (ภาษาไทย)</label>
                            <textarea id="text_TH"
                                      name="text_TH"
                                      rows="3"
                                      class="tab-textarea @error('text_TH') is-invalid @enderror"
                                      placeholder="พิมพ์ข้อความ...">{{ old('text_TH') }}</textarea>
                            @error('text_TH')
                                <div class="text-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- ข้อความภาษาอังกฤษ --}}
                        <div class="input-group">
                            <label for="text_EN">ข้อความ (ภาษาอังกฤษ)</label>
                            <textarea id="text_EN"
                                      name="text_EN"
                                      rows="3"
                                      class="tab-textarea @error('text_EN') is-invalid @enderror"
                                      placeholder="Type text...">{{ old('text_EN') }}</textarea>
                            @error('text_EN')
                                <div class="text-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="btn-row">
                            <button type="submit" class="btn-save">บันทึก</button>
                            <button type="button" onclick="closeModal()" class="btn-cancel">ยกเลิก</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- **Section: Header + Vision** --}}
            <div class="section-container home-banner-container">
                <form id="headerVisionForm" method="POST" action="{{ route('abouttimelinetext', $ids) }}">
                    @csrf
                    @method('PUT')

                    {{-- Header Tabs --}}
                    <ul class="nav-tabs" id="headerTabs">
                        <li class="active" data-tab="TopicTH">Header (ไทย)</li>
                        <li data-tab="TopicEN">Header (EN)</li>
                    </ul>
                    <div class="tab-content">
                        <div id="TopicTH" class="tab-pane active">
                            <label for="TopicTH">Header (ภาษาไทย)</label>
                            <input type="text" class="tab-input" name="TopicTH" id="TopicTH"
                                   value="{{ old('TopicTH', $Textone) }}">
                            @error('TopicTH')
                                <div class="text-error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div id="TopicEN" class="tab-pane">
                            <label for="TopicEN">Header (English)</label>
                            <input type="text" class="tab-input" name="TopicEN" id="v"
                                   value="{{ old('TopicEN', $Texttwo) }}">
                            @error('TopicEN')
                                <div class="text-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div style="margin-top:28px;">
                        <span class="subtitle">Vision</span>
                    </div>

                    {{-- Vision Tabs --}}
                    <ul class="nav-tabs" id="visionTabs">
                        <li class="active" data-tab="TextTH">Vision (ไทย)</li>
                        <li data-tab="TextEN">Vision (EN)</li>
                    </ul>
                    <div class="tab-content">
                        <div id="TextTH" class="tab-pane active">
                            <label for="TextTH">Vision (ภาษาไทย)</label>
                            <input type="text" class="tab-textarea" name="TextTH" id="TextTH"
                                   value="{{ old('TextTH', $Textthree) }}">
                            @error('TextTH')
                                <div class="text-error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div id="TextEN" class="tab-pane">
                            <label for="TextEN">Vision (English)</label>
                            <input type="text" class="tab-textarea" name="TextEN" id="TextEN"
                                   value="{{ old('TextEN', $Textfour) }}">
                            @error('TextEN')
                                <div class="text-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="text-confirm-container">
                        <button type="submit" class="confirm-text-btn">อัปเดตข้อความ</button>
                    </div>
                </form>
            </div>

        </div>

        {{-- Styles --}}
        <style>

             body,
        .main-dashboard-bg {
            background: #f3f4f6 !important;
            margin-top: -15px
        }

        .home-banner-container {
           position: relative;
        max-width: 1500px;
        margin: 20px auto 0 auto;
        padding: 32px;
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 2px 12px 0 rgba(50, 80, 100, 0.07);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .title {
            font-size: 1.4rem;
            font-weight: bold;
            color: #1B2374;
        }

        .add-btn {
            background: linear-gradient(90deg, #1B2374 0%, #15205B 100%);
            color: #fff;
            border: none;
            padding: 11px 26px;
            border-radius: 7px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(27, 35, 116, 0.3);
            transition: background 0.18s, box-shadow 0.18s, transform 0.18s;
        }

        .add-btn:hover,
        .add-btn:focus {
            background: linear-gradient(90deg, #15205B 0%, #0F183E 100%);
            box-shadow: 0 4px 12px rgba(21, 35, 60, 0.11);
            transform: translateY(-2px) scale(1.02);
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

        table {
            width: 100%;
            border-collapse: collapse;
            background: #f8fafc;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 24px;
        }

        th,
        td {
            padding: 16px 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: center;
            vertical-align: middle;
            color: #1f2937;
            font-size: 1rem;
        }

        th {
            background: #eef2ff;
            color: #1B2374;
            font-weight: 600;
        }

        .img-banner {
            max-height: 60px;
            border-radius: 7px;
            box-shadow: 0 2px 6px rgba(27, 35, 116, 0.25);
            margin: 0 auto;
        }

        .text-limit {
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .no-data {
            color: #9ca3af;
            padding: 32px 0;
            font-size: 1.1rem;
        }

        .edit-btn {
            background: #3498db;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.18s;
            text-decoration: none;
            text-align: center;
        }

        .edit-btn:hover {
            background: #217dbb;
        }

        .btn-delete {
            background: #e53e3e;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.15s;
        }

        .btn-delete:hover {
            background: #ba2323;
        }

        .action-cell {
            display: flex;
            gap: 8px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .action-cell .edit-btn,
        .action-cell .btn-delete {
            flex: 1 1 auto;
            max-width: 100px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .custom-h30{
            height: 32.8px;
        }

    

        /* Modal styles */
        .modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.13);
            z-index: 100;
            display: none;
        }

        .modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.98);
            background: #fff;
            border-radius: 16px;
            padding: 28px 22px 22px 22px;
            box-shadow: 0 6px 28px rgba(0, 0, 0, 0.10);
            z-index: 101;
            max-width: 800px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            display: none;
            animation: modalIn 0.25s;
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: translate(-50%, -56%) scale(0.96);
            }
            to {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
        }

        .modal-box {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .modal-title {
            font-size: 1.15rem;
            font-weight: 600;
            color: #1B2374;
            margin-bottom: 18px;
            letter-spacing: 0.2px;
            text-align: center;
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

        .input-file {
            padding: 7px 6px;
            border-radius: 5px;
            background: #f6f8fa;
            border: 1px solid #d1d5db;
            width: 100%;
        }

        .text-error {
            color: #e53e3e;
            font-size: 0.97em;
            padding: 2px 4px;
            margin-left: 2px;
            text-align: left;
        }

        .preview-image {
            display: none;
            max-height: 60px;
            border-radius: 7px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
            margin: 8px 0 0 0;
            background: #fff;
            align-self: flex-start;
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
        }

        .btn-cancel:hover {
            background: #e5e8ec;
            color: #15205B;
        }

        @media (max-width: 900px) {
            .home-banner-container {
                padding: 12px;
            }

            th,
            td {
                padding: 8px 6px;
                font-size: 0.92rem;
            }

            .header .title {
                font-size: 1.1rem;
            }

            .modal {
                width: 95vw;
                padding: 13px 8px 18px 8px;
            }

            .modal-title {
                font-size: 1rem;
            }
        }

    /* พื้นหลัง & กรอบหลัก */
    .section-container.home-banner-container {
      position: relative; top: -10px;
      max-width: 1500px; margin: 20px auto 0;
      padding: 32px; background: #ffffff;
      border-radius: 16px;
      box-shadow: 0 2px 12px rgba(50, 80, 100, 0.07);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Subtitle */
    .subtitle {
      font-size: 1.13rem; font-weight: 600;
      color: #1B2374;
    }

    /* แท็บ */
    .nav-tabs {
      display: flex; list-style: none; padding: 0;
      border-bottom: 2px solid #e5e7eb;
      margin: 20px 0;
    }
    .nav-tabs li {
      padding: 10px 20px; margin-right: 4px;
      background: #f9fafb; color: #374151;
      border-top-left-radius: 6px; border-top-right-radius: 6px;
      font-weight: 500; cursor: pointer;
      transition: background 0.2s;
    }
    .nav-tabs li.active {
      background: #1B2374; color: #ffffff;
    }
    .nav-tabs li:hover { background: #eef2ff; }

    /* เนื้อหาแท็บ */
    .tab-content .tab-pane { display: none; }
    .tab-content .tab-pane.active { display: block; }

    /* อินพุต */
    .tab-input,
    .tab-textarea {
      width: 100%; padding: 10px;
      border: 1px solid #d1d5db; border-radius: 8px;
      margin-top: 6px; font-size: 14px; color: #1f2937;
      background: #f9fafb; outline: none;
      transition: border 0.15s, box-shadow 0.13s;
    }
    .text-confirm-container {
        text-align: right;
        margin-top: 20px;
    }

    .confirm-text-btn {
        /* ใช้โทนหลัก #1B2374 ใน gradient */
        background: linear-gradient(90deg, #1B2374 0%, #15205B 100%);
        color: #fff;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: opacity 0.2s;
    }

    .confirm-text-btn:hover {
        opacity: 0.85;
    }
</style>

        {{-- Scripts --}}
        <script>
            // Modal logic
            function openModal() {
                document.getElementById('addModal').style.display = 'block';
                document.getElementById('modal-backdrop').style.display = 'block';
                document.getElementById('preview-image').style.display = 'none';
            }

            function closeModal() {
                document.getElementById('addModal').style.display = 'none';
                document.getElementById('modal-backdrop').style.display = 'none';
            }

            document.addEventListener('DOMContentLoaded', () => {
                // Preview image before upload
                const imgInput = document.getElementById('image');
                if (imgInput) {
                    imgInput.addEventListener('change', function(event) {
                        const file = event.target.files[0];
                        const img = document.getElementById('preview-image');
                        if (file && file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                img.src = e.target.result;
                                img.style.display = 'inline-block';
                            }
                            reader.readAsDataURL(file);
                        } else {
                            img.style.display = 'none';
                            img.src = '';
                        }
                    });
                }

                // Tab switching logic
                document.querySelectorAll('.nav-tabs').forEach(nav => {
                    const tabs = nav.querySelectorAll('li');
                    let next = nav.nextElementSibling;
                    while (next && !next.classList.contains('tab-content')) {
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
@endsection
