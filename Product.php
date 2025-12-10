<?php

include 'https://valescabakery.com/db_valesca.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product | Valesca Cake & Bakery</title>
    <link href="https://valescabakery.com/Logo.PNG" rel="shortcut icon">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="http://valescabakery.com/valescaa.css">
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
        integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl"
        crossorigin="anonymous"></script>
    <!-- FONT-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@100..900&display=swap" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Frank+Ruhl+Libre:wght@300..900&display=swap" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Frank+Ruhl+Libre:wght@300..900&family=Paytone+One&display=swap"
        rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Frank+Ruhl+Libre:wght@300..900&family=Markazi+Text:wght@400..700&family=Paytone+One&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Spectral:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap"
        rel="stylesheet">
    <style>
        .product img {
            width: 200px;
            height: auto;
        }

        .btn-dark-red {
            background-color: #8B0000;
            color: white;
        }

        .btn-dark-red:hover {
            background-color: #A52A2A;
        }

        .p {
            font-family: museo, serif;
            font-style: normal;
            font-weight: 100;
        }
    </style>
</head>

<body>
    <!-- NAVBAR GACOR-->
    <div id="navbar"></div>
    <main>
        <div class="container mt-4 mb-5 p-4">
            <?php
            $categories = ['brownies', 'cake', 'dessert', 'rotimanis', 'rotimanisbox', 'snack', 'tart'];
            // Koneksi ke MySQL di port 3308
            include 'db_valesca.php';
            $count = 0;

            foreach ($categories as $category) {
                $sql = "SELECT title, link FROM $category LIMIT 5";
                $result = $conn->query($sql);
                $count++;

                if ($result && $result->num_rows > 0) {
                    echo "<div class='category-section text-center section productmenu' id='" . $count . "'style='margin-bottom: 100px;'>";
                    echo "<div class='flex justify-center mb-4'>";
                    echo "<div class='judul-kategori'>";
                    echo "<img src='https://valescabakery.com/Produk/" . ucfirst($category) . ".JPG'>";
                    echo "</div>";
                    echo "</div>";
                    echo "<div class='flex flex-wrap justify-center gap-4'>";
                    while ($row = $result->fetch_assoc()) {
                        echo "<div class='product'>";
                        echo "<img src='https://valescabakery.com/Produk/" . ucfirst($category) . "/" . $row['link'] . "' alt='" . $row['title'] . "' class='mx-auto mb-1' style='width: 220px; height: 170px;'>";
                        echo "<h3 class='text-xl mt-4 mb-4 spectral-semibold'>" . $row['title'] . "</h3>";
                        echo "</div>";
                    }
                    echo "</div>";
                    echo "<div class='container text-center my-5'>";
                    echo "<div class='position-relative' style='z-index: 0;'>";
                    echo "<hr class='position-absolute w-100' style='top: 44px; z-index: -1; background-color: #5f1919;'>";
                    echo "<a href='https://valescabakery.com/Produk/" . ucfirst($category) . "/" . ucfirst($category) . "' class='btn btn-dark-red mt-4 pl-3 pr-3 rounded-pill position-relative'>View More</a>";
                    echo "</div>";
                    echo "</div>";
                    echo "</div>";
                }
            }
            $conn->close();
            ?>
        </div>
    </main>

    <!-- Footer -->
    <div id="footer"></div>
    <script>
        window.addEventListener('scroll', function () {
            var sections = document.querySelectorAll('.section');

            sections.forEach(function (section) {
                section.classList.add('not-show');
                var sectionTop = section.getBoundingClientRect().top;
                var windowHeight = window.innerHeight;


                if (sectionTop < windowHeight - 170) {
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
    <script src="valescaa.js"></script>
    <script src="navbar.js"></script>
</body>

</html>