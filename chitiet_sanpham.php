<?php
include 'head.php';

// Kiểm tra session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Kết nối database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pnj";

$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy ID sản phẩm
$tbl_sanpham_id = $_GET['tbl_sanpham_id'] ?? null;

if ($tbl_sanpham_id) {

    $sql = "SELECT 
                sanpham_ten,
                sanpham_gia,
                sanpham_soluong,
                images,
                chitiet
            FROM tbl_sanpham
            WHERE tbl_sanpham_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $tbl_sanpham_id);
    $stmt->execute();

    $stmt->bind_result(
        $sanpham_ten,
        $sanpham_gia,
        $sanpham_soluong,
        $images,
        $chitiet
    );

    $stmt->fetch();
    $stmt->close();

} else {

    echo "
    <div style='
        text-align:center;
        margin-top:100px;
        font-size:22px;
        color:#0D1B2A;
        font-family:Segoe UI;
    '>
        Không tìm thấy sản phẩm.
    </div>";

    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Chi Tiết Sản Phẩm</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#F8FAFC;
    font-family:'Segoe UI',sans-serif;
    color:#1B263B;
}

/* ===== WRAPPER ===== */

.product-wrapper{
    width:92%;
    max-width:1200px;
    margin:60px auto;
}

/* ===== CARD ===== */

.product-card{
    background:white;
    border-radius:30px;
    overflow:hidden;
    display:flex;
    flex-wrap:wrap;
    box-shadow:0 10px 35px rgba(0,0,0,0.08);
}

/* ===== IMAGE ===== */

.product-image-box{
    flex:1;
    min-width:350px;
    background:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:40px;
    position:relative;
}

.product-image-box::before{
    content:"";
    position:absolute;
    width:320px;
    height:320px;
    background:linear-gradient(135deg,#F7E7CE,#E8D3A9);
    border-radius:50%;
    opacity:0.3;
}

.product-image{
    width:100%;
    max-width:430px;
    position:relative;
    z-index:2;
    transition:0.4s;
    filter:drop-shadow(0 12px 25px rgba(0,0,0,0.12));
}

.product-image:hover{
    transform:scale(1.05);
}

/* ===== INFO ===== */

.product-info{
    flex:1;
    min-width:350px;
    padding:55px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

/* ===== BRAND ===== */

.brand{
    color:#C8A96B;
    font-size:14px;
    letter-spacing:4px;
    margin-bottom:15px;
    text-transform:uppercase;
    font-weight:bold;
}

/* ===== NAME ===== */

.product-name{
    font-family:'Playfair Display',serif;
    font-size:42px;
    line-height:1.2;
    color:#0D1B2A;
    margin-bottom:20px;
}

/* ===== PRICE ===== */

.product-price{
    font-size:34px;
    color:#C8A96B;
    font-weight:700;
    margin-bottom:20px;
}

/* ===== STOCK ===== */

.product-stock{
    display:inline-block;
    background:#F4F7FB;
    color:#0D1B2A;
    padding:10px 18px;
    border-radius:30px;
    font-size:15px;
    margin-bottom:25px;
    width:fit-content;
}

/* ===== DESCRIPTION ===== */

.product-description{
    font-size:17px;
    line-height:1.9;
    color:#555;
    margin-bottom:35px;
    font-family:'Times New Roman',serif;
}

/* ===== FORM ===== */

.cart-form{
    display:flex;
    flex-wrap:wrap;
    align-items:center;
    gap:18px;
}

/* ===== INPUT ===== */

.quantity-box{
    display:flex;
    align-items:center;
    gap:12px;
}

.quantity-label{
    font-weight:600;
    color:#0D1B2A;
}

.quantity-input{
    width:90px;
    height:48px;
    border-radius:12px;
    border:2px solid #E2E8F0;
    text-align:center;
    font-size:16px;
    outline:none;
    transition:0.3s;
}

.quantity-input:focus{
    border-color:#C8A96B;
}

/* ===== BUTTON ===== */

.add-to-cart{
    background:linear-gradient(135deg,#0D1B2A,#1B263B);
    color:white;
    border:none;
    padding:15px 30px;
    border-radius:14px;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:0.35s;
    box-shadow:0 8px 18px rgba(13,27,42,0.18);
}

.add-to-cart:hover{
    background:linear-gradient(135deg,#C8A96B,#E5C07B);
    color:#0D1B2A;
    transform:translateY(-3px);
}

/* ===== ALERT ===== */

.login-alert{
    margin-top:20px;
    background:#FFF8E8;
    border-left:5px solid #C8A96B;
    padding:16px;
    border-radius:12px;
    color:#0D1B2A;
    font-weight:500;
}

/* ===== RESPONSIVE ===== */

@media(max-width:900px){

    .product-card{
        flex-direction:column;
    }

    .product-info{
        padding:35px;
    }

    .product-name{
        font-size:32px;
    }

    .product-price{
        font-size:28px;
    }

}

</style>

</head>

<body>

<div class="product-wrapper">

    <div class="product-card">

        <!-- IMAGE -->
        <div class="product-image-box">

            <img
                src="<?php echo $images; ?>"
                alt="<?php echo $sanpham_ten; ?>"
                class="product-image"
            >

        </div>

        <!-- INFO -->
        <div class="product-info">

            <div class="brand">
                PNJ LUXURY COLLECTION
            </div>

            <div class="product-name">
                <?php echo $sanpham_ten; ?>
            </div>

            <div class="product-price">
                <?php echo number_format($sanpham_gia, 0, ',', '.'); ?> VNĐ
            </div>

            <div class="product-stock">
                Còn lại <?php echo $sanpham_soluong; ?> sản phẩm
            </div>

            <div class="product-description">
                <?php echo nl2br($chitiet); ?>
            </div>

            <!-- Nếu đã đăng nhập -->
            <?php if (isset($_SESSION['tendangnhap'])): ?>

                <form method="POST"
                      action="add_to_cart.php"
                      class="cart-form">

                    <div class="quantity-box">

                        <div class="quantity-label">
                            Số lượng
                        </div>

                        <input
                            type="number"
                            name="quantity"
                            value="1"
                            min="1"
                            max="<?php echo $sanpham_soluong; ?>"
                            class="quantity-input"
                        >

                    </div>

                    <input
                        type="hidden"
                        name="tbl_sanpham_id"
                        value="<?php echo $tbl_sanpham_id; ?>"
                    >

                    <button type="submit" class="add-to-cart">
                        Thêm vào giỏ hàng
                    </button>

                </form>

            <?php else: ?>

                <div class="login-alert">
                    Bạn cần đăng nhập để thêm sản phẩm vào giỏ hàng.
                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>

</html>

<?php
include 'footer.php';
?>