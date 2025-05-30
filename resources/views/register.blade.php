<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>สมัครสมาชิกผู้ดูแล</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f2f9f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            padding: 0;
        }

        .register-container {
            background-color: #ffffff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 450px;
            text-align: center;
        }

        .register-container h2 {
            color: #264653;
            font-size: 24px;
            margin-bottom: 24px;
            line-height: 1.2;
        }

        .form-group {
            margin-bottom: 16px;
            text-align: left;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            margin: 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #2a9d8f;
            outline: none;
        }

        button {
            background-color: #2a9d8f;
            color: white;
            padding: 14px 16px;
            width: 100%;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #21867a;
        }

        .error {
            color: #e63946;
            font-size: 14px;
            margin-top: 4px;
        }
    </style>
</head>

<body>
    <div class="register-container">
        <h2>สมัครสมาชิกผู้ดูแล</h2>
        @if (session('error'))
            <!-- ถ้า ERRO จะรันส่วนนี้  -->
            <div class="error">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf

            <div class="form-group">
                <input type="text" name="username" placeholder="ชื่อของคุณ" value="{{ old('username') }}" required />
                @error('username')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <input type="email" name="email" placeholder="อีเมลของคุณ" value="{{ old('email') }}" required />
                @error('username')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <input type="password" name="password" placeholder="รหัสผ่านของคุณ" required />
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group"> 
                <input type="password" name="password_confirmation" placeholder="ยืนยันรหัสผ่าน" required />
            </div>

            <button type="submit">สมัครสมาชิก</button>
        </form>
    </div>
</body>

</html>
