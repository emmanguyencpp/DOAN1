<?php
session_start(); // Bắt đầu session

// Thông tin kết nối cơ sở dữ liệu
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pnj";

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$error_message = ''; // Khởi tạo biến thông báo lỗi

if (isset($_POST['submit'])) {
    $tendangnhap = $_POST['tendangnhap'];
    $matkhau = $_POST['matkhau'];

    // Truy vấn kiểm tra tên đăng nhập và mật khẩu
    $sql = "SELECT * FROM nguoidung WHERE tendangnhap = 'admin' AND matkhau = '1'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $tendangnhap, $matkhau);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
    $user = $result->fetch_assoc(); // Lấy thông tin người dùng
    $_SESSION['user_id'] = $user['id']; // Lưu user_id vào session
    $_SESSION['tendangnhap'] = $tendangnhap; // Lưu tên đăng nhập vào session
    header("Location: /doan/chu/trangchu.php"); // Chuyển hướng
    exit();
    } else {
        // Đăng nhập thất bại, thiết lập thông báo lỗi
        $error_message = "Tên đăng nhập hoặc mật khẩu không đúng.";
    }

    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Web bán mỹ phẩm</title>
 <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('/doan/anh/anhnen.jpg'); /* Đường dẫn tới ảnh nền */
            background-size: cover; /* Để hình ảnh phủ toàn bộ màn hình */
            background-position: center; /* Căn giữa hình ảnh */
            background-repeat: no-repeat; /* Không lặp lại hình ảnh */
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background-color: rgba(255, 230, 242, 0.9); /* Màu nền hộp form hồng nhạt với độ trong suốt */
            padding: 40px; /* Tăng padding */
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            width: 500px; /* Tăng độ rộng */
            box-sizing: border-box;
        }
        h1 {
            text-align: center;
            color: #c2185b; /* Màu chữ hồng đậm */
            font-size: 32px; /* Tăng kích thước chữ */
            font-weight: bold; /* Chữ đậm */
            margin-bottom: 30px;
        }
        label {
            display: block;
            margin-bottom: 10px;
            color: #555555; /* Màu chữ hồng đậm */
            font-size: 18px; /* Chữ lớn hơn */
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 15px; /* Tăng padding cho input */
            margin-bottom: 20px;
            border: 1px solid #d16ba5; /* Viền hồng đậm */
            border-radius: 5px;
            background-color: #ffe6f2; /* Nền input hồng nhạt */
            font-size: 16px; /* Tăng kích thước chữ cho input */
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 15px; /* Tăng padding cho nút */
            background-color: #ff99cc; /* Màu nền nút hồng đậm */
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px; /* Tăng kích thước chữ cho nút */
            font-weight: bold;
            cursor: pointer;
            box-sizing: border-box;
            margin-top: 15px;
        }
        button:hover {
            background-color: #ff66b2; /* Màu nền nút khi hover đậm hơn */
        }
        .error-message {
            color: red;
            text-align: center;
            font-size: 16px; /* Chữ lỗi lớn hơn */
            margin-bottom: 20px;
        }
    </style>



</head>
<body>

    <div class="form-container">
        <h1>Đăng Nhập</h1>

        <!-- Hiển thị thông báo lỗi nếu có -->
        <?php if (!empty($error_message)): ?>
            <div class="error-message"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <form method="POST" action="trangchu.php">
            <label for="tendangnhap">Tên đăng nhập</label>
            <input type="text" name="tendangnhap" id="tendangnhap" required>

            <label for="matkhau">Mật khẩu</label>
            <input type="password" name="matkhau" id="matkhau" required>

            <button type="submit" name="submit">Đăng nhập</button>
        </form>
    </div>

</body>
</html>
