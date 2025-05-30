@extends('admin.layer')
@section('content')

<div class="container">
    <h2>Home Welcome</h2>
    <button class="add-btn" onclick="openModal()">+ เพิ่มข้อมูล</button>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Banner</th>
                <th>Text1 (TH)</th>
                <th>Text1 (EN)</th>
                <th>Text2 (TH)</th>
                <th>Text2 (EN)</th>
                <th>จัดการข้อมูล</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>
                    <img src="https://images.unsplash.com/photo-1465101046530-73398c7f28ca?auto=format&fit=crop&w=150&q=80" class="banner-img" alt="Banner">
                </td>
                <td>ตัวอย่างภาษาไทย</td>
                <td>Example English</td>
                <td>ข้อมูลภาษาไทย</td>
                <td>English Data</td>
                <td>
                    <button class="edit-btn">แก้ไข</button>
                    <button class="delete-btn">ลบ</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div class="modal" id="addModal">
    <div class="modal-content">
        <h3 class="modal-title">เพิ่มข้อมูล</h3>
        <form method="POST" action="#" enctype="multipart/form-data" autocomplete="off">
            @csrf
            <div class="input-group">
                <label>อัปโหลดรูปภาพ</label>
                <input type="file" name="image" required>
            </div>
            <div class="input-group">
                <label>ข้อความ (TH)</label>
                <input type="text" name="text1_th" required placeholder="ภาษาไทย">
            </div>
            <div class="input-group">
                <label>ข้อความ (EN)</label>
                <input type="text" name="text1_en" required placeholder="English">
            </div>
            <div class="input-group">
                <label>ข้อความ (TH)</label>
                <input type="text" name="text1_th" required placeholder="ภาษาไทย">
            </div>
            <div class="input-group">
                <label>ข้อความ (EN)</label>
                <input type="text" name="text1_en" required placeholder="English">
            </div>
            <div class="modal-actions">
                <button type="button" class="cancel-btn" onclick="closeModal()">ยกเลิก</button>
                <button type="submit" class="save-btn">บันทึกข้อมูล</button>
            </div>
        </form>
    </div>
</div>

<style>
    .container {
        width: 90%;
        margin: 40px auto;
        background: #fff;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 2px 8px rgba(60,60,60,0.15);
    }
    h2 {
        margin-bottom: 20px;
    }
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
        background: #fff;
        margin-top: 40px;
    }
    th, td {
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
    .edit-btn, .delete-btn {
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
   .modal {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.6);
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
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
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
</style>
<script>
    function openModal() {
        document.getElementById('addModal').classList.add('show');
    }
    function closeModal() {
        document.getElementById('addModal').classList.remove('show');
    }
    // สำหรับปิด modal ตอนคลิกนอก modal-content
    window.onclick = function(event) {
        var modal = document.getElementById('addModal');
        if (event.target == modal) {
            closeModal();
        }
    }
</script>
@endsection
