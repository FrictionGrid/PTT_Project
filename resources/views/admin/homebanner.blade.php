@extends('admin.layer')

@section('content')
    <div class="main-dashboard-bg">
        <div class="home-banner-container">
            <div class="header">
                <span class="title">Home Banner</span>
                <button class="add-btn" onclick="openModal()">+ เพิ่มข้อมูล</button>
            </div>
            <div id="alert-success" class="alert-success" style="display:none;">เพิ่ม Banner สำเร็จ!</div>
            <table>
                <thead>
                    <tr>
                        <th style="width:5%;">#</th>
                        <th style="width:60%;">Banner</th>
                        <th style="width:35%;">จัดการข้อมูล</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($imagePaths as $id => $path)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <img src="{{ asset('' . $path) }}" class="img-banner" alt="Banner {{ $id + 1 }}">
                            </td>
                            <td>
                               <a href="{{ route('admin.homebanner.edit', $id) }}" class="edit-btn">แก้ไข</a>
                                <form action="{{ route('admin.homebanner.destroy', $id) }}" method="POST"
                                    style="display:inline;" onsubmit="return confirm('ยืนยันลบ Banner นี้?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">ลบ</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="no-data">ยังไม่มีรูป Banner</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Modal for Adding Banner --}}
        <div class="modal-backdrop" id="modal-backdrop" onclick="closeModal()"></div>
        <div class="modal" id="addModal">
            <div class="modal-title">เพิ่ม Banner</div>
            <form method="POST" action="{{ route('admin.homepost') }}" enctype="multipart/form-data" autocomplete="off"
                class="form-banner">
                @csrf
                <div class="input-group">
                    <label for="image">อัปโหลดรูปภาพ <span class="text-danger">*</span></label>
                    <input type="file" id="image" name="image" accept="image/*" required class="input-file">
                    @error('image')
                        <div class="text-error">{{ $message }}</div>
                    @enderror
                    <img id="preview-image" style="display:none;">
                </div>
                <div class="btn-row">
                    <button type="submit" class="btn-save">บันทึก</button>
                    <button type="button" onclick="closeModal()" class="btn-cancel">ยกเลิก</button>
                </div>
            </form>
        </div>

        {{-- ส่วนฟอร์ม “Header + Vision” --}}
        <div class="section-container home-banner-container">
            {{-- 
                    เปลี่ยน action ให้ชี้ไปที่ route 'admin.homewelcome.update'
                    ส่งมาพร้อมกับ ID ของเรคอร์ด BannerHometext ที่ต้องการแก้ไข
                --}}
            <form id="headerVisionForm" method="POST" action="{{ route('text', $ids) }}">
                @csrf
                @method('PUT') {{-- spoof เป็น HTTP PUT --}}

                {{-- Header Tabs --}}
                <ul class="nav-tabs" id="headerTabs">
                    <li class="active" data-tab="headlineTH">Header (ไทย)</li>
                    <li data-tab="headlineEN">Header (EN)</li>
                </ul>
                <div class="tab-content">
                    {{-- Tab: Header (ภาษาไทย) --}}
                    <div id="headlineTH" class="tab-pane active">
                        <label>Header (ภาษาไทย)</label>
                        <input type="text" class="tab-input" name="headlineTH" id="headlineTH" {{-- ดึงค่าเดิมจาก DB มาแสดง --}}
                            value="{{ old('headlineTH', $Textone) }}">
                        @error('headlineTH')
                            <div class="text-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tab: Header (English) --}}
                    <div id="headlineEN" class="tab-pane">
                        <label>Header (English)</label>
                        <input type="text" class="tab-input" name="headlineEN" id="headlineEN"
                            value="{{ old('headlineEN', $Texttwo) }}">
                        @error('headlineEN')
                            <div class="text-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div style="margin-top:28px;">
                    <span class="subtitle">Vision</span>
                </div>

                {{-- Vision Tabs --}}
                <ul class="nav-tabs" id="visionTabs">
                    <li class="active" data-tab="contentTH">Vision (ไทย)</li>
                    <li data-tab="contentEN">Vision (EN)</li>
                </ul>
                <div class="tab-content">
                    {{-- Tab: Vision (ภาษาไทย) --}}
                    <div id="contentTH" class="tab-pane active">
                        <label>Vision (ภาษาไทย)</label>
                        <input type="text" class="tab-textarea" name="contentTH" id="contentTH"
                            value="{{ old('contentTH', $Textthree) }}">
                        @error('contentTH')
                            <div class="text-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tab: Vision (English) --}}
                    <div id="contentEN" class="tab-pane">
                        <label>Vision (English)</label>
                        <input type="text" class="tab-textarea" name="contentEN" id="contentEN"
                            value="{{ old('contentEN', $Textfour) }}">
                        @error('contentEN')
                            <div class="text-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="text-confirm-container">
                    {{-- เปลี่ยนข้อความในปุ่มเป็น “อัปเดตข้อความ” --}}
                    <button type="submit" class="confirm-text-btn" id="confirmTextBtn">
                        อัปเดตข้อความ
                    </button>
                </div>
            </form>
        </div>


        <style>
    body,
    .main-dashboard-bg {
        /* พื้นหลังนอกพื้นที่เนื้อหา ยังคงเป็นสีเทาอ่อนตามโทน Midone */
        background: #f3f4f6 !important;
    }

    .home-banner-container {
         position: relative;         /* ทำให้สามารถเลื่อนโดยอ้างอิงตัวเองได้ */
       top: -10px;                 /* เลื่อนขึ้นไป 20px จากตำแหน่งปกติ */
     
        max-width: 1500px;
        margin: 20px auto 0 auto;
        padding: 32px;
        background: #ffffff; /* พื้นหลังเนื้อหาเป็นสีขาว */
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
        font-size: 2rem;
        font-weight: bold;
        /* เปลี่ยนเป็นโทน #1B2374 */
        color: #1B2374;
    }

    .subtitle {
        font-size: 1.13rem;
        font-weight: 600;
        /* เปลี่ยนเป็นโทน #1B2374 */
        color: #1B2374;
    }

    /* ปุ่ม “+ เพิ่มข้อมูล” */
    .add-btn {
        /* ใช้โทน #1B2374 เป็นสีหลักใน gradient */
        background: linear-gradient(90deg, #1B2374 0%, #15205B 100%);
        color: #fff;
        border: none;
        padding: 11px 26px;
        border-radius: 7px;
        font-size: 1.45rem;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(27, 35, 116, 0.3);
        transition: opacity 0.2s;
    }

    .add-btn:hover,
    .add-btn:focus {
        opacity: 0.85;
    }

    .alert-success {
        /* รักษาสีพื้นหลังอ่อน แต่ข้อความเปลี่ยนเป็น #1B2374 */
        background: #eef2ff;
        color: #1B2374;
        padding: 10px 20px;
        border-radius: 6px;
        margin-bottom: 16px;
        border: 1px solid #c7d2fe;
        font-weight: 500;
        display: none;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        /* พื้นหลังตารางเป็นเทาอ่อนตามโทน Midone */
        background: #f8fafc;
        border-radius: 12px;
        overflow: hidden;
    }

    th,
    td {
        padding: 16px 12px;
        /* เส้นคั่นเป็นสีเทาอ่อน */
        border-bottom: 1px solid #e5e7eb;
        text-align: center;
    }

    th {
        /* พื้นหลังหัวตารางยังเป็น Indigo-50 (อ่อน) */
        background: #eef2ff;
        /* เปลี่ยนข้อความหัวตารางเป็น #1B2374 */
        color: #1B2374;
        font-weight: 600;
        font-size: 1.4rem;
    }

    .img-banner {
        max-height: 60px;
        border-radius: 7px;
        box-shadow: 0 2px 6px rgba(27, 35, 116, 0.25);
        margin: 0 auto;
    }

    .no-data {
        color: #9ca3af;
        padding: 32px 0;
        font-size: 1.1rem;
    }

    /* ปุ่ม “แก้ไข” (Edit) */
    .edit-btn {
        background: #3498db;
        color: #fff;
        border: none;
        padding: 8px 16px;
        border-radius: 7px;
        font-size: 1.2rem;
        cursor: pointer;
        margin-right: 8px;
        transition: background 0.18s;
    }

    .edit-btn:hover {
        background: #15205B;
    }

    /* ปุ่ม “ลบ” (Delete) */
    .btn-delete {
        background: #e53e3e;
        color: #fff;
        border: none;
        padding: 8px 16px;
        border-radius: 7px;
        font-size: 1.2rem;
        cursor: pointer;
        transition: background 0.15s;
    }

    .btn-delete:hover {
        background: #ba2323;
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
        background: #ffffff; /* พื้นหลังขาว */
        border-radius: 16px;
        padding: 28px 22px 22px 22px;
        box-shadow: 0 6px 28px rgba(0, 0, 0, 0.1);
        z-index: 101;
        min-width: 0;
        max-width: 96vw;
        width: 350px;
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

    .modal-title {
        font-size: 2rem;
        font-weight: 600;
        /* เปลี่ยนเป็น #1B2374 */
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
        margin-bottom: 6px;
    }

    .input-group label {
        font-weight: 500;
        /* เปลี่ยนเป็น #1B2374 */
        color: #1B2374;
        margin-bottom: 6px;
        display: block;
    }

    .input-file {
        padding: 7px 6px;
        border-radius: 5px;
        background: #f6f8fa;
        border: 1px solid #d1d5db;
        margin-bottom: 0;
    }

    .text-error {
        color: #e53e3e;
        font-size: 0.97em;
        padding: 2px 4px;
        margin-left: 2px;
        text-align: left;
    }

    #preview-image {
        display: none;
        max-height: 44px;
        border-radius: 5px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        margin: 8px 0 0 0;
        background: #fff;
        align-self: flex-start;
    }

    .btn-row {
        display: flex;
        gap: 10px;
        margin-top: 4px;
    }

    .btn-save,
    .btn-cancel {
        flex: 1 1 0;
        min-width: 0;
        width: 46%;
        height: 40px;
        border-radius: 7px;
        font-size: 1.06em;
        font-weight: 600;
        box-sizing: border-box;
        margin-bottom: 0;
    }

    /* ปุ่ม “บันทึก” */
    .btn-save {
        /* ใช้โทนหลัก #1B2374 ใน gradient */
        background: linear-gradient(90deg, #1B2374 0%, #15205B 100%);
        color: #fff;
        border: none;
        cursor: pointer;
        transition: opacity 0.2s;
    }

    .btn-save:hover {
        opacity: 0.85;
    }

    /* ปุ่ม “ยกเลิก” */
    .btn-cancel {
        background: #f3f4f6;
        /* เปลี่ยนสีตัวอักษรและขอบเป็น #1B2374 */
        color: #1B2374;
        border: 1.3px solid #1B2374;
        cursor: pointer;
        transition: background 0.13s, color 0.13s;
        font-weight: 500;
    }

    .btn-cancel:hover {
        background: #e5e8ec;
        color: #15205B;
    }

    /* Tabs */
    .nav-tabs {
        list-style: none;
        padding: 0;
        display: flex;
        border-bottom: 2px solid #e5e7eb;
        margin-bottom: 20px;
        margin-top: 20px;
    }

    .nav-tabs li {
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

    .nav-tabs li.active {
        /* เปลี่ยนพื้นหลังเป็น #1B2374 */
        background: #1B2374;
        color: #ffffff;
    }

    .nav-tabs li:hover {
        background: #eef2ff;
    }

    /* ---- ห้ามมี outline หรือขอบเวลา click/focus tab ---- */
    .nav-tabs li:focus,
    .nav-tabs li:active,
    .nav-tabs li:focus-visible {
        outline: none !important;
        box-shadow: none !important;
    }

    /* ----------------------------------------------- */
    .tab-content .tab-pane {
        display: none;
    }

    .tab-content .tab-pane.active {
        display: block;
    }

    .tab-input,
    .tab-textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #d1d5db; /* ขอบเทาอ่อนตามโทน Midone */
        border-radius: 8px;
        margin-top: 6px;
        font-size: 14px;
        color: #1f2937; /* ข้อความสีเทาเข้ม */
        background: #f9fafb; /* พื้นหลังเป็นเทาอ่อน */
        outline: none;
        /* ตัด outline สำหรับทุกกรณี */
        box-shadow: none;
        /* ป้องกัน browser บางตัวใส่ box-shadow เอง */
        transition: border 0.15s, box-shadow 0.13s;
    }

    .text-confirm-container {
        text-align: right;
        margin-top: 20px;
    }

    /* ปุ่ม “อัปเดตข้อความ” */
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
    }
</style>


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

            // Tabs logic ที่ robust รองรับหลายชุดในหน้าเดียว!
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

                // สำหรับทุก .nav-tabs ในหน้า (รองรับหลายชุด)
                document.querySelectorAll('.nav-tabs').forEach(nav => {
                    const tabs = nav.querySelectorAll('li');
                    // หา .tab-content ที่อยู่ถัดจาก .nav-tabs
                    let next = nav.nextElementSibling;
                    // ข้าม node text, node comment (บาง theme จะมี text node แทรก)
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
    @endsection
