<!-- Navbar 1 -->
<div class="wrap_menu">
    <div class="topbar-menu">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-4">
                    <div class="text-size-wrapper">
                        <!-- java script help size text function -->
                        <div class="text-size-title">{{ __('message.size_text') }}:</div>
                        <button class="text-size-btn text-size-s">A</button>
                        <button class="text-size-btn text-size-m">A</button>
                        <button class="text-size-btn text-size-l">A</button>
                    </div>
                </div>
                @php
                   $locale = app()->getLocale();
                    $Branch = \App\Models\contact::take(2)->get();
                    $first = $Branch[0];
                    $last = $Branch[1];

                    if ($first) {
                        if ($locale === 'th') {
                            $detail1 = $first->name_TH;
                        } elseif ($locale === 'en') {
                            $detail1 = $first->name_EN;
                        }
                    } else {
                        $detail1 = null;
                    }

                    if ($last) {
                        if ($locale === 'th') {
                            $detail2 = $last->name_TH;
                        } elseif ($locale === 'en') {
                            $detail2 = $last->name_EN;
                        }
                    } else {
                        $detail2 = null;
                    }
                    $phoneone = $first->phone;
         $phonetwo = $last->phone;

                @endphp

                <div class="col-12 col-md-8 text-end">
                    <div class="top-tel"><img src="images/icon-tel-white.svg" alt=""> {{ $detail2 }} :{{ $phonetwo}}
                        <span>|</span> {{ $detail1 }} : {{ $phoneone}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navbar 2 -->
    <div class="container">
        <div class="row">
            <div class="col-5 col-md-3 col-lg-2 col-xl-3">
                <a href="index.php">
                    <div class="logo"><img src="images/logo.svg" class="svg" alt=""></div>
                </a>
            </div>
            <div class="col-7 col-md-9 col-lg-10 col-xl-9 wrap-mainmenu">

                <div class="mainmenu">
                    <ul>
                        <li class="logo_menuopen">
                            <div class="close_menu"><img src="images/icon-close.svg" alt=""></div>
                        </li>

                        <!-- Lang help to Translate like Javascript -->
                        <li><a href="home"> {{ __('message.home') }}</a></li>
                        <li class="hassubmenu_white hassub"><a>{{ __('message.about_us') }}</a>
                            <div class="menu_onesub submenu_white submenu">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-12 col-lg-4 hide-descmenu">
                                            <div class="topic-menu">About Us</div>
                                            <div class="detail-menu">
                                                World class and competitive service provider excellence in LNG Terminal
                                                value chain enabling sustainable engagement with stakeholders.
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-4">
                                            <ul>
                                                <li><a href="company">Company Profile</a></li>
                                                <li><a href="board-directors.php">Board of Directors</a></li>
                                                <li><a href="about-lng.php">About LNG</a></li>
                                                <li><a href="LNG-Identity.php">LNG Identity</a></li>
                                                <li><a href="benenfit-LNG.php">Benenfit LNG</a></li>
                                            </ul>
                                        </div>
                                        <div class="col-12 col-lg-4">
                                            <figure><img src="images/photo-menu-aboutus.jpg" alt=""></figure>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="hassubmenu_white hassub"><a>{{ __('message.services') }}</a>
                            <div class="menu_onesub submenu_white submenu">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-12 col-lg-4 hide-descmenu">
                                            <div class="topic-menu">Our Service</div>
                                            <div class="detail-menu">
                                                PE LNG, an international liquefied natural gas receiving and
                                                distribution station service provider ready to join in building energy
                                                security for the country
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-4">
                                            <ul>
                                                <li><a href="service">Service</a></li>
                                                <li><a href="services-fees.php">Service Fees</a></li>
                                                <li><a href="services-existing-capacity.php">Service Request Information
                                                        <br><span>(Existing Capacity)</span></a></li>
                                                <li><a href="services-Operational-Information.php">Operational
                                                        Information</a></li>
                                            </ul>
                                        </div>
                                        <div class="col-12 col-lg-4">
                                            <ul>
                                                <li><a href="services-TPAcode.php">TPA Code</a></li>
                                                <li><a href="services-capabilities.php">Service Capabilities</a></li>
                                                <li><a href="services-capacity-expanded.php">Service Request Information
                                                        <br><span>(When Capacity is Expanded)</span></a></li>
                                                <li><a href="services-type.php">Type of Service</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="hassubmenu_white hassub"><a>{{ __('message.procurement') }}</a>
                            <div class="menu_onesub submenu_white submenu">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-12 col-lg-4 hide-descmenu">
                                            <div class="topic-menu">Procurement</div>
                                            <div class="detail-menu">
                                                โอกาสทางธุรกิจ PE LNG เปิดกว้างให้คุณเข้ามาพัฒนา และขยายตัวทางธุรกิจ
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-4">
                                            <ul>
                                                <li><a href="pro">ประกาศราคากลาง</a></li>
                                                <li><a href="pro">ประกาศแผนการจัดซื้อจัดจ้าง</a></li>
                                                <li><a href="pro">ประกาศที่เกี่ยวข้องกับงานจัดซื้อจัดจ้าง</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="col-12 col-lg-4">
                                            <figure><img src="images/photo-menu-aboutus.jpg" alt=""></figure>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </li>

                        <li class="menu-mb"><a href="news.php">News & Activities</a></li>
                        <li class="menu-mb"><a href="contract.php">Contact Us</a></li>
                        <li class="menu-mb"><a href="whistleblowing.php">Whistleblowing</a></li>

                    </ul>
                </div>
                <a href="contract" class="menu-contact"><img src="images/icon-mail.svg" alt="">
                    {{ __('message.contact') }}</a>
                <div class="swlang">

                    <!-- Translate button -->
                    <!-- ไปอ่านค่าตาม defult ใน config -> app เเละ เก็บในตัวเเปร local -->
                    @php
                        $locale = app()->getLocale();
                    @endphp

                    {{-- ปุ่มหลักโชว์ธงและภาษาปัจจุบัน --}}
                    <div class="swlang_btn">
                        @if ($locale == 'th')
                            <img src="/images/flag-th.svg"> Th
                        @elseif ($locale == 'en')
                            <img src="/images/flag-en.svg"> En
                        @else
                            <img src="/images/flag-en.svg"> En
                        @endif
                    </div>
                    {{-- กดเเล้วเปลี่ยนค่า $locale เเละ กลับมาเดิมดดยเปลี่ยนเเล้ว --}}
                    <ul>
                        <li class="selected"><a
                                href="{{ route('set-locale', ['lang' => 'th', 'back' => url()->current()]) }}">
                                <img src="/images/flag-th.svg">TH</li>
                        <li><a href="{{ route('set-locale', ['lang' => 'en', 'back' => url()->current()]) }}">
                                <img src="/images/flag-en.svg">EN</li>
                    </ul>

                </div>
                <div class="wrap_btn_menu">
                    <div class="btn_menu"><img src="images/icon-menu.svg" alt=""></div>
                </div>

                <div class="mm_overlay"></div>
            </div>
        </div>
    </div>
</div>

</div>

<div class="desktop-overlay"></div>
