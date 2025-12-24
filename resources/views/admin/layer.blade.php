<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8" />
    <title>Sidebar without Icons</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet" />
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('styles.css') }}">
    @stack('styles')
    <style>
        /* =========================
       B. CSS ปรับสไตล์ทั้งหมด (หลังจากลบไอคอน)
       ========================= */
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            background: #F5F7FA;
        }

        .navbar {
            background: #1B2374;
            height: 65px;
            display: flex;
            align-items: center;
            padding: 0 30px;
            color: #FFFFFF;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-radius: 0 0 16px 16px;
            position: fixed;
            width: 100%;
            top: 0;
            left: 0;
            z-index: 20;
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
            background: #FFFFFF;
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.05);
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

        .sidebar li {
            position: relative;
            margin-bottom: 4px;
        }

        .menu-group {
            display: flex;
            align-items: center;
            /* จัดให้ข้อความชิดซ้ายเสมอหลังจากลบไอคอน */
            justify-content: flex-start;
            padding: 12px 20px;
            font-size: 17px;
            color: #2D3748;
            font-weight: 600;
            cursor: pointer;
            border-radius: 8px;
            transition: background 0.2s, color 0.2s;
            user-select: none;
        }

        .menu-group .text {
            display: flex;
            align-items: center;
            /* เมื่อไม่มีไอคอน เลื่อนข้อความชิดซ้าย */
            margin-left: 0;
        }

        .menu-group:hover {
            background: #EBF4FF;
            color: #5C6AC4;
        }

        .sidebar>ul>li>.submenu {
            margin-top: 8px;
            padding-left: 32px;
            background: #F7FAFC;
            border-left: 3px solid #5C6AC4;
            border-radius: 0 4px 4px 0;
        }

        .sidebar>ul>li>.submenu>li {
            margin-bottom: 6px;
        }

        .sidebar>ul>li>.submenu>li>.menu-group,
        .sidebar>ul>li>.submenu>li>a {
            display: block;
            padding: 12px 20px;
            font-size: 15px;
            font-weight: 400;
            color: #2D3748;
            transition: background 0.2s, color 0.2s;
            cursor: pointer;
            position: relative;
        }

        .sidebar>ul>li>.submenu>li>.menu-group:hover,
        .sidebar>ul>li>.submenu>li>a:hover {
            background: #EBF4FF;
            color: #4C51BF;
        }

        /* ปรับสไตล์ submenu ลึกกว่า 1 เลเยอร์ */
        .submenu li>.submenu {
            margin: 6px 0;
            padding-left: 44px;
            background: #FAFBFD;
            border-left: 3px solid #4C51BF;
            border-radius: 0 4px 4px 0;
        }

        .submenu li>.submenu>li {
            margin-bottom: 4px;
        }

        .submenu li>.submenu>li>.menu-group,
        .submenu li>.submenu>li>a {
            display: block;
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 400;
            color: #2D3748;
            transition: background 0.2s, color 0.2s;
            cursor: pointer;
            position: relative;
        }

        .submenu li>.submenu>li>.menu-group:hover,
        .submenu li>.submenu>li>a:hover {
            background: #E3E8FF;
            color: #5C6AC4;
        }

        li.open>.menu-group {
            background: #E3E8FF;
            color: #5C6AC4;
        }

        .content {
            margin-left: 270px;
            margin-top: 65px;
            padding: 36px 50px;
            min-height: calc(100vh - 65px);
            background: #F5F7FA;
        }

        /* Responsive */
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

        /* ซ่อน–แสดงเมนูย่อยตามการคลิก */
        .sidebar .submenu {
            display: none;
        }

        .sidebar li.open>.submenu {
            display: block;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <div class="navbar">
        <h1>ADMIN</h1>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <ul>
            <!-- === USER === -->
            <li>
                <div class="menu-group" role="button" aria-expanded="false" aria-controls="submenu-user"
                    tabindex="0">
                    <div class="text">
                        <!-- ลบ <span class="icon-menu"> และ <span class="caret ..."> ออกไป -->
                        User
                    </div>
                </div>
                <ul class="submenu" id="submenu-user" aria-hidden="true">
                    <li><a href="#" class="text">USER</a></li>
                </ul>
            </li>

            <!-- === HOME === -->
            <li>
                <div class="menu-group" role="button" aria-expanded="false" aria-controls="submenu-home"
                    tabindex="0">
                    <div class="text">
                        Home
                    </div>
                </div>
                <ul class="submenu" id="submenu-home" aria-hidden="true">
                    <li><a href="/admin/home" class="text">Home Banner</a></li>
                    <li><a href="/admin/homewelcome" class="text">Home Welcome</a></li>
                    <li><a href="/admin/homelng" class="text">Home About LNG</a></li>
                    <li><a href="/admin/homeservice" class="text">Home Our Service</a></li>
                    <li><a href="/admin/homepro" class="text">Home Procurement</a></li>
                </ul>
            </li>

            <!-- === ABOUT US === -->
            <li>
                <div class="menu-group" role="button" aria-expanded="false" aria-controls="submenu-about"
                    tabindex="0">
                    <div class="text">
                        About Us
                    </div>
                </div>
                <ul class="submenu" id="submenu-about" aria-hidden="true">
                    <!-- Company Profile (มี submenu ชั้น 2) -->
                    <li>
                        <div class="menu-group" role="button" aria-expanded="false" aria-controls="submenu-company"
                            tabindex="0">
                            <div class="text">Company Profile</div>
                        </div>
                        <ul class="submenu" id="submenu-company" aria-hidden="true">
                            <li><a href="/admin/aboutbanner" class="text">Banner</a></li>
                            <li><a href="/admin/company" class="text">Inform</a></li>
                            <li><a href="/admin/Vision" class="text">Vision</a></li>
                            <li><a href="/admin/abouttimeline" class="text">Timeline</a></li>
                            <li><a href="/admin/banner2" class="text">Inform</a></li>
                        </ul>
                    </li>

                    <!-- Board of Director (มี submenu ชั้น 2) -->
                    <li>
                        <div class="menu-group" role="button" aria-expanded="false" aria-controls="submenu-board"
                            tabindex="0">
                            <div class="text">Board of Director</div>
                        </div>
                        <ul class="submenu" id="submenu-board" aria-hidden="true">
                            <li><a href="/admin/bannerborad" class="text">Banner</a></li>
                            <li><a href="/admin/structure" class="text">Structure</a></li>
                            <li><a href="/admin/board" class="text">Committee</a></li>
                        </ul>
                    </li>

                    <!-- About LNG (มี submenu ชั้น 2) -->
                    <li>
                        <div class="menu-group" role="button" aria-expanded="false" aria-controls="submenu-aboutlng"
                            tabindex="0">
                            <div class="text">About LNG</div>
                        </div>
                        <ul class="submenu" id="submenu-aboutlng" aria-hidden="true">
                            <li><a href="/admin/aboutLNGbanner" class="text">Banner</a></li>
                            <li><a href="/admin/aboutinform" class="text">Inform</a></li>
                        </ul>
                    </li>

                    <!-- Benefit of LNG (ไม่มี submenu) -->
                    <li>
                        <div class="menu-group" role="button" aria-expanded="false" aria-controls="submenu-aboutlng"
                            tabindex="0">
                            <div class="text">Benefit of LNG</div>
                        </div>
                        <ul class="submenu" id="submenu-aboutlng" aria-hidden="true">
                            <li><a href="/admin/aboutbenefit" class="text">Banner</a></li>
                            <li><a href="/admin/contentbenefit" class="text">Inform</a></li>
                        </ul>
                    </li>
            </li>
        </ul>
        </li>

        <!-- === servie test === -->
        <li>
            <div class="menu-group" role="button" aria-expanded="false" aria-controls="submenu-about"
                tabindex="0">
                <div class="text">
                    Service
                </div>
            </div>
            <ul class="submenu" id="submenu-about" aria-hidden="true">
                <!-- Company Profile (มี submenu ชั้น 2) -->
                <li>
                    <div class="menu-group" role="button" aria-expanded="false" aria-controls="submenu-company"
                        tabindex="0">
                        <div class="text">*</div>
                    </div>
                    <ul class="submenu" id="submenu-company" aria-hidden="true">
                        <li><a href="/admin/aboutbanner" class="text">*</a></li>
                        <li><a href="/admin/company" class="text">*</a></li>
                        <li><a href="#" class="text">*</a></li>
                        <li><a href="/admin/abouttimeline" class="text">*</a></li>
                        <li><a href="#" class="text">*</a></li>
                    </ul>
                </li>

                <!-- Board of Director (มี submenu ชั้น 2) -->
                <li>
                    <div class="menu-group" role="button" aria-expanded="false" aria-controls="submenu-board"
                        tabindex="0">
                        <div class="text">*</div>
                    </div>
                    <ul class="submenu" id="submenu-board" aria-hidden="true">
                        <li><a href="#" class="text">*</a></li>
                        <li><a href="#" class="text">*</a></li>
                        <li><a href="#" class="text">*</a></li>
                    </ul>
                </li>

                <!-- About LNG (มี submenu ชั้น 2) -->
                <li>
                    <div class="menu-group" role="button" aria-expanded="false" aria-controls="submenu-aboutlng"
                        tabindex="0">
                        <div class="text">*</div>
                    </div>
                    <ul class="submenu" id="submenu-aboutlng" aria-hidden="true">
                        <li><a href="#" class="text">*</a></li>
                        <li><a href="#" class="text">*</a></li>
                    </ul>
                </li>

                <!-- Benefit of LNG (ไม่มี submenu) -->
                <li>
                    <div class="menu-group">
                        <div class="text">*</div>
                        <!-- ไม่มี caret เพราะไม่มีเมนูย่อย -->
                    </div>
                </li>
            </ul>
        </li>


        <!-- === procure test === -->
        <li>
            <div class="menu-group" role="button" aria-expanded="false" aria-controls="submenu-about"
                tabindex="0">
                <div class="text">
                    Procurement
                </div>
            </div>
            <ul class="submenu" id="submenu-about" aria-hidden="true">
                <!-- average price (มี submenu ชั้น 2) -->
                <li>
                    <div class="menu-group" role="button" aria-expanded="false" aria-controls="submenu-company"
                        tabindex="0">
                        <div class="text">average price</div>
                    </div>
                    <ul class="submenu" id="submenu-company" aria-hidden="true">
                        <li><a href="#" class="text">BANNER</a></li>
                        <li><a href="/admin/announcements" class="text">INFORM</a></li>
                    </ul>
                </li>

                <!-- Board of Director (มี submenu ชั้น 2) -->
                <li>
                    <div class="menu-group" role="button" aria-expanded="false" aria-controls="submenu-board"
                        tabindex="0">
                        <div class="text">procurement plan</div>
                    </div>
                    <ul class="submenu" id="submenu-board" aria-hidden="true">
                        <li><a href="#" class="text">BANNER</a></li>
                        <li><a href="#" class="text">INFORM</a></li>
        
                    </ul>
                </li>

                <!-- About LNG (มี submenu ชั้น 2) -->
                <li>
                    <div class="menu-group" role="button" aria-expanded="false" aria-controls="submenu-aboutlng"
                        tabindex="0">
                        <div class="text">ABOUT LNG</div>
                    </div>
                    <ul class="submenu" id="submenu-aboutlng" aria-hidden="true">
                        <li><a href="#" class="text">BANNER</a></li>
                        <li><a href="#" class="text">INFORM</a></li>
                    </ul>
                </li>


            </ul>
        </li>
        <!-- === News & Activities === -->
        <li>
            <div class="menu-group" role="button" aria-expanded="false" aria-controls="submenu-home"
                tabindex="0">
                <div class="text">
                    News & Activities
                </div>
            </div>
            <ul class="submenu" id="submenu-home" aria-hidden="true">
                <li><a href="" class="text">BANNER</a></li>
                <li><a href="" class="text">Inform</a></li>
            </ul>
        </li>


        <!-- === contract === -->
        <li>
            <div class="menu-group" role="button" aria-expanded="false" aria-controls="submenu-home"
                tabindex="0">
                <div class="text">
                    Contact
                </div>
            </div>
            <ul class="submenu" id="submenu-home" aria-hidden="true">
                <li><a href="/admin/home" class="text">Banner</a></li>
                <li><a href="/admin/homewelcome" class="text">Inform</a></li>
            
            </ul>
        </li>
        </ul>
    </div>



    <!-- Content Area -->
    <div class="content">
        @yield('content')
        @stack('scripts')
    </div>

    <!-- JavaScript Toggle Submenu -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // เลือกเฉพาะ menu-group ที่มี submenu ถัดลงมา
            const allMenuGroups = document.querySelectorAll('.sidebar .menu-group');
            allMenuGroups.forEach(function(menuGroup) {
                const parentLi = menuGroup.parentElement;
                const nextSubmenu = parentLi.querySelector(':scope > .submenu');
                // ถ้าไม่มี submenu ให้ข้าม
                if (!nextSubmenu) return;

                // ฟังก์ชันช่วยอัปเดต ARIA attributes
                function updateAria(isOpen) {
                    menuGroup.setAttribute('aria-expanded', isOpen);
                    nextSubmenu.setAttribute('aria-hidden', !isOpen);
                }

                // เริ่มต้น ค่า ARIA เป็น false
                updateAria(false);

                // เมื่อคลิก ให้ toggle คลาส open
                menuGroup.addEventListener('click', function(e) {
                    e.preventDefault();
                    parentLi.classList.toggle('open');
                    const isOpen = parentLi.classList.contains('open');
                    updateAria(isOpen);
                });

                // รองรับกดคีย์บอร์ด (Enter / Space)
                menuGroup.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        parentLi.classList.toggle('open');
                        const isOpen = parentLi.classList.contains('open');
                        updateAria(isOpen);
                    }
                });
            });
        });
    </script>
</body>

</html>
