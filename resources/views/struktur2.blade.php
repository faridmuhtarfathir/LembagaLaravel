<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UIN Sunan Gunung Djati Bandung</title>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Caslon+Text:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Elsie&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&amp;display=swap" rel="stylesheet"/>

    <link rel="icon" href="images/logoset.png" type="image/png">

    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!--header-->
    <!-- Navbar -->
  @include('components.navbarview')

    <main class="contentstr">
        <h1 class="title-sectionstr">PIMPINAN FAKULTAS</h1>
        
        <section class="namestr">
            <img src="https://placehold.co/100x150" alt="image" class="name-img">
            <div class="name-infostr">
                <h2>Fakultas Ushuludin</h2>
                <p>Prof. Dr. Wahyudin Darmalaksana, M.Ag</p>
            </div>
        </section>
        
        <section class="namestr">
            <img src="https://placehold.co/100x150" alt="ketua" class="name-img">
            <div class="name-infostr">
                <h2>Fakultas Tarbiyah dan Keguruan</h2>
                <p>H. Fakry Hamdani, SS., M.Hum., Ph.D., </p>
            </div>
        </section>

        <section class="namestr">
            <img src="https://placehold.co/100x150" alt="struktur" class="name-img">
            <div class="name-infostr">
                <h2>Fakultas Syariah dan Hukum</h2>
                <p>Prof. Dr. H. Fauzan Ali Rasyid, M.Si</p>
            </div>
        </section>
        
        <section class="namestr">
            <img src="https://placehold.co/100x150" alt="struktur" class="name-img">
            <div class="name-infostr">
                <h2>Fakultas Dakwah dan Komunikasi</h2>
                <p>Prof. Dr. H. Enjang AS., M.Si., M.Ag.,</p>
            </div>
        </section>

        <section class="namestr">
            <img src="https://placehold.co/100x150" alt="struktur" class="name-img">
            <div class="name-infostr">
                <h2>Fakultas Adab dan Humaniora</h2>
                <p>Dr. H. Dedi Supriadi, S.Ag, M.Hum., </p>
            </div>
        </section> 
        
        <section class="namestr">
            <img src="https://placehold.co/100x150" alt="struktur" class="name-img">
            <div class="name-infostr">
                <h2>Fakultas Psikologi</h2>
                <p>Prof. Dr. Hj. Ulfiah, M.Si., </p>
            </div>
        </section>

        <section class="namestr">
            <img src="https://placehold.co/100x150" alt="struktur" class="name-img">
            <div class="name-infostr">
                <h2>Fakultas Saintek</h2>
                <p>Dr. Hj. Hasniah Aliah, M.Si.,</p>
            </div>
        </section> 

        <section class="namestr">
            <img src="https://placehold.co/100x150" alt="struktur" class="name-img">
            <div class="name-infostr">
                <h2>Fakultas Ilmu Sosial dan Ilmu Politik</h2>
                <p>Prof. Ahmad Ali Nurdin, MA., Ph.D., </p>
            </div>
        </section> 

        <section class="namestr">
            <img src="https://placehold.co/100x150" alt="struktur" class="name-img">
            <div class="name-infostr">
                <h2>Fakultas Ekonomi dan Bisnis Islam</h2>
                <p>Dr. H. Dudang Gojali, S.Ag., M.Ag.,</p>
            </div>
        </section> 
        
        
        <div class="linksstr">
            <h5>Lihat Lainnya:</h5>
            <a href="struktur">Pimpinan</a>
        </div>
    </main>

    
  <!--footer-->
  <footer class="footer">
    <div class="footer-left">
        <img src="images/logo.png" alt="Logo UIN">
    </div>

    <div class="footer-center">
        <p>Jl. A.H. Nasution No. 105, <br> Cibiru, Bandung 40614</p>
        <p class="footer-copyright">&copy; 2025 - UIN SGD Bandung</p>
    </div>
  
    <div class="footer-right">
        <p class="footer-about">Sosial Media</p>
        <div class="social-icons">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
        </div>
        <p>Email: <a>info@uinsgd.ac.id</a></p>
        <p>(022)7800525</p>
    </div>
</footer>

<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>
