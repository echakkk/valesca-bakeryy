<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Valesca Cake & Bakery</title>
    <link href="https://valescabakery.com/Logo.PNG" rel="shortcut icon" type="image/x-icon">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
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
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Spectral:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap"
        rel="stylesheet">
</head>

<body class="aboutus-page">
    <!-- NAVBAR GACOR-->
    <div id="navbar"></div>
    <!-- Content Section -->

    <section class="d-flex justify-content-center aboutus section">
        <div class="div-parent">
            <div class="d-flex justify-content-start div-p1">
                <img src="http://valescabakery.com/Logo-AboutUs.png" id="logo-about">
                <img src="http://valescabakery.com/RotiAboutUs.png" id="roti-about">
            </div>
            <div class="div-p2">
                <div class="box"></div>
                <h4 class="spectral-medium">Valesca Bakery adalah toko roti yang berdiri pada 12 Agustus 2013
                    di
                    Kota Ambarawa. Toko roti ini menjual berbagai jenis roti manis serta kue tart . Valesca Cake
                    & Bakery memberikan layanan terbaik dengan terbuat dari bahan - bahan pilihan, dibuat oleh tangan
                    berpengalaman, serta telah dipercaya oleh banyak kalangan
                </h4>
                <br>

                <h4 class="spectral-medium">
                    Berawal dari outlet pertama di JL. Jendral Sudirman, kini Valesca Cake & Bakery memiliki satu cabang
                    dikota yang sama yaitu di Jl. R.A Kartini. Dengan
                    semakin besarnya kepercayaan masyarakat kepada kami, sehingga dari tahun ke tahun kami terus
                    berinovasi untuk memberikan produk dan pelayanan terbaik.
                </h4>
                <br>
                <h4 class="spectral-medium">
                    Dengan kesadaran bahwa pelayanan terbaik menjadi modal utama Valesca Cake & Bakery, maka pada tahun
                    2020 kami
                    berinovasi untuk memudahkan pembelian kami melalui dalam hal Pengiriman. kami memberikan
                    program untuk mendekatkan dan memudahkan pembeli dengan menghadirkan produk kami langsung
                    kedepan rumah anda dan anda bisa membeli tanpa harus datang ke outlet kami.
                    Valesca Cake & Bakery hadir untuk memberikan produk roti yang berkualitas dengan harga terjangkau.
                </h4>
            </div>
        </div>
    </section>
    <div id="aboutus-carousel"></div>
    
    <!-- Footer -->
    <div id="footer"></div>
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
    <script>
            // Memeriksa ukuran layar
            if (window.innerWidth <= 768) {
                fetch('https://valescabakery.com/Aboutus/Mobile.html')
                    .then(response => response.text())
                    .then(data => {
                        document.getElementById('aboutus-carousel').innerHTML = data;
                    })
                    .catch(error => console.error('Error loading the footer:', error));
            } else {
                fetch('https://valescabakery.com/Aboutus/Desktop.html')
                    .then(response => response.text())
                    .then(data => {
                        document.getElementById('aboutus-carousel').innerHTML = data;
                    })
                    .catch(error => console.error('Error loading the footer:', error));
            }
        
    </script>
    <script src="https://valescabakery.com/navbar.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>