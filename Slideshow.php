<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slideshow CSS</title>
    <style>
    .slideshow-container {
    width: 100%;
    max-width: 100vw;
    height: 80vh;
    position: relative;
    overflow: hidden;

}

.slide {
    position: absolute;
    width: 100%;
    height: 100%;
    opacity: 1;
    transition: opacity 1s ease-in-out;
}

.slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

@keyframes slideshow {
    20% { opacity: 1; }
    33.33% { opacity: 0; }
    66.66% { opacity: 0; }
    100% { opacity: 1; }
}

.slide:nth-child(1) {
    animation: slideshow 9s infinite;
    animation-delay: 6s;
}

.slide:nth-child(2) {
    animation: slideshow 9s infinite;
    animation-delay: 3s;
}

.slide:nth-child(3) {
    animation: slideshow 9s infinite;
    animation-delay: 0s; 
}

    </style>
</head>
<body>
    <div class="slideshow-container">
        <div class="slideshow">
            <div class="slide">
                <img src="a1.jpg" alt="">
            </div>
            <div class="slide">
                <img src="a2.jpg" alt="">
            </div>
            <div class="slide">
                <img src="a4.jpg" alt="">
            </div>
        </div>
    </div>
</body>
</html>
