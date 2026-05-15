<?php
// Chèn phần header
include 'head.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['tendangnhap'])) {
    echo "
    <div style='
        text-align:center;
        margin-top:100px;
        font-family:Segoe UI;
        color:#0D1B2A;
    '>
        <h2>Bạn cần đăng nhập để thanh toán.</h2>
        <a href='login.php'
           style='
                background:#C8A96B;
                color:white;
                padding:12px 25px;
                border-radius:10px;
                text-decoration:none;
                font-weight:bold;
           '>
           Đăng nhập ngay
        </a>
    </div>";
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pnj";

// Kết nối database
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy giỏ hàng
$tendangnhap = $_SESSION['tendangnhap'];

$sql = "SELECT tbl_sanpham_id, soluong, sanpham_ten, sanpham_gia 
        FROM gio_hang 
        WHERE tendangnhap = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $tendangnhap);
$stmt->execute();

$result = $stmt->get_result();

$totalPrice = 0;
$hoa_don_id = 0;

// Thanh toán
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['payment_method'])) {

    $payment_method = $_POST['payment_method'];

    $hasError = false;
    $errorMessage = "";

    // Kiểm tra tồn kho
    while ($row = $result->fetch_assoc()) {

        $tbl_sanpham_id = $row['tbl_sanpham_id'];
        $soluong = $row['soluong'];

        $sqlCheck = "SELECT sanpham_soluong 
                     FROM tbl_sanpham 
                     WHERE tbl_sanpham_id = ?";

        $stmtCheck = $conn->prepare($sqlCheck);
        $stmtCheck->bind_param("i", $tbl_sanpham_id);
        $stmtCheck->execute();
        $stmtCheck->bind_result($sanpham_soluong);
        $stmtCheck->fetch();
        $stmtCheck->close();

        if ($sanpham_soluong < $soluong) {

            $hasError = true;

            $errorMessage .= "
            <div class='error-box'>
                Sản phẩm <b>" . $row['sanpham_ten'] . "</b> không đủ số lượng trong kho.
            </div>";
        }
    }

    // Nếu lỗi
    if ($hasError) {

        echo "
        <div class='error-container'>
            $errorMessage
        </div>";

    } else {

        // Tạo hóa đơn
        $insertInvoice = "INSERT INTO hoadon (tendangnhap) VALUES (?)";

        $stmtInvoice = $conn->prepare($insertInvoice);
        $stmtInvoice->bind_param("s", $tendangnhap);
        $stmtInvoice->execute();

        $hoa_don_id = $conn->insert_id;

        // Reset result
        $result->data_seek(0);

        // Lưu chi tiết hóa đơn
        while ($row = $result->fetch_assoc()) {

            $tbl_sanpham_id = $row['tbl_sanpham_id'];
            $soluong = $row['soluong'];
            $sanpham_ten = $row['sanpham_ten'];
            $sanpham_gia = $row['sanpham_gia'];

            $tong_tien = $soluong * $sanpham_gia;

            // Thêm chi tiết hóa đơn
            $insertDetail = "INSERT INTO chitiet_hd
            (
                Hoa_don_id,
                tendangnhap,
                tbl_sanpham_id,
                soluong,
                tong_tien,
                sanpham_ten,
                sanpham_gia
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)";

            $stmtDetail = $conn->prepare($insertDetail);

            $stmtDetail->bind_param(
                "isiiisi",
                $hoa_don_id,
                $tendangnhap,
                $tbl_sanpham_id,
                $soluong,
                $tong_tien,
                $sanpham_ten,
                $sanpham_gia
            );

            $stmtDetail->execute();

            // Lấy tồn kho hiện tại
            $sqlStock = "SELECT sanpham_soluong
                         FROM tbl_sanpham
                         WHERE tbl_sanpham_id = ?";

            $stmtStock = $conn->prepare($sqlStock);
            $stmtStock->bind_param("i", $tbl_sanpham_id);
            $stmtStock->execute();
            $stmtStock->bind_result($currentStock);
            $stmtStock->fetch();
            $stmtStock->close();

            // Trừ tồn kho
            $newQuantity = $currentStock - $soluong;

            $updateProduct = "UPDATE tbl_sanpham
                              SET sanpham_soluong = ?
                              WHERE tbl_sanpham_id = ?";

            $stmtUpdate = $conn->prepare($updateProduct);
            $stmtUpdate->bind_param("ii", $newQuantity, $tbl_sanpham_id);
            $stmtUpdate->execute();
        }

        // Xóa giỏ hàng
        $deleteCart = "DELETE FROM gio_hang WHERE tendangnhap = ?";

        $stmtDelete = $conn->prepare($deleteCart);
        $stmtDelete->bind_param("s", $tendangnhap);
        $stmtDelete->execute();

        ?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Xác nhận thanh toán</title>

<style>

body{
    margin:0;
    padding:0;
    font-family:'Segoe UI',sans-serif;
    background:#F8FAFC;
}

/* ===== SUCCESS BOX ===== */

.success-container{
    width:90%;
    max-width:650px;
    margin:80px auto;
    background:white;
    border-radius:25px;
    padding:50px;
    box-shadow:0 8px 30px rgba(0,0,0,0.08);
    text-align:center;
    border-top:6px solid #C8A96B;
}

.success-icon{
    width:90px;
    height:90px;
    margin:auto;
    border-radius:50%;
    background:#0D1B2A;
    color:white;
    font-size:42px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:25px;
}

.success-title{
    font-size:34px;
    font-weight:bold;
    color:#0D1B2A;
    margin-bottom:15px;
}

.order-id{
    font-size:20px;
    color:#555;
    margin-bottom:12px;
}

.payment-method{
    font-size:18px;
    color:#C8A96B;
    font-weight:600;
    margin-bottom:30px;
}

.qr-box{
    margin-top:30px;
}

.qr-box img{
    width:220px;
    height:220px;
    border-radius:18px;
    border:4px solid #C8A96B;
    padding:10px;
    background:white;
}

.qr-text{
    margin-bottom:15px;
    color:#0D1B2A;
    font-size:17px;
}

.shop-btn{
    display:inline-block;
    margin-top:35px;
    background:linear-gradient(135deg,#0D1B2A,#1B263B);
    color:white;
    text-decoration:none;
    padding:15px 35px;
    border-radius:14px;
    font-size:16px;
    font-weight:bold;
    transition:0.3s;
}

.shop-btn:hover{
    background:linear-gradient(135deg,#C8A96B,#E5C07B);
    transform:translateY(-2px);
}

/* ===== FORM ===== */

.checkout-container{
    width:90%;
    max-width:700px;
    margin:60px auto;
    background:white;
    border-radius:25px;
    padding:45px;
    box-shadow:0 8px 30px rgba(0,0,0,0.08);
}

.checkout-title{
    text-align:center;
    font-size:34px;
    color:#0D1B2A;
    margin-bottom:35px;
}

.payment-option{
    border:2px solid #EAEAEA;
    border-radius:16px;
    padding:18px 20px;
    margin-bottom:20px;
    transition:0.3s;
    cursor:pointer;
}

.payment-option:hover{
    border-color:#C8A96B;
    background:#FAF7F1;
}

.payment-option input{
    margin-right:10px;
    transform:scale(1.2);
}

.payment-option label{
    font-size:17px;
    color:#0D1B2A;
    cursor:pointer;
}

.confirm-btn{
    width:100%;
    background:linear-gradient(135deg,#0D1B2A,#1B263B);
    color:white;
    border:none;
    padding:16px;
    border-radius:15px;
    font-size:18px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.confirm-btn:hover{
    background:linear-gradient(135deg,#C8A96B,#E5C07B);
    transform:translateY(-2px);
}

/* ===== ERROR ===== */

.error-container{
    width:90%;
    max-width:700px;
    margin:30px auto;
}

.error-box{
    background:#FFF0F0;
    color:#C0392B;
    padding:15px;
    border-radius:12px;
    margin-bottom:12px;
    border-left:5px solid #C0392B;
}

</style>
</head>

<body>

<div class="success-container">

    <div class="success-icon">
        ✓
    </div>

    <div class="success-title">
        Thanh toán thành công
    </div>

    <div class="order-id">
        Mã hóa đơn: <b>#<?php echo $hoa_don_id; ?></b>
    </div>

    <div class="payment-method">
        <?php echo htmlspecialchars($payment_method); ?>
    </div>

    <?php if ($payment_method == "Thanh toán online"): ?>

        <div class="qr-box">

            <div class="qr-text">
                Quét mã QR để hoàn tất giao dịch
            </div>

            <img src="/doan/anh/Q.png" alt="QR Code">

        </div>

    <?php endif; ?>

    <a href="index.php" class="shop-btn">
        Tiếp tục mua sắm
    </a>

</div>

</body>
</html>

<?php
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Checkout</title>

<style>

body{
    margin:0;
    padding:0;
    background:#F8FAFC;
    font-family:'Segoe UI',sans-serif;
}

.checkout-container{
    width:90%;
    max-width:700px;
    margin:70px auto;
    background:white;
    border-radius:25px;
    padding:45px;
    box-shadow:0 8px 30px rgba(0,0,0,0.08);
}

.checkout-title{
    text-align:center;
    font-size:36px;
    color:#0D1B2A;
    margin-bottom:10px;
}

.checkout-subtitle{
    text-align:center;
    color:#777;
    margin-bottom:35px;
}

.payment-option{
    border:2px solid #EAEAEA;
    border-radius:18px;
    padding:20px;
    margin-bottom:20px;
    transition:0.3s;
}

.payment-option:hover{
    border-color:#C8A96B;
    background:#FAF7F1;
}

.payment-option label{
    font-size:17px;
    color:#0D1B2A;
    cursor:pointer;
}

.payment-option input{
    margin-right:10px;
    transform:scale(1.2);
}

.confirm-btn{
    width:100%;
    margin-top:15px;
    background:linear-gradient(135deg,#0D1B2A,#1B263B);
    color:white;
    border:none;
    padding:17px;
    border-radius:15px;
    font-size:18px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.confirm-btn:hover{
    background:linear-gradient(135deg,#C8A96B,#E5C07B);
    transform:translateY(-2px);
}

</style>

</head>

<body>

<div class="checkout-container">

    <div class="checkout-title">
        Thanh Toán
    </div>

    <div class="checkout-subtitle">
        Chọn phương thức thanh toán phù hợp
    </div>

    <form method="POST">

        <div class="payment-option">
            <label>
                <input type="radio"
                       name="payment_method"
                       value="Thanh toán online"
                       required>

                Thanh toán online
            </label>
        </div>

        <div class="payment-option">
            <label>
                <input type="radio"
                       name="payment_method"
                       value="Thanh toán khi nhận hàng"
                       required>

                Thanh toán khi nhận hàng (COD)
            </label>
        </div>

        <button type="submit" class="confirm-btn">
            Xác nhận thanh toán
        </button>

    </form>

</div>

</body>
</html>

<?php
include 'footer.php';

$stmt->close();
$conn->close();
?>