<?php
// ==========================
// INDEX.PHP - PNJ LUXURY VERSION
// Responsive + Elegant + ChatBot
// ==========================

include 'head.php';
include 'Slideshow.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$danhmuc_sanpham_id = $_SESSION['danhmuc_sanpham_id'] ?? null;

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pnj";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 8;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$key = isset($_POST['query']) ? $_POST['query'] : '';
$key = mysqli_real_escape_string($conn, $key);

$sql = "SELECT * FROM tbl_sanpham";

if ($danhmuc_sanpham_id) {
    $sql .= " WHERE danhmuc_sanpham_id = " . intval($danhmuc_sanpham_id);
}

if (!empty($key)) {
    $sql .= ($danhmuc_sanpham_id ? " AND " : " WHERE ") .
    "sanpham_ten LIKE '%$key%'";
}

$sql .= " LIMIT $limit OFFSET $offset";

$result = $conn->query($sql);

$total_sql = "SELECT COUNT(*) FROM tbl_sanpham";

$total_result = $conn->query($total_sql);
$total_count = $total_result->fetch_row()[0];
$total_pages = ceil($total_count / $limit);

?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>PNJ Luxury Jewelry</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html{
    scroll-behavior:smooth;
}

body{
    background:#f7f8fa;
    font-family:'Montserrat',sans-serif;
    overflow-x:hidden;
    color:#111;
}

/* HERO */

.hero{
    width:100%;
    min-height:85vh;

    background:
    linear-gradient(rgba(8,18,40,0.72), rgba(8,18,40,0.72)),
    url('/doan/anh/meocute.jpg');

    background-size:cover;
    background-position:center;

    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    padding:40px 20px;
}

.hero-content{
    max-width:900px;
}

.hero-content h1{
    font-size:90px;
    color:#e8c77a;
    font-family:'Cormorant Garamond', serif;
    letter-spacing:8px;
    margin-bottom:20px;
    animation:fadeUp 1s ease;
}

.hero-content p{
    font-size:20px;
    line-height:1.9;
    color:#f3f3f3;
    animation:fadeUp 1.4s ease;
}

.hero-btn{
    display:inline-block;
    margin-top:35px;
    padding:15px 35px;
    border-radius:50px;

    background:linear-gradient(135deg,#e8c77a,#cda349);

    color:#081228;
    font-weight:700;
    text-decoration:none;

    transition:0.4s;
}

.hero-btn:hover{
    transform:translateY(-4px);
    box-shadow:0 12px 30px rgba(232,199,122,0.4);
}

/* SECTION */

.section-title{
    text-align:center;
    margin:90px 0 50px;
}

.section-title h2{
    font-size:55px;
    color:#081228;
    font-family:'Cormorant Garamond', serif;
    letter-spacing:4px;
}

.section-title p{
    margin-top:15px;
    color:#777;
}

/* PRODUCT */

#wrapper{
    width:92%;
    max-width:1500px;
    margin:auto;
    padding-bottom:100px;
}

.products{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(270px,1fr));
    gap:35px;
    list-style:none;
}

.products li{
    background:white;
    border-radius:25px;
    overflow:hidden;
    transition:0.4s;
    box-shadow:0 8px 30px rgba(0,0,0,0.07);
    border:1px solid rgba(0,0,0,0.05);
    position:relative;
}

.products li:hover{
    transform:translateY(-10px);
    box-shadow:0 18px 40px rgba(201,162,78,0.18);
}

.product-image{
    overflow:hidden;
}

.product-image img{
    width:100%;
    height:330px;
    object-fit:cover;
    transition:0.6s;
}

.products li:hover img{
    transform:scale(1.08);
}

.products-info{
    padding:25px;
    text-align:center;
}

.product-stock{
    font-size:13px;
    color:#777;
    margin-bottom:12px;
}

.product-name{
    font-size:22px;
    color:#081228;
    font-weight:600;
    margin-bottom:15px;
    min-height:60px;
    font-family:'Cormorant Garamond', serif;
}

.old-price{
    color:#999;
    margin-bottom:10px;
    display:block;
}

.product-price{
    font-size:28px;
    font-weight:700;
    color:#c89b3c;
    margin-bottom:25px;
}

.view-btn{
    border:none;
    padding:14px 30px;
    border-radius:50px;

    background:linear-gradient(135deg,#081228,#102c57);

    color:white;
    cursor:pointer;
    font-weight:600;

    transition:0.4s;
}

.view-btn:hover{
    background:linear-gradient(135deg,#c89b3c,#e8c77a);
    color:#081228;
}

/* ABOUT */

.about{
    width:92%;
    max-width:1450px;
    margin:100px auto;

    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(350px,1fr));
    gap:40px;
}

.about-card{
    background:white;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 10px 35px rgba(0,0,0,0.08);
}

.about-card img{
    width:100%;
    height:300px;
    object-fit:cover;
}

.about-content{
    padding:35px;
}

.about-content h3{
    font-size:38px;
    color:#081228;
    margin-bottom:18px;
    font-family:'Cormorant Garamond', serif;
}

.about-content p{
    line-height:1.9;
    color:#555;
}

/* PAGINATION */

.pagination{
    margin-top:60px;
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:10px;
}

.pagination a{
    width:45px;
    height:45px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:50%;
    text-decoration:none;

    background:white;
    color:#081228;
    font-weight:600;

    transition:0.3s;

    box-shadow:0 4px 15px rgba(0,0,0,0.08);
}

.pagination a:hover,
.pagination .active{
    background:#c89b3c;
    color:white;
}

/* CHATBOT */

.chat-toggle{
    position:fixed;
    bottom:25px;
    right:25px;

    width:65px;
    height:65px;

    border-radius:50%;
    background:linear-gradient(135deg,#081228,#c89b3c);

    color:white;
    font-size:30px;

    display:flex;
    justify-content:center;
    align-items:center;

    cursor:pointer;

    z-index:9999;

    box-shadow:0 10px 30px rgba(0,0,0,0.25);
}

.chatbox{
    position:fixed;
    bottom:100px;
    right:25px;

    width:360px;
    max-height:600px;

    background:white;

    border-radius:25px;

    overflow:hidden;

    display:none;

    flex-direction:column;

    box-shadow:0 20px 60px rgba(0,0,0,0.2);

    z-index:9999;
}

.chat-header{
    background:linear-gradient(135deg,#081228,#102c57);
    color:white;
    padding:18px;
    font-weight:600;
    font-size:18px;
}

.chat-messages{
    padding:18px;
    overflow-y:auto;
    height:420px;
    background:#f9fafc;
}

.bot-msg{
    background:#fff;
    padding:12px 14px;
    border-radius:15px;
    margin-bottom:12px;
    line-height:1.6;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.chat-buttons{
    padding:15px;
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    border-top:1px solid #eee;
}

.chat-buttons button{
    border:none;
    padding:10px 14px;
    border-radius:30px;

    background:#081228;
    color:white;

    cursor:pointer;

    transition:0.3s;
}

.chat-buttons button:hover{
    background:#c89b3c;
    color:#081228;
}

/* ANIMATION */

@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(30px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* MOBILE */

@media(max-width:768px){

    .hero-content h1{
        font-size:52px;
        letter-spacing:4px;
    }

    .hero-content p{
        font-size:16px;
    }

    .section-title h2{
        font-size:40px;
    }

    .chatbox{
        width:92%;
        right:4%;
        bottom:90px;
    }

    .product-image img{
        height:280px;
    }
}

</style>

</head>

<body>

<!-- HERO -->

<section class="hero">

    <div class="hero-content">

        <h1>PNJ LUXURY</h1>

        <p>
            Tinh hoa chế tác trang sức hiện đại kết hợp vẻ đẹp sang trọng vượt thời gian.
            Tôn vinh khí chất và đẳng cấp của bạn qua từng thiết kế.
        </p>

        <a href="#wrapper" class="hero-btn">
            KHÁM PHÁ NGAY
        </a>

    </div>

</section>

<!-- ABOUT -->

<section class="about">

    <div class="about-card">

        <img src="/doan/anh/chocute.jpg">

        <div class="about-content">

            <h3>Đẳng Cấp Chế Tác</h3>

            <p>
                PNJ nổi bật với quy trình chế tác tinh xảo, sử dụng công nghệ hiện đại
                kết hợp nghệ thuật thủ công cao cấp tạo nên những tuyệt tác trang sức.
            </p>

        </div>

    </div>

    <div class="about-card">

        <img src="/doan/anh/meocute.jpg">

        <div class="about-content">

            <h3>Luxury Experience</h3>

            <p>
                Không chỉ là sản phẩm, PNJ mang đến trải nghiệm mua sắm sang trọng,
                dịch vụ chuyên nghiệp và chính sách hậu mãi đẳng cấp.
            </p>

        </div>

    </div>

</section>

<!-- PRODUCT TITLE -->

<div class="section-title">

    <h2>BỘ SƯU TẬP TRANG SỨC</h2>

    <p>Thiết kế tinh tế - Sang trọng - Thời thượng</p>

</div>

<!-- PRODUCTS -->

<div id="wrapper">

<ul class="products">

<?php

if ($result->num_rows > 0) {

    while($row = $result->fetch_assoc()) {

        $goc = $row['sanpham_gia'];
        $sale = $goc + (($goc * 10)/100);

?>

<li>

    <div class="product-image">

        <img src="<?php echo $row['images']; ?>">

    </div>

    <div class="products-info">

        <div class="product-stock">
            Còn lại: <?php echo $row['sanpham_soluong']; ?> sản phẩm
        </div>

        <div class="product-name">
            <?php echo $row['sanpham_ten']; ?>
        </div>

        <span class="old-price">
            <del><?php echo number_format($sale,0,',','.'); ?> VNĐ</del>
        </span>

        <div class="product-price">
            <?php echo number_format($row['sanpham_gia'],0,',','.'); ?> VNĐ
        </div>

        <form method="GET" action="chitiet_sanpham.php">

            <input type="hidden"
            name="tbl_sanpham_id"
            value="<?php echo $row['tbl_sanpham_id']; ?>">

            <button class="view-btn">
                Xem Chi Tiết
            </button>

        </form>

    </div>

</li>

<?php

    }

}else{

    echo "Không có sản phẩm.";

}

?>

</ul>

<!-- PAGINATION -->

<div class="pagination">

<?php

for($i=1; $i<=$total_pages; $i++){

    if($i == $page){

        echo '<a class="active" href="?page='.$i.'">'.$i.'</a>';

    }else{

        echo '<a href="?page='.$i.'">'.$i.'</a>';
    }
}

?>

</div>

</div>

<!-- CHATBOT -->

<div class="chat-toggle" onclick="toggleChat()">
💎
</div>

<div class="chatbox" id="chatbox">

    <div class="chat-header">
        PNJ Luxury Assistant
    </div>

    <div class="chat-messages" id="chatMessages">

        <div class="bot-msg">
            Xin chào quý khách ✨
            PNJ có thể hỗ trợ gì cho bạn hôm nay?
        </div>

    </div>

    <div class="chat-buttons">

        <button onclick="sendMsg('Giờ mở cửa')">
            Giờ mở cửa
        </button>

        <button onclick="sendMsg('Khuyến mãi')">
            Khuyến mãi
        </button>

        <button onclick="sendMsg('Bảo hành')">
            Bảo hành
        </button>

        <button onclick="sendMsg('Địa chỉ')">
            Địa chỉ
        </button>

        <button onclick="sendMsg('Kim cương')">
            Kim cương
        </button>

        <button onclick="sendMsg('Vàng 18K')">
            Vàng 18K
        </button>

    </div>

</div>

<script>

function toggleChat(){

    let box = document.getElementById('chatbox');

    if(box.style.display === 'flex'){

        box.style.display = 'none';

    }else{

        box.style.display = 'flex';
    }
}

const replies = {

"Giờ mở cửa":
"PNJ mở cửa từ 8:00 - 22:00 mỗi ngày, kể cả cuối tuần và ngày lễ.",

"Khuyến mãi":
"PNJ đang có ưu đãi giảm đến 30% cho bộ sưu tập vàng trắng và kim cương cao cấp.",

"Bảo hành":
"PNJ hỗ trợ bảo hành làm sạch, đánh bóng và kiểm tra sản phẩm miễn phí.",

"Địa chỉ":
"PNJ có hệ thống cửa hàng trên toàn quốc. Hotline hỗ trợ: 0987724041 - 0982771055.",

"Kim cương":
"Trang sức kim cương PNJ đạt tiêu chuẩn kiểm định chất lượng quốc tế.",

"Vàng 18K":
"Trang sức vàng 18K mang phong cách hiện đại và cực kỳ được ưa chuộng hiện nay."
};

// THÊM 100 MẪU TIN NHẮN

for(let i=1;i<=100;i++){

    replies["Mẫu "+i] =
    "PNJ Luxury xin kính chào quý khách. Đây là tin nhắn tư vấn tự động số "
    + i +
    ". Chúng tôi hỗ trợ tư vấn trang sức, bảo hành, đổi trả, ưu đãi và đặt hàng online.";
}

function sendMsg(text){

    let chat = document.getElementById('chatMessages');

    let userDiv = document.createElement('div');

    userDiv.className = 'bot-msg';

    userDiv.style.background = '#081228';
    userDiv.style.color = 'white';

    userDiv.innerHTML = text;

    chat.appendChild(userDiv);

    let botDiv = document.createElement('div');

    botDiv.className = 'bot-msg';

    botDiv.innerHTML = replies[text] ||
    "PNJ Luxury cảm ơn quý khách đã liên hệ. Chúng tôi sẽ phản hồi sớm nhất.";

    chat.appendChild(botDiv);

    chat.scrollTop = chat.scrollHeight;
}

</script>

</body>
</html>

<?php
include 'footer.php';
$conn->close();
?>