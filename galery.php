<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Torbalı'daki uzman psikolojik danışmanlık hizmetleri hakkında bilgi edinin. Terapi türleri, yaygın ruh sağlığı sorunları, çocuk ve aile terapisi konularında detaylar öğrenin.">
    <meta name="keywords" content="Torbalı Psikolog, Torbalı en iyi Psikolog  , Psikoterapi Torbalı İzmir, Çocuk terapisi Torbalı İzmir, Aile terapisi Torbalı İzmir, Kaygı tedavisi Torbalı İzmir">
    <link rel="stylesheet" href="galery.css"> <!-- CSS dosyanızı buraya ekleyin -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="icon" href="./pics/logoico.ico" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Quicksand:wght@300..700&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
    <title>Penta Catering</title>
</head>
<body>
<?php include 'navbar.php'; ?>


<div class="gallery">
    <div class="gallery-item">
        <img src="./pics/acikbüfe1.jpg" alt="fotoğraf1">
        <div class="title">Fotoğraf</div>
    </div>
    <div class="gallery-item">
        <img src="./pics/acikbüfe2.png" alt="fotoğraf1">
        <div class="title">Fotoğraf</div>
    </div>
    <div class="gallery-item">
        <img src="./pics/diyet1.png" alt="fotoğraf1">
        <div class="title">Fotoğraf</div>
    </div>
    <div class="gallery-item">
        <img src="./pics/diyet2.png" alt="fotoğraf1">
        <div class="title">Fotoğraf</div>
    </div>
	<div class="gallery-item">
        <img src="./pics/diyet3.png" alt="fotoğraf1">
        <div class="title">Fotoğraf</div>
    </div>
	<div class="gallery-item">
        <img src="./pics/diyet4.png" alt="fotoğraf1">
        <div class="title">Fotoğraf</div>
    </div>
	<div class="gallery-item">
        <img src="./pics/kahvaltı1.jpg" alt="fotoğraf1">
        <div class="title">Fotoğraf</div>
    </div>
	<div class="gallery-item">
        <img src="./pics/kahvaltı2.jpg" alt="fotoğraf1">
        <div class="title">Fotoğraf</div>
    </div>
	<div class="gallery-item">
        <img src="./pics/kahvaltı3.png" alt="fotoğraf1">
        <div class="title">Fotoğraf</div>
    </div>
	<div class="gallery-item">
        <img src="./pics/kahvaltı4.png" alt="fotoğraf1">
        <div class="title">Fotoğraf</div>
    </div>
	<div class="gallery-item">
        <img src="./pics/tabldot1.png" alt="fotoğraf1">
        <div class="title">Fotoğraf</div>
    </div>
	<div class="gallery-item">
        <img src="./pics/tabldot2.png" alt="fotoğraf1">
        <div class="title">Fotoğraf</div>
    </div>
	<div class="gallery-item">
        <img src="./pics/tabldot3.png" alt="fotoğraf1">
        <div class="title">Fotoğraf</div>
    </div>
    
    <!-- İstediğiniz kadar fotoğraf ekleyin -->
</div>

<div class="fullscreen-viewer">
    <span class="arrow left">&#10094;</span>
    <img src="" alt="Tam Ekran Fotoğrafı">
    <div class="fullscreen-title"></div>
    <span class="arrow right">&#10095;</span>
    <span class="close">&times;</span>
</div>

<?php include('footer.php'); ?>

<script>
 const galleryItems = document.querySelectorAll('.gallery-item');
const fullscreenViewer = document.querySelector('.fullscreen-viewer');
const fullscreenImage = fullscreenViewer.querySelector('img');
const fullscreenTitle = fullscreenViewer.querySelector('.fullscreen-title');
const closeBtn = fullscreenViewer.querySelector('.close');
const leftArrow = fullscreenViewer.querySelector('.arrow.left');
const rightArrow = fullscreenViewer.querySelector('.arrow.right');

let currentIndex;

galleryItems.forEach((item, index) => {
    item.addEventListener('click', () => {
        fullscreenViewer.style.display = 'flex';
        fullscreenImage.src = item.querySelector('img').src;
        fullscreenTitle.textContent = item.querySelector('.title').textContent;
        currentIndex = index;
    });
});

function showImage(index) {
    if (index < 0) {
        currentIndex = galleryItems.length - 1;
    } else if (index >= galleryItems.length) {
        currentIndex = 0;
    } else {
        currentIndex = index;
    }
    fullscreenImage.src = galleryItems[currentIndex].querySelector('img').src;
    fullscreenTitle.textContent = galleryItems[currentIndex].querySelector('.title').textContent;
}

rightArrow.addEventListener('click', () => {
    showImage(currentIndex + 1);
});

leftArrow.addEventListener('click', () => {
    showImage(currentIndex - 1);
});

closeBtn.addEventListener('click', () => {
    fullscreenViewer.style.display = 'none';
});

// Ekranda fotoğraf dışındaki bir yere tıklanarak galeriye dönülmesi
fullscreenViewer.addEventListener('click', (e) => {
    // Eğer tıklama fotoğraf veya başlık dışında bir yere yapılırsa, galeriye dön
    if (e.target === fullscreenViewer) {
        fullscreenViewer.style.display = 'none';
    }
});

document.addEventListener('keydown', (e) => {
    if (fullscreenViewer.style.display === 'flex') {
        if (e.key === 'ArrowRight') {
            showImage(currentIndex + 1);
        } else if (e.key === 'ArrowLeft') {
            showImage(currentIndex - 1);
        } else if (e.key === 'Escape') {
            fullscreenViewer.style.display = 'none';
        }
    }
});


</script>
</body>
</html>