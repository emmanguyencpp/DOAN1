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

// Truy vấn tất cả sản phẩm từ bảng tbl_sanpham
$sql_sanpham = "SELECT * FROM tbl_sanpham ORDER BY tbl_sanpham_id DESC";
$result_sanpham = mysqli_query($conn, $sql_sanpham);

if (!$result_sanpham) {
    die("Lỗi truy vấn: " . mysqli_error($conn));
}

// Xử lý khi form được gửi
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['danhmuc_sanpham'])) {
        $_SESSION['danhmuc_sanpham_id'] = $_POST['danhmuc_sanpham'];
    }
    
    // Kiểm tra xem danh mục sản phẩm đã được chọn chưa
    if (empty($_POST['danhmuc_sanpham'])) {
        $error_message = "Bạn phải chọn danh mục sản phẩm trước khi thêm sản phẩm!";
    } else {
        // Thêm sản phẩm vào cơ sở dữ liệu nếu không có lỗi
        if (isset($_POST['sanpham_ten'], $_POST['sanpham_gia'], $_POST['sanpham_soluong'], $_POST['chitiet'])) {
            $ten_sanpham = $_POST['sanpham_ten'];
            $gia_sanpham = $_POST['sanpham_gia'];
            $soluong_sanpham = $_POST['sanpham_soluong'];
            $danhmuc_sanpham_id = $_POST['danhmuc_sanpham'];
            $chitiet = $_POST['chitiet'];

            // Xử lý hình ảnh
if (isset($_FILES['images']) && $_FILES['images']['error'] == 0) {
    $image_name = $_FILES['images']['name'];
    $image_tmp_name = $_FILES['images']['tmp_name'];
    $image_path = 'anh/' . basename($image_name);  // Sử dụng đường dẫn tương đối
    if (move_uploaded_file($image_tmp_name, $image_path)) {
        // Di chuyển thành công
    } else {
        $error_message = "Lỗi khi tải lên hình ảnh!";
    }
} else {
    $image_path = ''; // Nếu không có hình ảnh, để trống
}


            // Thực hiện truy vấn thêm sản phẩm vào cơ sở dữ liệu
            $sql = "INSERT INTO tbl_sanpham (danhmuc_sanpham_id, sanpham_ten, sanpham_gia, sanpham_soluong, images, chitiet) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            // Bind các tham số với kiểu dữ liệu đúng
            $stmt->bind_param("isdiss", $danhmuc_sanpham_id, $ten_sanpham, $gia_sanpham, $soluong_sanpham, $image_path, $chitiet);

            if ($stmt->execute()) {
                $success_message = "Thêm sản phẩm thành công!";
            } else {
                $error_message = "Lỗi: " . $stmt->error;
            }
        }
    }
}

$danhmuc_sanpham_id = $_SESSION['danhmuc_sanpham_id'] ?? null;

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
    <title>Quản lý Sản Phẩm</title>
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

        .form-container input[type="text"],
        .form-container input[type="number"],
        .form-container input[type="file"] {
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

        select {
            padding: 10px;
            font-size: 16px;
            width: 220px; /* Điều chỉnh chiều rộng */
            border: 1px solid #ccc; /* Đường viền màu xám */
            border-radius: 5px; /* Bo tròn các góc */
            background-color: #f9f9f9; /* Màu nền sáng */
            appearance: none; /* Loại bỏ phong cách mặc định của trình duyệt */
            cursor: pointer; /* Thay đổi con trỏ khi hover */
        }

        select:hover {
            background-color: #e9e9e9;
        }

        select option {
            font-size: 16px;
            padding: 10px;
            background-color: #f9f9f9; /* Màu nền */
            color: #333; /* Màu chữ */
        }

        select option:hover {
            background-color: #e9e9e9;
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
        <h1>Quản lý Sản Phẩm</h1>
        <form action="" method="POST" enctype="multipart/form-data">
            <!-- Hiển thị thông báo nếu có lỗi hoặc thành công -->
            <?php if (isset($error_message)) { echo "<p style='color: red;'>$error_message</p>"; } ?>
            <?php if (isset($success_message)) { echo "<p style='color: green;'>$success_message</p>"; } ?>
            <div class="form-container">
                <h3>Chọn Danh Mục</h3>
                <select name="danhmuc_sanpham">
                    <option value="">Danh mục sản phẩm</option>
                    <?php
                    while ($row_danhmuc_sanpham = mysqli_fetch_array($sql_danhmuc_sanpham)) {
                        $selected = ($danhmuc_sanpham_id == $row_danhmuc_sanpham['danhmuc_sanpham_id']) ? 'selected' : '';
                    ?>
                    <option value="<?php echo $row_danhmuc_sanpham['danhmuc_sanpham_id']; ?>" <?php echo $selected; ?>>
                        <?php echo $row_danhmuc_sanpham['ten']; ?>
                    </option>
                    <?php
                    }
                    ?>
                </select>
            </div>

            <div class="form-container">
                <h3>Thêm Sản Phẩm</h3>
                <input type="text" name="sanpham_ten" placeholder="Tên sản phẩm" required>
                <input type="number" name="sanpham_gia" placeholder="Giá sản phẩm" required>
                <input type="number" name="sanpham_soluong" placeholder="Số lượng sản phẩm" required>
                <input type="text" name="chitiet" placeholder="Chi tiết sản phẩm" required>
                <input type="file" name="images" id="fileInput" accept="image/*">
                <img id="preview" alt="Preview" style="display:none; width:300px; height:auto;"/>
                <script>
                    document.getElementById('fileInput').addEventListener('change', function(event) {
                        var file = event.target.files[0];
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            var img = document.getElementById('preview');
                            img.src = e.target.result;
                            img.style.display = 'block';
                        };
                        reader.readAsDataURL(file);
                    });
                </script>
                <button type="submit">Thêm Sản Phẩm</button>
            </div>
        </form>
    </div>
    <div class="form-container">
        <h3>Tất cả sản phẩm</h3>
        <table border="1" cellspacing="0" cellpadding="10">
            <thead>
                <tr>
                    <th>Tên Sản Phẩm</th>   
                    <th>Giá</th>
                    <th>Số Lượng</th>
                    <th>Hình Ảnh</th>
                    <th>Chi Tiết</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row_sanpham = mysqli_fetch_array($result_sanpham)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row_sanpham['sanpham_ten']) . "</td>";
                    echo "<td>" . number_format($row_sanpham['sanpham_gia'], 0, ',', '.') . " VND</td>";
                    echo "<td>" . $row_sanpham['sanpham_soluong'] . "</td>";
                    echo "<td><img src='" . htmlspecialchars($row_sanpham['images']) . "' width='100' height='100'></td>";
                    echo "<td>" . htmlspecialchars($row_sanpham['chitiet']) . "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
