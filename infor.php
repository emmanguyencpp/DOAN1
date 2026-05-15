<?php
session_start();
include 'head.php';

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pnj";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$tendangnhap = $_SESSION['tendangnhap'] ?? null;

if (!$tendangnhap) {
    die("Bạn chưa đăng nhập.");
}

/* ================= UPDATE ĐỊA CHỈ ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['diachi'])) {
    $diachi_moi = trim($_POST['diachi']);

    $sql_update = "UPDATE nguoidung SET diachi = ? WHERE tendangnhap = ?";
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("ss", $diachi_moi, $tendangnhap);

    if ($stmt->execute()) {
        $msg = "Cập nhật địa chỉ thành công.";
    } else {
        $msg = "Cập nhật thất bại.";
    }

    $stmt->close();
}

/* ================= LẤY USER ================= */
$sql = "SELECT tendangnhap, sdt, diachi, email 
        FROM nguoidung 
        WHERE tendangnhap = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $tendangnhap);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    die("Không tìm thấy người dùng.");
}

$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Thông tin người dùng</title>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    background: linear-gradient(135deg, #0b1b3a, #ffffff);
}

/* CARD */
.form-container {
    width: 420px;
    margin: 60px auto;
    padding: 25px;
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 0 10px 30px rgba(11, 27, 58, 0.25);
    border: 1px solid rgba(212, 175, 55, 0.3);
}

/* TITLE */
.form-container h3 {
    text-align: center;
    color: #0b1b3a; /* navy */
    margin-bottom: 20px;
    letter-spacing: 1px;
}

/* LABEL */
.form-container label {
    font-weight: bold;
    color: #0b1b3a;
}

/* INPUT */
.form-container input {
    width: 100%;
    padding: 10px;
    margin: 8px 0 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
    outline: none;
}

.form-container input:focus {
    border-color: #d4af37; /* gold */
    box-shadow: 0 0 6px rgba(212,175,55,0.4);
}

/* BUTTON GOLD CHAMPAGNE */
.form-container button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg, #d4af37, #f5e6c8);
    color: #0b1b3a;
    font-weight: bold;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.3s;
}

.form-container button:hover {
    background: linear-gradient(135deg, #c9a227, #f7eddc);
    transform: translateY(-2px);
}

/* MESSAGE */
.msg {
    text-align: center;
    color: #0b1b3a;
    margin-bottom: 10px;
    font-weight: bold;
}
</style>
</head>

<body>

<div class="form-container">
    <h3>THÔNG TIN NGƯỜI DÙNG</h3>

    <?php if (!empty($msg)) echo "<div class='msg'>$msg</div>"; ?>

    <form method="POST">
        <label>Tên đăng nhập</label>
        <input type="text" value="<?php echo htmlspecialchars($row['tendangnhap']); ?>" readonly>

        <label>Số điện thoại</label>
        <input type="text" value="<?php echo htmlspecialchars($row['sdt']); ?>" readonly>

        <label>Địa chỉ</label>
        <input type="text" name="diachi" value="<?php echo htmlspecialchars($row['diachi']); ?>">

        <label>Email</label>
        <input type="text" value="<?php echo htmlspecialchars($row['email']); ?>" readonly>

        <button type="submit">CẬP NHẬT ĐỊA CHỈ</button>
    </form>
</div>

</body>
</html>

<?php
include 'footer.php';
$conn->close();
?>