<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer PNJ Luxury</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&display=swap"
    rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        footer{

            width:100%;

            background:#ffffff;

            border-top:1px solid #ececec;

            padding-top:55px;

            font-family:'Playfair Display', serif;

            color:#0b1f3a;

            margin-top:60px;
        }

        .footer-container{

            max-width:1300px;

            margin:auto;

            display:grid;

            grid-template-columns:
            1.2fr 1fr 1fr 1fr;

            gap:40px;

            padding:0 40px 45px;
        }

        .footer-logo img{

            width:190px;

            margin-bottom:20px;
        }

        .footer-desc{

            color:#555;

            line-height:1.8;

            font-size:15px;
        }

        .footer-title{

            font-size:19px;

            margin-bottom:22px;

            color:#c9a24e;

            font-weight:700;

            position:relative;
        }

        .footer-title::after{

            content:'';

            width:55px;

            height:2px;

            background:#c9a24e;

            position:absolute;

            left:0;

            bottom:-8px;
        }

        .footer-links a{

            display:block;

            text-decoration:none;

            color:#555;

            margin-bottom:12px;

            transition:0.3s ease;

            font-size:15px;
        }

        .footer-links a:hover{

            color:#c9a24e;

            transform:translateX(4px);
        }

        .footer-contact p{

            margin-bottom:12px;

            color:#555;

            line-height:1.7;

            font-size:15px;
        }

        .social-icons{

            display:flex;

            gap:12px;

            margin-top:20px;
        }

        .social-icons a{

            width:42px;

            height:42px;

            border-radius:50%;

            background:#f7f7f7;

            display:flex;

            align-items:center;

            justify-content:center;

            text-decoration:none;

            color:#0b1f3a;

            font-size:18px;

            transition:0.3s ease;

            border:1px solid #ececec;
        }

        .social-icons a:hover{

            background:#c9a24e;

            color:white;

            transform:translateY(-3px);
        }

        .footer-bottom{

            border-top:1px solid #ececec;

            padding:22px 20px;

            text-align:center;

            color:#666;

            font-size:14px;

            background:#fafafa;
        }

        .member-box{

            margin-top:18px;

            padding:16px;

            background:#fafafa;

            border-radius:12px;

            border:1px solid #ececec;
        }

        .member-box p{

            margin-bottom:10px;

            color:#555;
        }

        .hotline{

            color:#c9a24e;

            font-weight:700;
        }

        @media(max-width:1000px){

            .footer-container{

                grid-template-columns:
                1fr 1fr;
            }
        }

        @media(max-width:650px){

            .footer-container{

                grid-template-columns:1fr;

                padding:0 25px 40px;
            }
        }

    </style>

    <!-- ICON -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

</head>

<body>

<footer>

    <div class="footer-container">

        <!-- LOGO -->
        <div>

            <div class="footer-logo">
                <a href="index.php">
            
                </a>
            </div>

            <div class="footer-desc">
                PNJ Luxury Jewelry mang đến trải nghiệm trang sức cao cấp,
                tinh tế và hiện đại với phong cách sang trọng chuẩn luxury.
                Bộ sưu tập được lấy cảm hứng từ vẻ đẹp thanh lịch,
                quý phái và đẳng cấp vượt thời gian.
            </div>

            <div class="social-icons">

                <a href="#">
                    <i class="fab fa-facebook-f"></i>
                </a>

                <a href="#">
                    <i class="fab fa-instagram"></i>
                </a>

                <a href="#">
                    <i class="fab fa-youtube"></i>
                </a>

                <a href="#">
                    <i class="fab fa-tiktok"></i>
                </a>

            </div>

        </div>

        <!-- THÔNG TIN -->
        <div>

            <div class="footer-title">
                Thông Tin PNJ
            </div>

            <div class="footer-links">

                <a href="#">Giới thiệu PNJ</a>
                <a href="#">Hệ thống cửa hàng</a>
                <a href="#">Chính sách đổi trả</a>
                <a href="#">Chính sách bảo hành</a>
                <a href="#">Hướng dẫn mua hàng</a>
                <a href="#">Hướng dẫn thanh toán</a>
                <a href="#">Điều khoản sử dụng</a>
                <a href="#">Chính sách bảo mật</a>

            </div>

        </div>

        <!-- CỬA HÀNG -->
        <div>

            <div class="footer-title">
                Hệ Thống Cửa Hàng
            </div>

            <div class="footer-contact">

                <p>
                    <strong>PNJ Hà Nội:</strong><br>
                    209 Trần Duy Hưng, Cầu Giấy, Hà Nội
                </p>

                <p>
                    <strong>PNJ Times City:</strong><br>
                    458 Minh Khai, Hai Bà Trưng, Hà Nội
                </p>

                <p>
                    <strong>PNJ Vincom Royal City:</strong><br>
                    72A Nguyễn Trãi, Thanh Xuân, Hà Nội
                </p>

                <p>
                    <strong>PNJ Hồ Chí Minh:</strong><br>
                    170E Phan Đăng Lưu, Phú Nhuận, TP.HCM
                </p>

                <p>
                    <strong>Giờ hoạt động:</strong><br>
                    08:00 - 22:00 mỗi ngày
                </p>

            </div>

        </div>

        <!-- LIÊN HỆ -->
        <div>

            <div class="footer-title">
                Liên Hệ
            </div>

            <div class="footer-contact">

                <p>
                    Hotline CSKH:
                    <span class="hotline">
                        0987724041
                    </span>
                </p>

                <p>
                    Hotline Hỗ Trợ:
                    <span class="hotline">
                        0982771055
                    </span>
                </p>

                <p>
                    Email:
                    support@pnjluxury.vn
                </p>

                <p>
                    Facebook:<br>
                    facebook.com/PNJ.COM.VN
                </p>

                <p>
                    Instagram:<br>
                    instagram.com/pnj_jewelry
                </p>

                <p>
                    TikTok:<br>
                    tiktok.com/@pnj_official
                </p>

            </div>

            <div class="member-box">

                <p>
                    <strong>Thành viên dự án:</strong>
                </p>

                <p>________________</p>

            </div>

        </div>

    </div>

    <!-- COPYRIGHT -->
    <div class="footer-bottom">

        © 2025 PNJ Luxury Jewelry.
        All Rights Reserved | Luxury Style.

    </div>

</footer>

</body>
</html>