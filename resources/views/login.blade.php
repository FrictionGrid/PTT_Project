<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>เข้าสู่ระบบผู้ดูเเล</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f2f9f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 6px 12px rgb(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .login-container h2 {
            color: #264653;
            margin-bottom: 20px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        button {
            background-color: #2a9d8f;
            color: white;
            padding: 12px;
            width: 100%;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #21867a;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <h2>เข้าสู่ระบบ</h2>
        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
            <!--ถ้า controler ส่ง ERRO มาทำให้อ่านโค้ดส่วนนี้ , no class-->
        @endif
        <!-- form สำหรับ login  -->
        <form method="POST" action="{{ route('login') }}"> <!--เกี่ยวกับ URL AT ROUTE -->
            @csrf
            <!--ส่วนของ input ID -->
            <input type="Text" name="user_id" placeholder="ไอดีของคุณ" value="{{ old('id') }}" required />
            @error('id')
                <div class="error">{{ $message }}</div>
            @enderror <!--ห้ามปล่อยกล่องว่าง -->
            <!--ส่วนของ input PASSWORD-->
            <input type="password" name="password" placeholder="รหัสผ่านของคุณ" required />
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
            <button type="submit">เข้าสู่ระบบ</button>
        </form>
    </div>
</body>

</html>
