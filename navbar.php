<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="./navbar.css">
</head>
<body>
    <div class="top">

    <nav class="navbar">
        <img class="logo" src="./pics/logo.png" alt="Logo">
        <div class="menu-container">
        <ul class="menu" id="menu">
            <li><a href="./index.php">Ana Sayfa</a></li>
            <li><a href="./hakkimizda.php">Hakkımızda</a></li>
            <li><a href="./menuler.php">Menülerimiz</a></li>
            <li><a href="./galery.php">Galeri</a></li>
            <li><a href="iletisim.php">İletişim</a></li>
        </ul>
    </div>
        <div class="social-icons">
            <a href="https://www.facebook.com/profile.php?id=61573399653502"><i class="fa-brands fa-facebook"></i></a>
            <a href="https://www.instagram.com/pentacatering/"><i class="fa-brands fa-instagram"></i></a>
            <a href="https://wa.me/905464782462"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
        <div class="menu-icon" id="menu-icon">
            <i class="fa-solid fa-bars"></i>
        </div>
    </nav>
 
    </div>
 
    <script>
        const menuIcon = document.getElementById('menu-icon');
        const menu = document.getElementById('menu');
        
        menuIcon.addEventListener('click', () => {
            menu.classList.toggle('active');
            if (menu.classList.contains('active')) {
                menuIcon.innerHTML = '<i class="fa-solid fa-x"></i>';
            } else {
                menuIcon.innerHTML = '<i class="fa-solid fa-bars"></i>';
            }
        });
    </script>
</body>
</html>
