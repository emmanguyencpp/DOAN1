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

/* ================= INSERT LIÊN HỆ ================= */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['thongtin'])) {
    $thongtin = trim($_POST['thongtin']);

    $sql = "INSERT INTO lienhe (thongtin) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $thongtin);

    if ($stmt->execute()) {
        $msg = "Đã gửi liên hệ thành công.";
    } else {
        $msg = "Gửi thất bại.";
    }

    $stmt->close();
}

/* ================= SELECT ================= */
$sql = "SELECT thongtin FROM lienhe ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Liên Hệ</title>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    background: linear-gradient(135deg, #0b1b3a, #ffffff);
}

/* CARD CHÍNH */
.title {
    max-width: 700px;
    margin: 60px auto;
    background: #ffffff;
    padding: 25px;
    border-radius: 14px;
    box-shadow: 0 10px 30px rgba(11, 27, 58, 0.2);
    border: 1px solid rgba(212, 175, 55, 0.3);
}

/* TITLE */
.title h1 {
    text-align: center;
    color: #0b1b3a;
    margin-bottom: 20px;
    letter-spacing: 1px;
}

/* MESSAGE */
.msg {
    text-align: center;
    margin-bottom: 10px;
    font-weight: bold;
    color: #0b1b3a;
}

/* INPUT */
.title input[type="text"] {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin: 10px 0;
}

.title input:focus {
    border-color: #d4af37;
    box-shadow: 0 0 6px rgba(212,175,55,0.4);
    outline: none;
}

/* BUTTON GOLD */
.title button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #d4af37, #f5e6c8);
    color: #0b1b3a;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.title button:hover {
    background: linear-gradient(135deg, #c9a227, #f7eddc);
    transform: translateY(-2px);
}

/* TABLE */
.title table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
}

.title th {
    background: #0b1b3a;
    color: #fff;
    padding: 10px;
}

.title td {
    border: 1px solid #eee;
    padding: 10px;
}

/* MAP */
iframe {
    margin-top: 20px;
    border-radius: 10px;
}
</style>
</head>

<body>

<div class="title">

<h1>LIÊN HỆ</h1>

<?php if (!empty($msg)) echo "<div class='msg'>$msg</div>"; ?>

<!-- FORM -->
<form method="POST">
    <label>Thông tin liên hệ:</label>
    <input type="text" name="thongtin" required>
    <button type="submit">GỬI LIÊN HỆ</button>
</form>

<h2 style="text-align:center; margin-top:20px;">Ghi chú liên hệ</h2>

<table>
<tr>
    <th>Thông tin</th>
</tr>

<?php
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr><td>" . htmlspecialchars($row['thongtin']) . "</td></tr>";
    }
} else {
    echo "<tr><td>Chưa có liên hệ nào.</td></tr>";
}
?>
</table>

<iframe 
    style="width:100%; height:250px;"
    src="https://www.google.com/maps/place/PNJ+Linh+%C4%90%C3%A0m/@20.9815025,105.8316384,13z/data=!4m10!1m2!2m1!1spnj!3m6!1s0x3135ad9ebcd49675:0xe8334e6582d29bcf!8m2!3d20.9693887!4d105.8293032!15sCgNwbmoiA4gBAVoFIgNwbmqSAQ1qZXdlbHJ5X3N0b3JlmgFEQ2k5RFFVbFJRVU52WkVOb2RIbGpSamx2VDI1c2RFOVlWakJhTVZKWFRWWndhV1F3VlROU2JFNXFWVEkwZDFGVlJSQULgAQD6AQQIABAT!16s%2Fg%2F11vhj05d61?entry=ttu&g_ep=EgoyMDI2MDUxMi4wIKXMDSoASAFQAw%3D%3D"
    frameborder="0">
</iframe>

</div>

</body>
</html>

<?php
include 'footer.php';
$conn->close();
?>