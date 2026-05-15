<?php
// Chèn phần header và slideshow
include 'head.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start(); 
}

$danhmuc_sanpham_id = $_SESSION['danhmuc_sanpham_id'] ?? null;
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pnj";

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Thiết lập số sản phẩm hiển thị trên mỗi trang
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 9; 
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Kiểm tra nếu có từ khóa tìm kiếm từ form
$key = isset($_POST['query']) ? $_POST['query'] : '';
$key = mysqli_real_escape_string($conn, $key);

// Câu truy vấn chính
$sql = "SELECT tbl_sanpham_id, danhmuc_sanpham_id, sanpham_ten, sanpham_gia, sanpham_soluong, images 
        FROM tbl_sanpham";

if ($danhmuc_sanpham_id) {
    $sql .= " WHERE danhmuc_sanpham_id = " . intval($danhmuc_sanpham_id);
}
if (!empty($key)) {
    $sql .= ($danhmuc_sanpham_id ? " AND " : " WHERE ") . "sanpham_ten LIKE '%$key%'";
}

$sql .= " LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

// Đếm tổng sản phẩm cho phân trang
$total_sql = "SELECT COUNT(*) FROM tbl_sanpham";
if ($danhmuc_sanpham_id) {
    $total_sql .= " WHERE danhmuc_sanpham_id = " . intval($danhmuc_sanpham_id);
}
if (!empty($key)) {
    $total_sql .= ($danhmuc_sanpham_id ? " AND " : " WHERE ") . "sanpham_ten LIKE '%$key%'";
}
$total_result = $conn->query($total_sql);
$total_count = $total_result->fetch_row()[0];
$total_pages = ceil($total_count / $limit);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cửa Hàng Thú Cưng</title>
    <style>
*{
    padding:0;
    margin:0;
    box-sizing:border-box;
}

body{
    font-family:'Times New Roman', serif;
    background:#faf7f2;
    color:#333;
}

/* Banner title */
.ip{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:25px;
    padding:40px 20px 10px;
}

.ip img{
    height:180px;
    object-fit:cover;
    border-radius:16px;
    box-shadow:0 6px 20px rgba(0,0,0,0.15);
}

.ip h1{
    font-size:52px;
    color:#b48a2c;
    font-weight:bold;
    letter-spacing:3px;
    text-transform:uppercase;
}

/* Wrapper */
#wraper{
    max-width:1300px;
    margin:30px auto;
    padding:20px;
}

/* Product list */
ul.products{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:30px;
    list-style:none;
}

/* Product card */
ul.products li{
    background:white;
    border-radius:22px;
    overflow:hidden;
    transition:0.35s;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    position:relative;
}

ul.products li:hover{
    transform:translateY(-8px);
    box-shadow:0 14px 35px rgba(180,138,44,0.25);
}

/* Image */
.products-top{
    overflow:hidden;
}

.products-top img{
    width:100%;
    height:340px;
    object-fit:cover;
    transition:0.4s;
}

ul.products li:hover img{
    transform:scale(1.05);
}

/* Product info */
.products-infor{
    padding:22px;
    text-align:center;
}

.product-cat{
    font-size:13px;
    color:#999;
    margin-bottom:10px;
    display:block;
}

.product-name{
    font-size:20px;
    font-weight:bold;
    color:#222;
    text-decoration:none;
    display:block;
    min-height:55px;
    margin-bottom:10px;
}

.products-infor del{
    color:#999;
    font-size:15px;
}

.product-price{
    color:#b48a2c;
    font-size:26px;
    font-weight:bold;
    margin:14px 0;
}

/* Button */
.add-to-cart{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    background:linear-gradient(135deg,#d4af37,#b48a2c);
    color:white;
    font-size:15px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
    letter-spacing:1px;
}

.add-to-cart:hover{
    background:linear-gradient(135deg,#b48a2c,#8b6a1f);
    transform:scale(1.02);
}

/* Pagination */
.pagination{
    margin-top:50px;
    text-align:center;
}

.pagination a{
    display:inline-block;
    margin:0 6px;
    width:42px;
    height:42px;
    line-height:42px;
    border-radius:50%;
    text-decoration:none;
    background:white;
    color:#b48a2c;
    font-weight:bold;
    box-shadow:0 4px 10px rgba(0,0,0,0.08);
    transition:0.3s;
}

.pagination a:hover{
    background:#b48a2c;
    color:white;
}

.pagination .active{
    background:#b48a2c;
    color:white !important;
}

/* Responsive */
@media(max-width:768px){

    .ip{
        flex-direction:column;
    }

    .ip h1{
        font-size:36px;
    }

    .ip img{
        height:130px;
    }

    .products-top img{
        height:280px;
    }
}
</style>
</head>
<body>  
    <div class="ip">
    <img id="q" src="/doan/anh/C.jpg" style="height: 200px;">
    <h1>Sản phẩm</h1>
    <img src="/doan/anh/D.jpg" style="height: 200px;" >
    </div>
    <div id="wraper">
    <ul class="products">
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $goc=$row['sanpham_gia'];
                $len=$row['sanpham_gia'] + ((10*$goc))/100;
                echo "<li>";
                echo "<div class='products-item'>";
                echo "<div class='products-top'>";
                echo "<a class='product-thamb'>";
                echo "<img src='" . $row['images'] . "' alt='" . $row['sanpham_ten'] . "'>";
                echo "</a>";
                echo "</div>";
                echo "<div class='products-infor'>";
                echo "<a class='product-cat'>Số lượng: " . $row['sanpham_soluong'] . "</a>";
                echo "<a class='product-name'>" . $row['sanpham_ten'] . "</a>";
                echo "<a> <del>". number_format($len, 0, ',', '.') ." VND</del></a>";
                echo "<div class='product-price'>" . number_format($row['sanpham_gia'], 0, ',', '.') . " VNĐ</div>";
                echo "<form method='GET' action='chitiet_sanpham.php'>";
                echo "<input type='hidden' name='tbl_sanpham_id' value='" . $row['tbl_sanpham_id'] . "'>";
                echo "<button type='submit' class='add-to-cart'>Xem chi tiết</button>";
                echo "</form>";
                echo "</div>"; // Đóng products-infor
                echo "</div>"; // Đóng products-item
                echo "</li>"; // Đóng li
            }
        } else {
            echo "<li>Không có sản phẩm nào trong danh mục này.</li>";
        }
        ?>
    </ul>
    
    <!-- Phân trang -->
    <div class="pagination">
        <?php
        for ($i = 1; $i <= $total_pages; $i++) {
            if ($i == $page) {
                echo '<a href="?page=' . $i . '&limit=' . $limit . '" class="active">' . $i . '</a>';
            } else {
                echo '<a href="?page=' . $i . '&limit=' . $limit . '">' . $i . '</a>';
            }
        }
        ?>
    </div>
</div>
<style>
    .pagination .active {
        font-weight: bold;
        color: red;
    }
</style>

    </div>
</body>
</html>

<?php
    include 'footer.php';
$conn->close(); 
?>
