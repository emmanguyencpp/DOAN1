<?php
ob_start();
session_start();
include 'head.php';

// KẾT NỐI DATABASE
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pnj";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $tendangnhap = trim($_POST['tendangnhap']);
    $matkhau = trim($_POST['matkhau']);
    $xacnhan_matkhau = trim($_POST['xacnhan_matkhau']);
    $email = trim($_POST['email']);
    $sdt = trim($_POST['sdt']);
    $diachi = trim($_POST['diachi']);

    // VALIDATE
    if (
        empty($tendangnhap) ||
        empty($matkhau) ||
        empty($xacnhan_matkhau) ||
        empty($email) ||
        empty($sdt) ||
        empty($diachi)
    ) {

        $error_message = "Vui lòng nhập đầy đủ thông tin.";

    } elseif ($matkhau !== $xacnhan_matkhau) {

        $error_message = "Mật khẩu xác nhận không khớp.";

    } else {

        // CHECK USERNAME
        $sql_check_user = "SELECT * FROM nguoidung WHERE tendangnhap = ?";
        $stmt_user = $conn->prepare($sql_check_user);
        $stmt_user->bind_param("s", $tendangnhap);
        $stmt_user->execute();
        $result_user = $stmt_user->get_result();

        if ($result_user->num_rows > 0) {

            $error_message = "Tên đăng nhập đã tồn tại.";

        } else {

            // CHECK EMAIL
            $sql_check_email = "SELECT * FROM nguoidung WHERE email = ?";
            $stmt_email = $conn->prepare($sql_check_email);
            $stmt_email->bind_param("s", $email);
            $stmt_email->execute();
            $result_email = $stmt_email->get_result();

            if ($result_email->num_rows > 0) {

                $error_message = "Email đã được sử dụng.";

            } else {

                // INSERT USER
                $sql = "INSERT INTO nguoidung
                (tendangnhap, matkhau, email, sdt, diachi)
                VALUES (?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param(
                    "sssss",
                    $tendangnhap,
                    $matkhau,
                    $email,
                    $sdt,
                    $diachi
                );

                if ($stmt->execute()) {

                    $_SESSION['tendangnhap'] = $tendangnhap;

                    $success_message = "Đăng ký tài khoản thành công!";

                    header("refresh:1;url=index.php");

                } else {

                    $error_message = "Có lỗi xảy ra khi đăng ký.";

                }
            }
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Ký</title>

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

        body{
            font-family:'Playfair Display', serif;
            background:
            linear-gradient(
                rgba(255,255,255,0.88),
                rgba(255,255,255,0.92)
            ),
            url('/doan/anh/A.jpg');

            background-size:cover;
            background-position:center;
            background-attachment:fixed;
            min-height:100vh;
        }

        .register-wrapper{
            width:100%;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:60px 20px;
        }

        .register-box{

            width:100%;
            max-width:500px;

            background:#ffffff;

            border-radius:20px;

            padding:45px;

            border:1px solid #ececec;

            box-shadow:
            0 10px 35px rgba(0,0,0,0.08);

        }

        .register-title{

            text-align:center;

            font-size:34px;

            color:#0b1f3a;

            margin-bottom:10px;

            font-weight:700;

            letter-spacing:1px;
        }

        .register-subtitle{

            text-align:center;

            color:#777;

            margin-bottom:35px;

            font-size:15px;
        }

        .form-group{
            margin-bottom:20px;
        }

        .form-group label{

            display:block;

            margin-bottom:8px;

            color:#0b1f3a;

            font-size:15px;

            font-weight:600;
        }

        .form-group input{

            width:100%;

            padding:14px 16px;

            border:1px solid #dcdcdc;

            border-radius:10px;

            outline:none;

            font-size:15px;

            transition:0.3s ease;

            background:#fafafa;
        }

        .form-group input:focus{

            border-color:#c9a24e;

            background:#fff;

            box-shadow:
            0 0 0 4px rgba(201,162,78,0.15);
        }

        .register-btn{

            width:100%;

            padding:15px;

            border:none;

            border-radius:10px;

            cursor:pointer;

            font-size:16px;

            font-weight:700;

            letter-spacing:0.5px;

            color:#0b1f3a;

            background:
            linear-gradient(
                135deg,
                #c9a24e,
                #f1d58a
            );

            transition:0.3s ease;

            box-shadow:
            0 8px 20px rgba(201,162,78,0.25);
        }

        .register-btn:hover{

            transform:translateY(-2px);

            background:
            linear-gradient(
                135deg,
                #b89245,
                #e8c875
            );
        }

        .message{

            text-align:center;

            margin-bottom:20px;

            padding:12px;

            border-radius:10px;

            font-size:15px;

            font-weight:600;
        }

        .error{

            background:#ffe9e9;

            color:#c0392b;

            border:1px solid #ffc7c7;
        }

        .success{

            background:#eefbf1;

            color:#1e8449;

            border:1px solid #b8ecc8;
        }

        .login-link{

            text-align:center;

            margin-top:22px;

            font-size:15px;

            color:#555;
        }

        .login-link a{

            color:#c9a24e;

            text-decoration:none;

            font-weight:700;
        }

        .login-link a:hover{

            text-decoration:underline;
        }

        @media(max-width:600px){

            .register-box{

                padding:30px 22px;
            }

            .register-title{

                font-size:28px;
            }
        }

    </style>

</head>

<body>

<div class="register-wrapper">

    <div class="register-box">

        <div class="register-title">
            Đăng Ký Tài Khoản
        </div>

        <div class="register-subtitle">
            Luxury Jewelry • PNJ Style
        </div>

        <?php if (!empty($error_message)): ?>

            <div class="message error">
                <?php echo $error_message; ?>
            </div>

        <?php endif; ?>

        <?php if (!empty($success_message)): ?>

            <div class="message success">
                <?php echo $success_message; ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label>Tên đăng nhập</label>
                <input type="text" name="tendangnhap" required>
            </div>

            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="matkhau" required>
            </div>

            <div class="form-group">
                <label>Xác nhận mật khẩu</label>
                <input type="password" name="xacnhan_matkhau" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Số điện thoại</label>
                <input type="text" name="sdt" required>
            </div>

            <div class="form-group">
                <label>Địa chỉ</label>
                <input type="text" name="diachi" required>
            </div>

            <button type="submit" class="register-btn">
                Đăng Ký Ngay
            </button>

        </form>

        <div class="login-link">
            Đã có tài khoản?
            <a href="dangnhap.php">Đăng nhập</a>
        </div>

    </div>

</div>

</body>

</html>

<?php
include 'footer.php';
?>