<?php
// Chèn phần header
include 'head.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['tendangnhap'])) {
    echo "Bạn cần đăng nhập để xem giỏ hàng.";
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pnj";

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy giỏ hàng của người dùng
$tendangnhap = $_SESSION['tendangnhap'];
$sql = "SELECT tbl_sanpham_id, soluong, sanpham_ten, sanpham_gia FROM gio_hang WHERE tendangnhap = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $tendangnhap);
$stmt->execute();
$result = $stmt->get_result();

$totalPrice = 0;

// Cập nhật số lượng sản phẩm nếu biểu mẫu được gửi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_quantity'])) {
    foreach ($_POST['quantities'] as $tbl_sanpham_id => $quantity) {
        $quantity = intval($quantity); // Chuyển đổi số lượng thành số nguyên

        if ($quantity <= 0) {
            // Xóa sản phẩm khỏi giỏ hàng nếu số lượng <= 0
            $deleteSql = "DELETE FROM gio_hang WHERE tendangnhap = ? AND tbl_sanpham_id = ?";
            $deleteStmt = $conn->prepare($deleteSql);
            $deleteStmt->bind_param("si", $tendangnhap, $tbl_sanpham_id);
            $deleteStmt->execute();
            $deleteStmt->close();
        } else {
            // Cập nhật số lượng trong giỏ hàng
            $updateSql = "UPDATE gio_hang SET soluong = ? WHERE tendangnhap = ? AND tbl_sanpham_id = ?";
            $updateStmt = $conn->prepare($updateSql);
            $updateStmt->bind_param("isi", $quantity, $tendangnhap, $tbl_sanpham_id);
            $updateStmt->execute();
            $updateStmt->close();
        }
    }
    // Lấy lại giỏ hàng để cập nhật hiển thị
    $stmt->execute();
    $result = $stmt->get_result();
}


?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giỏ Hàng Của Bạn</title>
     <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #FFF1F5; /* Màu nền hồng nhạt */
    padding: 20px;
    margin: 0;
}
html, body {
    height: 100%;
}
.container {
    max-width: 800px;
    margin: 0 auto;
    background-color: #FFFFFF;
    border-radius: 8px;
    position: relative;
    padding: 20px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    min-height: 100%;
}

    footer{
        margin: 0;
        margin-bottom: 0;
    }

h2 {
    margin-bottom: 20px;
    color: #FAA0BC; /* Màu tiêu đề */
    text-align: center;
}
.cart-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}
.cart-table th, .cart-table td {
    padding: 10px;
    border: 1px solid #FFCCE5; /* Đường viền hồng nhạt */
    text-align: left;
}
.cart-table th {
    background-color: #FFE5EC; /* Màu nền tiêu đề bảng */
    color: #FAA0BC;
}
.total-price {
    font-size: 18px;
    font-weight: bold;
    color: #FAA0BC; 
    text-align: right;
    margin-top: 20px;
}
.button {
    background-color: #FAA0BC; 
    color: black;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    margin-right: 10px;
    transition: background-color 0.3s ease;
}
.button:hover {
    background-color: #E289A7; 
}

    </style>
</head>
<body>
    <div class="container">
        <div style=" justify-items: center; ">
        <h2>Giỏ hàng của bạn</h2>
        <img src="/doan/anh/giphy.webp">
        </div>
        <?php if ($result->num_rows > 0): ?>
            <form method="POST">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Tên sản phẩm</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Tổng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()):
                            $total = $row['sanpham_gia'] * $row['soluong'];
                            $totalPrice += $total;
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['sanpham_ten']); ?></td>
                            <td><?php echo number_format($row['sanpham_gia'], 0, ',', '.'); ?> VNĐ</td>
                            <td>
                                <input type="number" name="quantities[<?php echo $row['tbl_sanpham_id']; ?>]" value="<?php echo $row['soluong']; ?>" min="0" style="width: 60px;">
                            </td>
                            <td><?php echo number_format($total, 0, ',', '.'); ?> VNĐ</td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <div class="total-price">Tổng tiền: <?php echo number_format($totalPrice, 0, ',', '.'); ?> VNĐ</div>
                <button type="submit" name="update_quantity" class="button">Cập nhật giỏ hàng</button>
                <a href="checkout.php" class="button">Tiến hành thanh toán</a>
                <a href="index.php" class="button">Tiếp tục mua sắm</a>
            </form>
        <?php else: ?>
            <p>Giỏ hàng của bạn đang trống.</p>
            <a href="index.php" class="button">Quay lại trang sản phẩm</a>
        <?php endif; ?>

        <?php
        $stmt->close();
        $conn->close();
        ?>
    </div>
</body>
</html>
<?php  
    include 'footer.php';
?>
