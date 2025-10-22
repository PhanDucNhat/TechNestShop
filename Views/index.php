<!doctype html>
<html class="no-js" lang="vi-vn">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>TechNest Shop</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- favicon -->
    <link rel="icon" type="image/x-icon" href="./public/img/logo.png">
    <!-- google fonts -->
    <link href='https://fonts.googleapis.com/css?family=Lato:400,900,700,300' rel='stylesheet' type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Bree+Serif' rel='stylesheet' type='text/css'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- bootstrap v3.3.6 css -->
    <link rel="stylesheet" href="public/css/bootstrap.min.css">
    <!-- animate css -->
    <link rel="stylesheet" href="public/css/animate.css">
    <!-- pe-icon-7-stroke -->
    <link rel="stylesheet" href="public/css/materialdesignicons.min.css">
    <!-- pe-icon-7-stroke -->
    <link rel="stylesheet" href="public/css/jquery.simpleLens.css">
    <!-- jquery-ui.min css -->
    <link rel="stylesheet" href="public/css/jquery-ui.min.css">
    <!-- meanmenu css -->
    <link rel="stylesheet" href="public/css/meanmenu.min.css">
    <!-- nivo.slider css -->
    <link rel="stylesheet" href="public/css/nivo-slider.css">
    <!-- owl.carousel css -->
    <link rel="stylesheet" href="public/css/owl.carousel.css">
    <!-- style css -->
    <link rel="stylesheet" href="public/style.css">
    <!-- responsive css -->
    <link rel="stylesheet" href="public/css/responsive.css">
    <!-- modernizr js -->
    <script src="public/js/vendor/modernizr-2.8.3.min.js"></script>
</head>

<body>
    <?php
    require_once("header_footer/header.php")
    ?>
    <?php
    require_once("dieuhuong.php")
    ?>
    <?php
    require_once("header_footer/footer.php")
    ?>

    <!-- jquery latest version -->
    <script src="public/js/vendor/jquery-1.12.3.min.js"></script>
    <!-- bootstrap js -->
    <script src="public/js/bootstrap.min.js"></script>
    <!-- owl.carousel js -->
    <script src="public/js/owl.carousel.min.js"></script>
    <!-- meanmenu js -->
    <script src="public/js/jquery.meanmenu.js"></script>
    <!-- countdown JS -->
    <script src="public/js/countdown.js"></script>
    <!-- nivo.slider JS -->
    <script src="public/js/jquery.nivo.slider.pack.js"></script>
    <!-- simpleLens JS -->
    <script src="public/js/jquery.simpleLens.min.js"></script>
    <!-- jquery-ui js -->
    <script src="public/js/jquery-ui.min.js"></script>
    <!-- load-more js -->
    <script src="public/js/load-more.js"></script>
    <!-- plugins js -->
    <script src="public/js/plugins.js"></script>
    <!-- main js -->
    <script src="public/js/main.js" defer></script>

    <div class="chatbot-container" id="chatbot">
        <div class="chat-header">
            <div class="chat-name">
                <img src="./public/img/chatbot.png" alt="chatbot">
                <div class="chat-advise">
                    <h5>TECHNEST BOT</h5>
                    <p>Sẵn lòng giải đáp mọi thắc mắc</p>
                </div>
            </div>
            <button id="closeChat"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="chat-body" id="chatBody">
            <div class="bot-message">TECHNEST xin kính chào! Cảm ơn anh/chị đã liên hệ tới TECHNEST. Thời gian hỗ trợ, tư vấn, trả lời từ 8h-24h hàng ngày. Hãy gửi cho chúng tôi mọi câu hỏi của quý anh/chị. Trân trọng!</div>
            <div class="bot-buttons">
                <button>Tư vấn bán hàng</button>
                <button>Hỗ trợ kỹ thuật</button>
                <button>Tra cứu giao hàng/Hỗ trợ khác</button>
            </div>
        </div>
        <div class="chat-footer">
            <input type="text" id="userInput" placeholder="Nhập nội dung ..." autocomplete="off"/>
            <button id="sendBtn"><i class="fa-solid fa-paper-plane"></i></button>
        </div>
    </div>
    <button class="chat-toggle-btn" id="chatToggle"><i class="fa-solid fa-headset"></i></button>
</body>
</html>