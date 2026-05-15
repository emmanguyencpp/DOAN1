<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pnj";

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Xử lý khi form được gửi
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Xử lý thêm danh mục sản phẩm
    if (isset($_POST['danhmuc_ten'])) {
        $danhmuc_ten = $_POST['danhmuc_ten'];

        if (!empty($danhmuc_ten)) {
            $sql_danhmuc = "INSERT INTO danhmuc_sanpham (ten) VALUES (?)";
            $stmt_danhmuc = $conn->prepare($sql_danhmuc);
            $stmt_danhmuc->bind_param("s", $danhmuc_ten);

            if ($stmt_danhmuc->execute()) {
                $success_message = "Thêm danh mục sản phẩm thành công!";
            } else {
                $error_message = "Lỗi khi thêm danh mục: " . $stmt_danhmuc->error;
            }
        } else {
            $error_message = "Tên danh mục không được để trống!";
        }
    }
}

// Truy vấn danh mục sản phẩm
$sql_danhmuc_sanpham = mysqli_query($conn, 'SELECT * FROM danhmuc_sanpham ORDER BY danhmuc_sanpham_id DESC');

if (!$sql_danhmuc_sanpham) {
    die("Lỗi truy vấn: " . mysqli_error($conn)); 
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Danh Mục Sản Phẩm</title>
    <style>
        /* Cấu trúc tổng thể */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
        }

        /* Phần menu bên trái */
        .left-menu {
            width: 250px;
            background-color: #333;
            color: white;
            padding: 20px;
            height: 100vh;
            position: fixed;
        }

        .left-menu h2 {
            text-align: center;
            margin-bottom: 30px;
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
        }

        .left-menu ul li a:hover {
            background-color: #45a049;
        }

        /* Phần nội dung bên phải */
        .content {
            margin-left: 300px;
            padding: 20px;
        }

        h1 {
            color: #333;
        }

        .form-container input[type="text"] {
            padding: 8px;
            width: 200px;
            margin: 10px 0;
        }

        .form-container button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            font-size: 16px;
        }

        .form-container button:hover {
            background-color: #45a049;
        }

        /* Phần hiển thị danh mục */
        .danhmuc-list {
            margin-top: 20px;
        }

        .danhmuc-item {
            padding: 10px;
            background-color: #f4f4f4;
            margin: 5px 0;
            border-radius: 5px;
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
        <h1>Quản lý Danh Mục Sản Phẩm</h1>

        <!-- Thêm Danh Mục -->
        <form action="" method="POST">
            <?php if (isset($error_message)) { echo "<p style='color: red;'>$error_message</p>"; } ?>
            <?php if (isset($success_message)) { echo "<p style='color: green;'>$success_message</p>"; } ?>

            <div class="form-container">
                <h3>Thêm Danh Mục</h3>
                <input type="text" name="danhmuc_ten" placeholder="Tên danh mục" required>
                <button type="submit">Thêm Danh Mục</button>
            </div>
        </form>

        <!-- Hiển thị danh mục có sẵn -->
        <div class="danhmuc-list">
            <h3>Danh Sách Danh Mục</h3>
            <?php while ($row = mysqli_fetch_assoc($sql_danhmuc_sanpham)) { ?>
                <div class="danhmuc-item">
                    <?php echo htmlspecialchars($row['ten']); ?>
                </div>
            <?php } ?>
        </div>
    </div>

</body>
</html>

<?php
$conn->close();
?>
