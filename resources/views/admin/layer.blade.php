<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>Navbar & Sidebar with Submenu</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            background: #f5f7fa;
        }

        .navbar {
            background: #195060;
            height: 65px;
            display: flex;
            align-items: center;
            padding: 0 30px;
            color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 0 0 16px 16px;
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            z-index: 20;
        }

        .submenu a {
            color: #195060;
            /* สีเดียวกับข้อความเมนู */
            text-decoration: none;
            /* ไม่มีขีดเส้นใต้ */
            font-size: 15px;
            font-weight: 400;
            display: block;
            /* ให้กินพื้นที่ทั้งแถบเหมือน li */
            padding: 10px 0;
            transition: background 0.2s, color 0.2s;
        }

        .submenu a:hover {
            background: #e1f4f4;
            color: #1c7a77;
        }


        .navbar h1 {
            font-size: 24px;
            letter-spacing: 2px;
            margin: 0;
            font-weight: 600;
        }

        .sidebar {
            position: fixed;
            top: 65px;
            left: 0;
            width: 270px;
            height: calc(100vh - 65px);
            background: #eaf0f3;
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
            padding-top: 38px;
            border-top-right-radius: 30px;
            overflow-y: auto;
            z-index: 10;
        }

        .sidebar ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .sidebar ul>li {
            margin-bottom: 8px;
            position: relative;
        }

        .menu-group {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            font-size: 17px;
            color: #195060;
            font-weight: 600;
            cursor: pointer;
            border-radius: 8px;
            transition: background 0.2s, color 0.2s;
        }

        .menu-group .icon {
            margin-right: 12px;
            font-size: 20px;
        }

        .menu-group:hover {
            background: #d9eef0;
            color: #1c7a77;
        }

        /* Submenu ทั่วไป (ซ่อนก่อน) */
        .submenu {
            list-style: none;
            margin: 0;
            padding: 0;
            display: none;
        }

        /* เมนูย่อยชั้นแรก */
        .sidebar ul>li>.submenu {
            margin-top: 6px;
            padding-left: 28px;
            background: #f1f4f6;
            border-left: 3px solid #195060;
            border-radius: 0 4px 4px 0;
        }

        /* เมนูย่อยชั้นที่สอง */
        .sidebar ul>li>.submenu li>.submenu {
            margin: 4px 0;
            padding-left: 36px;
            background: #f8fafc;
            border-left: 3px solid #1c7a77;
            border-radius: 0 4px 4px 0;
        }

        /* แสดง submenu เมื่อโฮเวอร์ */
        .sidebar ul>li:hover>.submenu {
            display: block;
        }

        .submenu li:hover>.submenu {
            display: block;
        }

        /* สไตล์ <li> ภายใน submenu */
        .submenu li {
            padding: 10px 0;
            margin-bottom: 4px;
            font-size: 15px;
            font-weight: 400;
            color: #195060;
            cursor: pointer;
            transition: background 0.2s;
            position: relative;
        }

        .submenu li:hover {
            background: #e1f4f4;
            color: #1c7a77;
        }

        .content {
            margin-left: 270px;
            margin-top: 65px;
            padding: 36px 50px;
            min-height: calc(100vh - 65px);
        }

        @media (max-width: 900px) {
            .navbar {
                position: relative;
                border-radius: 0;
            }

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                border-radius: 0;
                top: 0;
                overflow: visible;
            }

            .content {
                margin-left: 0;
                margin-top: 75px;
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="navbar">
        <h1>ADMIN</h1>
    </div>
    <div class="sidebar">
        <ul>
            <li>
                <div class="menu-group"><span class="icon">👤</span>User</div>
                <ul class="submenu">
                    <li>USER </li>
                </ul>
            </li>
            <li>
                <div class="menu-group"><span class="icon">🏠</span>Home</div>
                <ul class="submenu">
                    <li><a href="/admin/home">HOME BANNER</a></li>
                    <li><a href="/admin/welcome">HOME WELCOME TO</a></li>
                    <li><a href="/admin/homeservice">HOME OUR SERVICE</a></li>
                    <li><a href="/procurement">HOME PROCUREMENT</a></li>
                </ul>
            </li>
            <li>
                <div class="menu-group"><span class="icon">ℹ️</span>About Us</div>
                <ul class="submenu">
                    <li>COMPANY PROFILE<ul class="submenu">
                            <li>Capability A</li>
                            <li>Capability B</li>
                        </ul>

                    </li>

                    <li>BOARD OF DIRECTOR</li>
                    <li>ABOUT LNG</li>
                    <li>BENEFIT OF LNG</li>
                </ul>
            </li>
            <li>
                <div class="menu-group"><span class="icon">💼</span>Service</div>
                <ul class="submenu">
                    <li>Service</li>
                    <li>
                        Service capabilities
                        <ul class="submenu">
                            <li>Capability A</li>
                            <li>Capability B</li>
                        </ul>
                    </li>
                    <li>Service fee</li>
                    <li>Service Request Info</li>
                    <li>Operational Info</li>
                </ul>
            </li>
            <li>
                <div class="menu-group"><span class="icon">🛒</span>Procurement</div>
                <ul class="submenu">
                    <li>Average price</li>
                    <li>Procurement plan</li>
                    <li>Related plans</li>
                </ul>
            </li>
            <li>
                <div class="menu-group"><span class="icon">📄</span>Contract</div>
                <ul class="submenu">
                    <li>Agreement</li>
                    <li>Renewal</li>
                </ul>
            </li>
        </ul>
    </div>
    <div class="content">
        @yield('content')
    </div>
</body>

</html>
