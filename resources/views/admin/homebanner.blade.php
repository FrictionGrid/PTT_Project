@extends('admin.layer')

@section('content')
    <div class="container banner-container">
        <h2>Home Banner</h2>
        <button class="add-btn" onclick="openModal()">+ เพิ่มข้อมูล</button>

        <table class="table table-bordered">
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
                        <td>{{ $id + 1 }}</td>
                        <td>
                            <img src="{{ asset('storage/' . $path) }}" class="banner-img" alt="Banner {{ $id + 1 }}">
                        </td>
                        <td>
                            <button class="btn btn-sm btn-primary edit-btn" disabled>แก้ไข</button>


                            <form action="{{ route('admin.homebanner.destroy', $id) }}" method="POST"
                                style="display:inline;" onsubmit="return confirm('ยืนยันลบ Banner นี้?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger delete-btn">
                                    ลบ
                                </button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">ยังไม่มีรูป Banner</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="container section-container">
        <h2>Header & Vision</h2>

        {{-- Header Tabs --}}
        <ul class="nav-tabs" id="headerTabs">
            <li class="active" data-tab="header-th">Header (ไทย)</li>
            <li data-tab="header-en">Header (EN)</li>
        </ul>
        <div class="tab-content">
            <div id="header-th" class="tab-pane active">
                <label>Header (ภาษาไทย)</label>
                <input type="text" class="tab-input" value="text">
            </div>
            <div id="header-en" class="tab-pane">
                <label>Header (English)</label>
                <input type="text" class="tab-input" placeholder="Enter header in English">
            </div>
        </div>

        <h3 class="section-title">Vision</h3>

        {{-- Vision Tabs --}}
        <ul class="nav-tabs" id="visionTabs">
            <li class="active" data-tab="vision-th">Vision (ไทย)</li>
            <li data-tab="vision-en">Vision (EN)</li>
        </ul>
        <div class="tab-content">
            <div id="vision-th" class="tab-pane active">
                <label>Vision (ภาษาไทย)</label>
                <textarea class="tab-textarea" rows="4">text</textarea>
            </div>
            <div id="vision-en" class="tab-pane">
                <label>Vision (English)</label>
                <textarea class="tab-textarea" rows="4" placeholder="Enter vision in English"></textarea>
            </div>
        </div>
        <!-- Confirm Text Button -->
        <div class="text-confirm-container">
            <button class="confirm-text-btn" id="confirmTextBtn">ยืนยันข้อความ</button>
        </div>
    </div>

    </div>

    {{-- Modal for Adding Banner --}}
    <div class="modal" id="addModal">
        <div class="modal-content">
            <h3 class="modal-title">เพิ่มข้อมูล Banner</h3>
            <form method="POST" action="{{ route('admin.homepost') }}" enctype="multipart/form-data" autocomplete="off">
                @csrf

                {{-- รูปภาพ --}}
                <div class="input-group">
                    <label for="image">อัปโหลดรูปภาพ <span class="text-danger">*</span></label>
                    <input type="file" id="image" name="image" accept="image/*" required>
                    @error('image')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="modal-actions">
                    <button type="button" class="cancel-btn" onclick="closeModal()">ยกเลิก</button>
                    <button type="submit" class="save-btn">บันทึกข้อมูล</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('addModal').classList.add('show');
        }

        function closeModal() {
            document.getElementById('addModal').classList.remove('show');
        }
        window.onclick = function(event) {
            const modal = document.getElementById('addModal');
            if (event.target === modal) {
                closeModal();
            }
        };

        document.addEventListener('DOMContentLoaded', () => {
            /**
             * Init tab-switching for a given nav-tabs <ul>
             * @param {string} navId - the ID of the <ul class="nav-tabs">
             */
            function initTabs(navId) {
                const nav = document.getElementById(navId);
                const tabs = nav.querySelectorAll('li');
                // assume the next sibling is the corresponding .tab-content
                const contentContainer = nav.nextElementSibling;
                const panes = contentContainer.querySelectorAll('.tab-pane');

                tabs.forEach(tab => {
                    tab.addEventListener('click', () => {
                        // remove active from all
                        tabs.forEach(t => t.classList.remove('active'));
                        panes.forEach(p => p.classList.remove('active'));
                        // activate clicked tab and its pane
                        tab.classList.add('active');
                        const pane = contentContainer.querySelector('#' + tab.dataset.tab);
                        if (pane) pane.classList.add('active');
                    });
                });
            }

            initTabs('headerTabs');
            initTabs('visionTabs');
        });
    </script>

    <style>
        /* ======= Containers ======= */
        .container {
            width: 90%;
            margin: 40px auto;
            background: #fff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(60, 60, 60, 0.15);
        }

        .section-container {
            margin-top: 30px;
        }

        h2 {
            margin-bottom: 20px;
            color: #17484b;
        }

        /* ======= Banner Table ======= */
        .add-btn {
            float: right;
            background: #17484b;
            color: #fff;
            padding: 10px 24px;
            border: none;
            border-radius: 9px;
            font-size: 18px;
            margin-bottom: 20px;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0 2px 4px #c1d9de3a;
            transition: background 0.25s, transform 0.18s;
        }

        .add-btn:hover {
            background: #112d32;
            transform: translateY(-2px) scale(1.04);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            text-align: center;
            padding: 15px 8px;
        }

        th {
            background: #e6eef1;
            color: #17484b;
            font-weight: bold;
            font-size: 16px;
            letter-spacing: 0.5px;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        .banner-img {
            width: 110px;
            height: 60px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #eee;
            box-shadow: 0 1px 4px #eee;
        }

        .edit-btn,
        .delete-btn {
            padding: 8px 14px;
            border-radius: 6px;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 15px;
            transition: 0.2s;
        }

        .edit-btn {
            background-color: #3498db;
        }

        .edit-btn:hover {
            background-color: #2980b9;
        }

        .delete-btn {
            background-color: #e74c3c;
        }

        .delete-btn:hover {
            background-color: #c0392b;
        }

        /* ======= Modal ======= */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            justify-content: center;
            align-items: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: #fff;
            padding: 35px;
            border-radius: 12px;
            width: 450px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .modal-title {
            text-align: center;
            margin-bottom: 10px;
            color: #17484b;
            font-size: 22px;
            font-weight: bold;
        }

        .input-group {
            margin-bottom: 18px;
        }

        .input-group label {
            font-weight: 600;
            color: #17484b;
            margin-bottom: 6px;
            display: block;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .modal-actions {
            text-align: right;
            margin-top: 15px;
        }

        .save-btn {
            background: #2ecc71;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            border: none;
        }

        .cancel-btn {
            background: #bdc3c7;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            border: none;
        }

        /* ======= Header & Vision Tabs ======= */
        .nav-tabs {
            list-style: none;
            padding: 0;
            display: flex;
            border-bottom: 2px solid #e6eef1;
            margin-bottom: 20px;
        }

        .nav-tabs li {
            padding: 10px 20px;
            cursor: pointer;
            background: #f9f9f9;
            color: #17484b;
            margin-right: 4px;
            border-top-left-radius: 6px;
            border-top-right-radius: 6px;
            transition: background 0.2s;
        }

        .nav-tabs li.active {
            background: #17484b;
            color: #fff;
        }

        .nav-tabs li:hover {
            background: #e6eef1;
        }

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
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-top: 6px;
            font-size: 14px;
            color: #333;
        }

        .section-title {
            color: #17484b;
            margin-top: 30px;
            font-size: 20px;
            font-weight: bold;
        }

        /* ======= Confirm Text Button ======= */
        .text-confirm-container {
            text-align: right;
            margin-top: 20px;
        }

        .confirm-text-btn {
            background: #27ae60;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .confirm-text-btn:hover {
            background: #1e8449;
        }
    </style>
@endsection
