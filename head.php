<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// USER LOGIN
if (isset($_SESSION['tendangnhap'])) {
    $user_info = $_SESSION['tendangnhap'];
} else {
    $user_info = null;
}

// DATABASE
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pnj";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// DANH MỤC
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['danhmuc_sanpham'])) {
    $_SESSION['danhmuc_sanpham_id'] = $_POST['danhmuc_sanpham'];
}

$danhmuc_sanpham_id = $_SESSION['danhmuc_sanpham_id'] ?? null;

$sql_danhmuc_sanpham = mysqli_query(
    $conn,
    'SELECT * FROM danhmuc_sanpham ORDER BY danhmuc_sanpham_id DESC'
);

?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

    <!-- ICON -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

    <style>

@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Playfair Display', serif;
}

html{
    scroll-behavior:smooth;
}

body{
    background:#ffffff;
    color:#0b1f3a;
    overflow-x:hidden;
}

/* ===== TOP HEADER ===== */

.top-header{

    width:100%;

    background:
    linear-gradient(
        90deg,
        #081b33,
        #10284b,
        #081b33
    );

    color:white;

    padding:12px 0;

    position:relative;

    overflow:hidden;
}

/* GOLD LIGHT EFFECT */

.top-header::before{

    content:'';

    position:absolute;

    width:420px;
    height:420px;

    background:
    radial-gradient(
        rgba(201,162,78,0.22),
        transparent 70%
    );

    top:-160px;
    left:-120px;

    animation:glowMove 9s linear infinite;
}

@keyframes glowMove{

    0%{
        transform:translateX(0px);
    }

    50%{
        transform:translateX(380px);
    }

    100%{
        transform:translateX(0px);
    }
}

.top-header-container{

    max-width:1400px;

    margin:auto;

    display:flex;

    justify-content:space-between;

    align-items:center;

    padding:0 40px;

    position:relative;

    z-index:2;
}

.top-left{

    font-size:14px;

    letter-spacing:1.5px;

    color:#f4ddb0;

    font-weight:500;
}

.top-right{

    display:flex;

    gap:24px;

    align-items:center;

    font-size:14px;

    color:#fff;
}

.top-right div{

    display:flex;

    align-items:center;

    gap:8px;
}

.top-right i{

    color:#c9a24e;
}

/* ===== MAIN HEADER ===== */

.main-header{

    width:100%;

    background:#ffffff;

    position:sticky;

    top:0;

    z-index:999;

    box-shadow:
    0 4px 20px rgba(0,0,0,0.06);
}

.main-header-container{

    max-width:1400px;

    margin:auto;

    display:flex;

    justify-content:space-between;

    align-items:center;

    padding:18px 40px;

    gap:25px;
}

/* ===== LOGO ===== */

.logo-section{

    display:flex;

    align-items:center;

    gap:16px;

    flex-shrink:0;
}

.logo-section img{

    width:135px;

    transition:0.35s ease;
}

.logo-section img:hover{

    transform:scale(1.05);
}

.logo-text{

    display:flex;

    flex-direction:column;
}

.logo-title{

    font-size:34px;

    color:#0b1f3a;

    font-weight:700;

    letter-spacing:2px;

    line-height:1;
}

.logo-sub{

    font-size:12px;

    color:#c9a24e;

    letter-spacing:4px;

    margin-top:6px;

    font-weight:600;
}

/* ===== NAVBAR ===== */

.navbar{

    display:flex;

    align-items:center;

    gap:28px;

    flex-wrap:wrap;
}

.navbar a{

    text-decoration:none;

    color:#0b1f3a;

    font-size:16px;

    font-weight:600;

    position:relative;

    transition:0.3s ease;

    padding-bottom:5px;
}

.navbar a::after{

    content:'';

    position:absolute;

    left:0;
    bottom:0;

    width:0;

    height:2px;

    background:#c9a24e;

    transition:0.3s ease;
}

.navbar a:hover{

    color:#c9a24e;
}

.navbar a:hover::after{

    width:100%;
}

/* ===== SELECT ===== */

.navbar form{

    margin:0;
}

.navbar select{

    border:none;

    outline:none;

    background:transparent;

    color:#0b1f3a;

    font-size:16px;

    font-weight:600;

    cursor:pointer;

    padding-bottom:5px;

    transition:0.3s ease;
}

.navbar select:hover{

    color:#c9a24e;
}

/* ===== SEARCH ===== */

.search-form{

    display:flex;

    align-items:center;

    gap:10px;

    flex-shrink:0;
}

.search-input{

    width:280px;

    height:48px;

    border-radius:40px;

    border:1px solid #ddd;

    padding:0 22px;

    outline:none;

    font-size:15px;

    background:#fafafa;

    transition:0.35s ease;
}

.search-input:focus{

    border-color:#c9a24e;

    background:#fff;

    box-shadow:
    0 0 0 4px rgba(201,162,78,0.12);
}

.search-input::placeholder{

    color:#999;
}

.search-btn{

    width:48px;

    height:48px;

    border:none;

    border-radius:50%;

    background:
    linear-gradient(
        135deg,
        #c9a24e,
        #e5c57a
    );

    color:#0b1f3a;

    cursor:pointer;

    font-size:16px;

    transition:0.35s ease;

    display:flex;

    align-items:center;

    justify-content:center;

    box-shadow:
    0 6px 16px rgba(201,162,78,0.25);
}

.search-btn:hover{

    transform:translateY(-2px) scale(1.05);

    background:
    linear-gradient(
        135deg,
        #b89343,
        #f0d38d
    );
}

/* ===== GLOBAL FORM ===== */

button,
input,
select,
textarea{

    font-family:'Playfair Display', serif;
}

/* ===== RESPONSIVE ===== */

@media(max-width:1200px){

    .main-header-container{

        flex-direction:column;

        gap:22px;
    }

    .navbar{

        justify-content:center;
    }

    .search-form{

        width:100%;

        justify-content:center;
    }
}

@media(max-width:768px){

    .top-header-container{

        flex-direction:column;

        gap:10px;

        text-align:center;
    }

    .main-header-container{

        padding:18px 20px;
    }

    .logo-title{

        font-size:28px;
    }

    .navbar{

        gap:16px;
    }

    .navbar a,
    .navbar select{

        font-size:15px;
    }

    .search-input{

        width:100%;
    }

    .search-form{

        width:100%;
    }
}

</style>
</head>

<body>

<!-- ===== TOP HEADER ===== -->

<div class="top-header">

    <div class="top-header-container">

        <div class="top-left">
            PNJ LUXURY JEWELRY • ELEGANCE & PREMIUM STYLE
        </div>

        <div class="top-right">

            <div>
                <i class="fa-solid fa-phone"></i>
                0987724041
            </div>

            <div>
                <i class="fa-solid fa-envelope"></i>
                support@pnjluxury.vn
            </div>

            <div>
                <i class="fa-solid fa-clock"></i>
                08:00 - 22:00
            </div>

        </div>

    </div>

</div>

<!-- ===== MAIN HEADER ===== -->

<header class="main-header">

    <div class="main-header-container">

        <!-- LOGO -->

        <div class="logo-section">

            <a href="index.php">

            </a>

            <div class="logo-text">

                <div class="logo-title">
                    PNJ LUXURY
                </div>

                <div class="logo-sub">
                    JEWELRY COLLECTION
                </div>

            </div>

        </div>

        <!-- NAV -->

        <nav class="navbar">

            <a href="index.php">
                Trang Chủ
            </a>

            <!-- DANH MỤC -->

            <form method="POST">

                <select
                name="danhmuc_sanpham"
                onchange="this.form.submit()">

                    <option value="">
                        Danh mục
                    </option>

                    <?php
                    while ($row_danhmuc_sanpham = mysqli_fetch_array($sql_danhmuc_sanpham)) {

                        $selected =
                        ($danhmuc_sanpham_id ==
                        $row_danhmuc_sanpham['danhmuc_sanpham_id'])
                        ? 'selected'
                        : '';
                    ?>

                    <option
                    value="<?php echo $row_danhmuc_sanpham['danhmuc_sanpham_id']; ?>"
                    <?php echo $selected; ?>>

                        <?php echo $row_danhmuc_sanpham['ten']; ?>

                    </option>

                    <?php } ?>

                </select>

            </form>

            <a href="list_sanpham.php">
                Sản phẩm
            </a>

            <a href="view_cart.php">
                Giỏ hàng
            </a>

            <a href="Lienhe.php">
                Liên hệ
            </a>

            <?php if ($user_info): ?>

                <a href="infor.php">
                    <?php echo htmlspecialchars($user_info); ?>
                </a>

                <a href="logout.php">
                    Đăng xuất
                </a>

            <?php else: ?>

                <a href="nguoidung.php">
                    Đăng nhập
                </a>

                <a href="dangki.php">
                    Đăng ký
                </a>

            <?php endif; ?>

        </nav>

        <!-- SEARCH -->

        <form
        action="list_sanpham.php"
        method="POST"
        class="search-form">

            <input
            type="text"
            name="query"
            placeholder="Tìm kiếm trang sức luxury..."
            class="search-input"
            required>

            <button type="submit" class="search-btn">

                <i class="fa-solid fa-magnifying-glass"></i>

            </button>

        </form>

    </div>

</header>

</body>
</html>