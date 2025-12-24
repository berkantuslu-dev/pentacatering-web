<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penta Catering</title>
    <link rel="stylesheet" href="menuler.css">
    <script src="https://kit.fontawesome.com/947531a5fc.js" crossorigin="anonymous"></script>
    <link rel="icon" href="./pics/logoico.ico" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Quicksand:wght@300..700&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
<!-- 2. Açık Büfe Menüsü -->
<div class="menu-section">
    <div class="menu-left">
        <div class="slider" id="slider2">
            <div class="big-image"><img src="./pics/acikbüfe2.png" alt=""></div>
            <div class="thumbnails">
                <img src="./pics/acikbüfe2.png" onclick="changeImage('slider2', this.src)">
                <img src="./pics/acikbüfe1.jpg" onclick="changeImage('slider2', this.src)">
                
            </div>
        </div>
    </div>

    <div class="menu-right">
        <h2>Açık Büfe Hizmetimiz</h2>
        <p>Etkinliklerinizi, lezzetli ve çeşitli açık büfe seçeneklerimizle taçlandırın. Taze malzemelerle hazırlanan menülerimiz, farklı damak zevklerine hitap eden zengin alternatifler sunar. Nişan, iş toplantısı ya da özel organizasyonlar için ideal olan açık büfe hizmetimiz, profesyonel ekibimiz tarafından özenle sunulur. Etkinliğinizin her anında misafirlerinizi mutlu etmek için bizimle iletişime geçebilirsiniz.</p>
        <a href="https://wa.me/905464782462">Bizimle İletişime Geç</a>
    </div>
</div>
	
	
<!-- 3. Diyet Menüsü -->
<div class="menu-section">
    <div class="menu-left">
        <div class="slider" id="slider3">
            <div class="big-image"><img src="./pics/diyet1.png" alt=""></div>
            <div class="thumbnails">
                <img src="./pics/diyet1.png" onclick="changeImage('slider3', this.src)">
                <img src="./pics/diyet2.png" onclick="changeImage('slider3', this.src)">
                <img src="./pics/diyet3.png" onclick="changeImage('slider3', this.src)">
                <img src="./pics/diyet4.png" onclick="changeImage('slider3', this.src)">
            </div>
        </div>
    </div>

    <div class="menu-right">
        <h2>Pen-Ta Catering Diyet Menüleri</h2>
        <p>Sağlıklı ve dengeli beslenmek isteyenler için özel olarak hazırladığımız diyet menülerimizle lezzetten ödün vermeden formunuzu koruyun! Taze, doğal ve besin değerleri dengelenmiş yemeklerimizle günlük ihtiyacınızı karşılayacak hafif ama doyurucu öğünler sunuyoruz. Pen-Ta ile sağlıklı beslenmek artık daha kolay!</p>
        <a href="https://wa.me/905464782462">Bizimle İletişime Geç</a>
    </div>
</div>	

	<!-- 4. Akşam Yemeği Menüsü -->
<div class="menu-section">
    <div class="menu-left">
        <div class="slider" id="slider4">
            <div class="big-image"><img src="./pics/tabldot1.png" alt=""></div>
            <div class="thumbnails">
                <img src="./pics/tabldot1.png" onclick="changeImage('slider4', this.src)">
                <img src="./pics/tabldot2.png" onclick="changeImage('slider4', this.src)">
                <img src="./pics/tabldot3.png" onclick="changeImage('slider4', this.src)">
            </div>
        </div>
    </div>

    <div class="menu-right">
        <h2>Pen-Ta Günlük Tabldot Menüleri</h2>
        <p>Her gün taze malzemelerle hazırlanan tabldot menülerimizde seçim sizin! Dilediğiniz yemekleri seçerek kişisel zevkinize ve beslenme alışkanlıklarınıza uygun bir öğün oluşturabilirsiniz. Pen-Ta ile lezzet, çeşitlilik ve israfı önleyen akıllı tabldot sistemi bir arada!</p>
        <a href="https://wa.me/905464782462">Bizimle İletişime Geç</a>
    </div>
</div>

	
<!-- 1. Kahvaltı Menüsü -->
<div class="menu-section">
    <div class="menu-left">
        <div class="slider" id="slider1">
            <div class="big-image"><img src="./pics/kahvaltı1.jpg" alt=""></div>
            <div class="thumbnails">
                <img src="./pics/kahvaltı1.jpg" onclick="changeImage('slider1', this.src)">
                <img src="./pics/kahvaltı2.jpg" onclick="changeImage('slider1', this.src)">
                <img src="./pics/kahvaltı3.png" onclick="changeImage('slider1', this.src)">
                <img src="./pics/kahvaltı4.png" onclick="changeImage('slider1', this.src)">
            </div>
        </div>
    </div>

    <div class="menu-right">
        <h2>Pen-Ta Kahvaltı ve Kumanya Hizmeti</h2>
        <p>Güne sağlıklı bir başlangıç yapmak veya pratik bir öğün çözümü arıyorsanız, ön siparişle sunulan kahvaltı ve kumanya hizmetimiz tam size göre! Özenle hazırlanan taze ve doyurucu menülerimizle, günün her anında lezzet ve kaliteyi yanınızda hissedin. Pen-Ta ile her öğün özenle hazırlanır!</p>
        <a href="https://wa.me/905464782462">Bizimle İletişime Geç</a>
    </div>
</div>








    <?php include 'footer.php'; ?>

    <script>
function changeImage(sliderId, imgSrc) {
    document.querySelector(`#${sliderId} .big-image img`).src = imgSrc;
}
</script>
</body>
</html>
