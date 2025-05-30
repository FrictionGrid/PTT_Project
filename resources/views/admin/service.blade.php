<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin | เพิ่มเนื้อหา Service</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Summernote CSS CDN -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Roboto', sans-serif; margin: 0; background: #f5f7fa; }
        .navbar { background: #195060; height: 65px; display: flex; align-items: center; padding: 0 30px; color: #fff; box-shadow: 0 2px 10px #0001; border-radius: 0 0 16px 16px; position: fixed; width: 100%; top: 0; left: 0; z-index: 20; }
        .navbar h1 { font-size: 24px; letter-spacing: 2px; margin: 0; font-weight: 600; }
        .navbar .right { margin-left: auto; }
        .sidebar { position: fixed; left: 0; top: 65px; width: 270px; height: calc(100vh - 65px); background: #eaf0f3; box-shadow: 2px 0 8px #0001; padding-top: 38px; z-index: 10; border-top-right-radius: 30px; overflow-y: auto; }
        .sidebar ul { padding: 0; margin: 0; list-style: none; }
        .sidebar .menu-group { display: flex; align-items: center; font-size: 17px; padding: 15px 0 15px 36px; color: #195060; font-weight: 600; cursor: pointer; margin-bottom: 2px; border-radius: 8px; transition: background 0.15s; }
        .sidebar .menu-group .icon { margin-right: 16px; font-size: 21px; }
        .sidebar ul > li:not(:last-child) { margin-bottom: 16px; }
        .menu-group.active, .menu-group:hover { background: #e1f4f4; color: #1c7a77; }

        /* Submenu styles */
        .submenu {
            list-style: none;
            margin: 0;
            padding: 0;
            display: none;
        }
        .sidebar ul li:hover > .submenu {
            display: block;
        }
        .submenu li {
            font-size: 15px;
            padding: 10px 0 10px 56px;
            color: #195060;
            font-weight: 400;
            cursor: pointer;
            border-radius: 8px;
            transition: background 0.15s;
        }
        .submenu li:hover {
            background: #e1f4f4;
            color: #1c7a77;
        }

        .content {
            margin-left: 270px;
            margin-top: 65px;
            padding: 36px 50px 20px 50px;
            min-height: calc(100vh - 65px);
        }
        .admin-form-wrapper { max-width: 660px; background: #fff; margin: 36px auto 0 auto; border-radius: 18px; box-shadow: 0 2px 18px #0002; padding: 36px 34px 30px 34px; }
        .admin-form-title { font-size: 22px; font-weight: 700; margin-bottom: 22px; letter-spacing: 1px; color: #195060; }
        .btn-save { background: #1c7a77; color: #fff; padding: 10px 34px; border-radius: 8px; border: none; font-size: 17px; font-weight: 500; transition: background 0.15s; margin-top: 16px; box-shadow: 0 2px 6px #0001; }
        .btn-save:hover { background: #2bb3b1; }
        .form-group { margin-bottom: 36px; }
        .form-group label { margin-bottom: 12px; display: block; font-size: 17px; }
        .note-editor { border-radius: 12px; box-shadow: 0 1px 8px #0001; margin-bottom: 0 !important; }
        .note-toolbar { border-radius: 12px 12px 0 0; }
        .note-editable { min-height: 130px; font-size: 16px; padding: 16px; background: #f7fafd; }
        @media (max-width: 900px) {
            .content { padding: 18px; margin-left: 0; margin-top: 75px; }
            .sidebar { position: relative; width: 100%; height: auto; border-radius: 0; top: 0; overflow-y: visible; }
            .navbar { position: relative; border-radius: 0; }
            .admin-form-wrapper { margin: 20px 0 0 0; }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>ADMIN</h1>
        <div class="right"></div>
    </div>

    <div class="sidebar">
        <ul>
            <li><div class="menu-group"><span class="icon">👤</span>User</div>
                <ul class="submenu">
                   
                </ul>
            </li>
            <li><div class="menu-group"><span class="icon">🏠</span>Home</div>
                <ul class="submenu">
                   
                </ul>
            </li>
            <li><div class="menu-group"><span class="icon">ℹ️</span>About Us</div>
                <ul class="submenu">
                    <li>Company profile</li>
                    <li>Board of direct</li>
                    <li>About LNG</li>
                    <li>Benefit LNG</li>
                </ul>
            </li>
            <li><div class="menu-group"><span class="icon">💼</span>Service</div>
                <ul class="submenu">
                    <li>Service</li>
                    <li>Service fee</li>
                    <li>Service Request information</li>
                    <li>Operational information</li>
                    <li>TPA CODE</li>
                    <li>Service capabilities</li>
                    <li>Type of service</li>
                </ul>
            </li>
            <li><div class="menu-group"><span class="icon">🛒</span>Procurement</div>
                <ul class="submenu">
                    <li>Average price</li>
                    <li>procurement plan</li>
                    <li>procurement related plans</li>
                </ul>
            </li>
            <li><div class="menu-group"><span class="icon">📄</span>Contract</div>
                <ul class="submenu">
                </ul>
            </li>
        </ul>
    </div>

    <div class="content">
        <div class="admin-form-wrapper">
            <div class="admin-form-title">เพิ่ม/แก้ไขเนื้อหา Service</div>

            {{-- ข้อความสำเร็จ --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ข้อความผิดพลาด --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.service') }}">
                @csrf

                <div class="form-group">
                    <label for="summernote-th" style="font-weight:600; color:#195060;">
                        เนื้อหา (ภาษาไทย)
                    </label>
                    <textarea id="summernote-th" name="contentTH">{{ old('contentTH') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="summernote-en" style="font-weight:600; color:#195060;">
                        Content (English)
                    </label>
                    <textarea id="summernote-en" name="contentEN">{{ old('contentEN') }}</textarea>
                </div>

                <button type="submit" class="btn-save">บันทึก</button>
            </form>
        </div>
    </div>

    <!-- JS: jQuery, Bootstrap, Summernote -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#summernote-th').summernote({
            height: 270,
            minHeight: 180,
            maxHeight: 500,
            focus: true,
            placeholder: 'พิมพ์เนื้อหาภาษาไทยที่นี่...'
        });
        $('#summernote-en').summernote({
            height: 270,
            minHeight: 180,
            maxHeight: 500,
            focus: false,
            placeholder: 'Type English content here...'
        });
    });
    </script>
</body>
</html>
