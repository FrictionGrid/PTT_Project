<!doctype html>
<html>

<head>
    @include('Layer.header')

</head>

<body>
    @include('Layer.menu')

    <section class="container-fluid">
        <div class="row">
            <div class="col-12 wrap-bannerinside">
                <figure><img src="images/banner-service.jpg" alt=""></figure>
                <hgroup>
                    <h1 class="wow fadeInDown">Services</h1>
                    <ul class="breadcrumb wow fadeInDown">
                        <li><a href="index.php">Home</a></li>
                        <li><span>|</span></li>
                        <li><a>Services</a></li>
                    </ul>
                </hgroup>
            </div>
        </div>
    </section>

    <section class="container">
        <div class="row">
            <div class="col-12">
                <div class="wrap-service wow fadeInDown">
                    <div class="txt-topic">Service</div>
                    <div class="content-editor wow fadeInDown">
                        <p>
                            PE LNG Company Limited has been opened to third parties. which is a licensee or other energy
                            industry operators able to use or connect to natural gas transmission systems and LNG
                            stations (Third Party Access) according to the policy of the Energy Regulatory Commission to
                            provide opportunities for new natural gas suppliers and wholesalers or shippers to fully
                            utilize the natural gas infrastructure. It is considered an important turning point in the
                            Thai energy business. which will create justice and promote competition according to market
                            mechanisms
                        </p>
                        <p><img src="images/service05-2.png" alt=""></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container-fluid">
        <div class="row">
            <div class="col-12 photo-fullpage wow fadeInDown">
                <img src="images/service01.jpg" alt="">
            </div>
        </div>
    </section>

    <section class="container">
        <div class="row wrap-service-bottom">
            <div class="col-12 col-lg-7 wow fadeInDown">
                <div class="service-photo-left">
                    <img src="images/service02.jpg" alt="">
                    <p>FIGURE 2. OPERATION OF LNG RECEIVING TERMINAL</p>
                </div>
            </div>
            <div class="col-12 col-lg-5">
                <div class="content-editor wow fadeInDown">
                    <p>
                        PE LNG's business operations cover LNG receiving services for docking, loading and unloading LNG
                        from ships into LNG storage tanks, and then pumping LNG from tanks to be processed. change from
                        liquid state Return to gas by using seawater to increase the temperature, after which the gas
                        will be delivered to the gas pipeline system. and sold to consumers next order
                    </p>
                </div>
            </div>
        </div>
    </section>

    @include('Layer.footer')

</body>

</html>
