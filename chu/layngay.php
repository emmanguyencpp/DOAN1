<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Tạo kết nối
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pnj";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$tong_soluong = 0; // Khởi tạo biến tổng số lượng sản phẩm đã bán

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thống Kê Sản Phẩm Bán</title>
    <style>
        /* Reset and basic styles */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            background-color: #f7f7f7;
        }

        /* Left menu */
        .left-menu {
            width: 250px;
            background-color: #333;
            color: white;
            padding: 20px;
            height: 100vh;
            position: fixed;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
        }

        .left-menu h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #fff;
        }

        .left-menu ul {
            list-style-type: none;
            padding: 0;
        }

        .left-menu ul li {
            margin: 15px 0;
        }

        .left-menu ul li a {
            color: white;
            text-decoration: none;
            font-size: 18px;
            display: block;
            padding: 10px;
            background-color: #4CAF50;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .left-menu ul li a:hover {
            background-color: #45a049;
        }

        /* Content area */
        .content {
            margin-left: 300px;
            padding: 20px;
            width: 100%;
            box-sizing: border-box;
        }

        .content h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 20px;
        }

        /* Form styling */
        .form-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .form-container label {
            font-size: 16px;
            color: #333;
        }

        .form-container input[type="date"] {
            padding: 8px;
            width: 220px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .form-container button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 12px 20px;
            cursor: pointer;
            font-size: 16px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .form-container button:hover {
            background-color: #45a049;
        }

        /* Table styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
            color: #333;
        }

        td {
            color: #555;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        /* Summary message */
        .summary {
            background-color: #f4f4f4;
            padding: 15px;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-top: 20px;
        }

    </style>
</head>
<body>
    <!-- Menu bên trái -->
    <div class="left-menu">
        <h2>Quản lý</h2>
        <ul>
            <li><a href="trangchu.php">Thêm Sản Phẩm</a></li>
            <li><a href="themdm.php">Thêm Danh Mục</a></li>
            <li><a href="xoasanpham.php">Xóa sản phẩm</a></li>
            <li><a href="layngay.php">Thống Kê</a></li>
        </ul>
    </div>

    <div class="content">
        <h1>Thống Kê Sản Phẩm Bán</h1>

        <div class="form-container">
            <form action="" method="POST">
                <label for="ngay_bat_dau">Chọn ngày bắt đầu:</label>
                <input type="date" id="ngay_bat_dau" name="ngay_bat_dau" required>
                <label for="ngay_ket_thuc">Chọn ngày kết thúc:</label>
                <input type="date" id="ngay_ket_thuc" name="ngay_ket_thuc" required>
                <button type="submit">Thống Kê</button>
            </form>
        </div>

        <div class="summary">
            <?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ngay_bat_dau']) && isset($_POST['ngay_ket_thuc'])) {
    $ngay_bat_dau = $_POST['ngay_bat_dau']; // Lấy ngày bắt đầu
    $ngay_ket_thuc = $_POST['ngay_ket_thuc']; // Lấy ngày kết thúc

    // Sử dụng Prepared Statement để tránh lỗi SQL Injection
    $sql = "SELECT soluong, sanpham_ten, sanpham_gia FROM chitiet_hd WHERE ngay BETWEEN ? AND ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $ngay_bat_dau, $ngay_ket_thuc);
    $stmt->execute();

    // Lấy kết quả
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        echo "<h3>Thống Kê Sản Phẩm Bán Từ Ngày: " . htmlspecialchars($ngay_bat_dau) . " Đến Ngày: " . htmlspecialchars($ngay_ket_thuc) . "</h3>";
        echo "<table>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Số lượng</th>
                    <th>Giá</th>
                    <th>Tổng tiền</th>
                </tr>";
        
        $tong_tien_all = 0; // Khởi tạo biến tổng tiền của tất cả sản phẩm
        
        while ($row = $result->fetch_assoc()) {
            $soluong = $row['soluong'];
            $sanpham_ten = htmlspecialchars($row['sanpham_ten']);
            $sanpham_gia = $row['sanpham_gia'];
            $tong_tien = $soluong * $sanpham_gia;
            $tong_soluong += $soluong; // Cộng dồn số lượng
            $tong_tien_all += $tong_tien; // Cộng dồn tổng tiền

            echo "<tr>
                    <td>$sanpham_ten</td>
                    <td>$soluong</td>
                    <td>" . number_format($sanpham_gia, 0, ',', '.') . " VND</td>
                    <td>" . number_format($tong_tien, 0, ',', '.') . " VND</td>
                  </tr>";
        }
        echo "</table>";
        
        // Hiển thị tổng số lượng và tổng tiền
        echo "<p>Tổng số lượng sản phẩm bán được: " . $tong_soluong . "</p>";
        echo "<p>Tổng tiền thu được: " . number_format($tong_tien_all, 0, ',', '.') . " VND</p>"; // Hiển thị tổng tiền
    } else {
        echo "Không tìm thấy dữ liệu cho khoảng thời gian: từ ngày " . htmlspecialchars($ngay_bat_dau) . " đến ngày " . htmlspecialchars($ngay_ket_thuc);
    }

    // Đóng câu lệnh
    $stmt->close();
}
?>

        </div>
    </div>

    <?php
    // Đóng kết nối sau khi xử lý xong
    $conn->close();
    ?>
</body>
</html>

