<!DOCTYPE html>
<html lang="id">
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
  <!-- Navbar -->
  @include('components.navbarview')


<!--hero-->
  <section class="hero">
    <img src="" alt="">
    <div class="overlay"></div>
    <div class="hero-content">
        <h2>UIN BANDUNG</h2>
        <h2>BACKGROUND</h2>
    </div>
  </section>

   <!--profile-->
  <div class="container">
    <div class="section">
      <div class="card green-card">
        <div class="card-icon">
          <i class="fas fa-bullseye"></i>
        </div>
        <h3>VISI MISI &amp; TUJUAN</h3>
        <p>"Penguatan Penelitian dan Pengabdian kepada Masyarakat" Mengelola lembaga secara profesional, 
          transparan, dan akuntabel, Mengelola penelitian dengan memperhatikan peningkatan mutu,
          perluasan diversifikasi pendekatan, dan penguatan signifikasi sosial hasil penelitian,
          Mengelola pengabdian kepada masyarakat berbasis kompetensi, tematik, lintas sektoral, dan interdisipliner</p>
            <a href="visimisi">Learn More</a>
      </div>
      <div class="card blue-card">
        <div class="card-icon">
          <i class="fas fa-book"></i>
        </div>
        <h3>SEJARAH</h3>
        <p>IAIN SGD Bandung didirikan pada tanggal 8 April 1968 M bertepatan dengan 10 Muharram 1388 H berdasarkan Keputusan Menteri Agama RI Nomor 56 Tahun 1968. Kehadiran IAIN Sunan Gunung Djati Bandung merupakan hasil perjuangan para tokoh umat Islam Jawa Barat. Dimulai pada tahun 1967, sejumlah tokoh masyarakat, alim ulama, dan cendekiawan Muslim Jawa Barat yang diprakarsai oleh K. H. Anwar Musaddad, K.H. A. Muiz, K.H. R. Sudja’i, dan Arthata dengan persetujuan KDH Jawa Barat, mereka membentuk Panitia Perizinan Pendirian IAIN di Jawa Barat. Panitia tersebut kemudian disahkan oleh Menteri Agama RI dengan SK-MA No. 128 Tahun 1967. </p>
        <a href="sejarah">Learn More</a>
      </div>
      <div class="card green-card">
        <div class="card-icon">
          <i class="fas fa-sitemap"></i>
        </div>
        <h3>STRUKTUR</h3>
        <p>Pemimpin Visoner, Masa Depan Unggul: Profil Kepemimpinan di UIN Sunan Gunung Djati Bandung</p>
        <a href="struktur">Learn More</a>
      </div>
  </div>
  </div>
  <!--end profile-->

  <!--pusat-->
  <div class="pusat-section">
    <h2>Pusat -Pusat</h2>
    <a href="puslitpen">
      <div class="pusat-cards">
      <div class="pusat-card">
       <img alt="Classroom with empty chairs and desks" src="https://storage.googleapis.com/a1aa/image/q1P43vupUnbJJZEyJEnJ0UlRec1LoXA9k3cIttC84tfAyNoTA.jpg" style="height: 200px; width: 240px; object-fit: cover;"/>
       <h3>PUSLITPEN</h3>
       <p>Pusat Penelitian dan Penerbitan</p>
      </div>
    </a>
    
    <a href="pkm">
      <div class="pusat-card">
        <img alt="Library center with bookshelves" src="https://storage.googleapis.com/a1aa/image/ablq5og3Uno9GVlrjrgzvHWYLf7OAy7nVtAt4YLlf8cCyNoTA.jpg" style="height: 200px; width: 240px; object-fit: cover;"/>
        <h3>PKM</h3>
        <p>Pusat Pengabdian Kepada Masyarakat</p>
      </div>
    </a>
      
    <a href="pgsa">
      <div class="pusat-card">
        <img alt="Computer lab with multiple monitors" src="https://storage.googleapis.com/a1aa/image/HcIACeAcKAW1JqquTCM7MDYc6ke9qgH1FMv0MR40LiqfjbQnA.jpg" style="height: 200px; width: 240px; object-fit: cover;"/>
        <h3>PGSA</h3>
        <p>Pusat Studi Gender dan Anak</p>
       </div>
    </a>
      </div>
    </div>
 </div>
<!--end pusat-->
  
<!-- Berita -->
<div class="containernews">
  <!-- Video Section -->
  <div class="sectionnews">
    <h2>Campus Video</h2>
    <hr />
    <div class="video-container">
      <iframe width="560" height="315" src="https://www.youtube.com/embed/yprwfSH4h9c?si=u7luHMHU-PykvPo0" 
              title="YouTube video player" 
              frameborder="0" 
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
              referrerpolicy="strict-origin-when-cross-origin" 
              allowfullscreen>
      </iframe>
    </div>
  </div>

  <!-- Berita Terbaru -->
  <div class="sectionnews">
    <h2>Berita Terbaru</h2>
    <hr />
    @foreach ($berita_terbaru as $item)
      <a href="{{ url('contentberita/' . $item->id) }}">
        <div class="news-item">
          @if ($item->image)
            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" height="80" />
          @else
            <img src="{{ asset('images/default.jpg') }}" alt="Default Image" height="80" />
          @endif
          <div>
            <div class="date">
              {{ $item->date ? \Carbon\Carbon::parse($item->date)->format('d/m/Y') : 'Tanggal tidak tersedia' }}
            </div>
            <div class="title">{{ $item->title ?? 'Judul tidak tersedia' }}</div>
          </div>
        </div>
      </a>
    @endforeach
    <a class="read-more" href="{{ url('beritaslide') }}">
      Berita Selengkapnya
      <i class="fas fa-arrow-right"></i>
    </a>
  </div>
</div>

<!-- Footer -->
<footer class="footer">
  <div class="footer-left">
    <img src="images/logo.png" alt="Logo UIN" />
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
    <p>Email: <a href="mailto:lp2m@uinsgd.ac.id">lp2m@uinsgd.ac.id</a></p>
    <p>(022) 7800525</p>
  </div>
</footer>

<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
