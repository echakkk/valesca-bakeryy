<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promo | Valesca Cake & Bakery</title>
    <link href="Logo.PNG" rel="shortcut icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="valescaa.css">
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
        integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl"
        crossorigin="anonymous"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@100..900&display=swap" rel="stylesheet">
</head>

<body class="promo-page">
    <!-- NAVBAR GACOR-->
    <div id="navbar"></div>
    <section class="hero utama align-items-start flex-column section">
        <div class="container py-5 d-flex justify-content-center">
            <img src="http://valescabakery.com/Promo/Info/IMG_4583.JPG" class="mr-4 promoimg">
            <img src="http://valescabakery.com/Promo/Info/IMG_4584.JPG" class="ml-4 promoimg">
        </div>
        <div class="container py-5 d-flex justify-content-center">
            <img src="http://valescabakery.com/Promo/Info/IMG_4585.JPG" class="mr-4 promoimg">
            <img src="http://valescabakery.com/Promo/Info/IMG_4589.JPG" class="ml-4 promoimg">
        </div>
        <div class="container py-5 d-flex justify-content-center">
            <img src="http://valescabakery.com/Promo/Info/IMG_4592.JPG" class="mr-4 promoimg">
            <img src="http://valescabakery.com/Promo/Info/IMG_4596.JPG" class="ml-4 promoimg">
        </div>
        <div class="container py-5 d-flex justify-content-center">
            <img src="http://valescabakery.com/Promo/Info/IMG_4599.JPG" class="mr-4 promoimg">
            <img src="http://valescabakery.com/Promo/Info/IMG_4600.JPG" class="ml-4 promoimg">
        </div>
        <div class="container py-5 d-flex justify-content-center">
            <img src="http://valescabakery.com/Promo/Info/IMG_4601.JPG" class="mr-4 promoimg">
            <img src="http://valescabakery.com/Promo/Info/IMG_4605.JPG" class="ml-4 promoimg">
        </div>
        <div class="container py-5 d-flex justify-content-center">
            <img src="http://valescabakery.com/Promo/Info/IMG_4608.JPG" class="mr-4 promoimg">
            <img src="http://valescabakery.com/Promo/Info/IMG_4613.JPG" class="ml-4 promoimg">
        </div>
        <div class="container py-5 d-flex justify-content-center">
            <img src="http://valescabakery.com/Promo/Info/IMG_4617.JPG" class="mr-4 promoimg">
            <img src="http://valescabakery.com/Promo/Info/IMG_4618.JPG" class="ml-4 promoimg">
        </div>
        <div class="container py-5 d-flex justify-content-center">
            <img src="http://valescabakery.com/Promo/Info/IMG_4627.JPG" class="mr-4 promoimg">
            <img src="http://valescabakery.com/Promo/Info/IMG_4631.JPG" class="ml-4 promoimg">
        </div>
        <div class="container py-5 d-flex justify-content-center">
            <img src="http://valescabakery.com/Promo/Info/IMG_4634.JPG" class="mr-4 promoimg">
        </div>
    </section>
    <!-- Footer -->
    <div id="footer"></div>
    <!-- Bootstrap JS -->
    <script>
        window.addEventListener('scroll', function () {
            var sections = document.querySelectorAll('.section');
            sections.forEach(function (section) {
                section.classList.add('not-show');
                var sectionTop = section.getBoundingClientRect().top;
                var windowHeight = window.innerHeight;
                if (sectionTop < windowHeight + 200) {
                    section.classList.add('show');
                    section.classList.remove('not-show');
                } else {
                    section.classList.remove('show');
                    section.classList.add('not-show');
                }
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="navbar.js"></script>
</body>

</html>