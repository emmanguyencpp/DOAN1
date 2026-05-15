<?php
// =======================
// ADD TO CART - PNJ STYLE
// =======================

// Kiểm tra và bắt đầu session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra đăng nhập
if (!isset($_SESSION['tendangnhap'])) {
    header("Location: login.php");
    exit;
}

// Khởi tạo giỏ hàng
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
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

// =======================
// XỬ LÝ THÊM GIỎ HÀNG
// =======================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tbl_sanpham_id'])) {

    $tbl_sanpham_id = intval($_POST['tbl_sanpham_id']);
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    // Không cho số lượng âm
    if ($quantity <= 0) {
        $quantity = 1;
    }

    // Lấy thông tin sản phẩm
    $productInfo = getProductInfo($tbl_sanpham_id, $conn);

    // Nếu không tồn tại sản phẩm
    if (!$productInfo) {
        die("Sản phẩm không tồn tại.");
    }

    $sanpham_ten = $productInfo['ten'];
    $sanpham_gia = $productInfo['gia'];
    $chitiet = $productInfo['chitiet'];
    $images = $productInfo['images'];

    // Thêm vào SESSION CART
    if (isset($_SESSION['cart'][$tbl_sanpham_id])) {

        $_SESSION['cart'][$tbl_sanpham_id] += $quantity;

    } else {

        $_SESSION['cart'][$tbl_sanpham_id] = $quantity;
    }

    // Lấy user
    $tendangnhap = $_SESSION['tendangnhap'];

    // Tính tổng tiền
    $tong_tien = $sanpham_gia * $quantity;

    // =======================
    // THÊM DATABASE
    // =======================

    $sql = "INSERT INTO gio_hang
    (
        tendangnhap,
        tbl_sanpham_id,
        soluong,
        tong_tien,
        sanpham_ten,
        sanpham_gia,
        chitiet,
        images
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "siidsdss",
        $tendangnhap,
        $tbl_sanpham_id,
        $quantity,
        $tong_tien,
        $sanpham_ten,
        $sanpham_gia,
        $chitiet,
        $images
    );

    // =======================
    // THỰC THI
    // =======================

    if ($stmt->execute()) {

        $_SESSION['success_message'] = "✨ Đã thêm sản phẩm vào giỏ hàng thành công";

        header("Location: view_cart.php");
        exit;

    } else {

        $_SESSION['error_message'] = "Có lỗi xảy ra khi thêm sản phẩm.";
        header("Location: trangchu.php");
        exit;
    }

    $stmt->close();
}

$conn->close();


// =======================
// HÀM LẤY THÔNG TIN SẢN PHẨM
// =======================

function getProductInfo($id, $conn)
{
    $sql = "SELECT
                sanpham_ten,
                sanpham_gia,
                chitiet,
                images
            FROM tbl_sanpham
            WHERE tbl_sanpham_id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $id);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        $stmt->close();

        return [
            'ten' => $row['sanpham_ten'],
            'gia' => $row['sanpham_gia'],
            'chitiet' => $row['chitiet'],
            'images' => $row['images']
        ];
    }

    $stmt->close();

    return false;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>PNJ Luxury Cart</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body{
            background: #ffffff;
            color:#0d1b2a;
        }

        .pnj-loading{
            width:100%;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            flex-direction:column;
            background:
            linear-gradient(
                135deg,
                #ffffff 0%,
                #f8f8f8 45%,
                #f5e7c1 100%
            );
        }

        .loader{
            width:70px;
            height:70px;
            border-radius:50%;
            border:5px solid #d4af37;
            border-top:5px solid #0b1f3a;
            animation:spin 1s linear infinite;
            margin-bottom:25px;
        }

        @keyframes spin{
            100%{
                transform:rotate(360deg);
            }
        }

        .pnj-loading h2{
            color:#0b1f3a;
            font-size:30px;
            margin-bottom:10px;
            letter-spacing:1px;
        }

        .pnj-loading p{
            color:#8b6f3d;
            font-size:16px;
        }

    </style>
</head>

<body>

<div class="pnj-loading">

    <div class="loader"></div>

    <h2>PNJ Jewelry</h2>

    <p>Đang xử lý giỏ hàng...</p>

</div>

</body>
</html>