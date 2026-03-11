<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>JKT48 - News</title>
  <link rel="stylesheet" href="CSS/news.css">
  <link rel="stylesheet" href="CSS/skrol.css">
  <link rel="icon website" type="ico" href="IMG/favicon.ico">
</head>
<body>
  <!-- Header -->
  <?php include 'header.php'; ?>

  <!-- Page Title -->
  <section class="page-title">
    <div class="container">
      <h1>NEWS</h1>
    </div>
  </section>

  <!-- News Content -->
  <div class="container">
    <div class="content-wrapper">
      <div class="news-section">
        
        <div class="news-list">
          <!-- News Item 1 -->
          <div class="news-item">
            <div class="news-image" style="background-image: url('IMG/NEWS/news1.jpg')"></div>
            <div class="news-content">
              <div class="news-date">26 Januari 2025</div>
              <h3 class="news-title">Pengumuman Mengenai #KuSangatSuka Exclusive Showcase</h3>
              <p class="news-excerpt">Pada tanggal 15 Desember 2024, kita telah bersama-sama merayakan ulang tahun JKT48 ke-13 dalam acara JKT48 13th Anniversary Concert bertajuk “WONDERLAND.”....</p>
              <a href="#" class="read-more">Read More →</a>
            </div>
          </div>
          
          <!-- News Item 2 -->
          <div class="news-item">
            <div class="news-image" style="background-image: url('IMG/Setlist/twt.jpeg')"></div>
            <div class="news-content">
              <div class="news-date">28 Januari 2025</div>
              <h3 class="news-title">Pengumuman Mengenai Pertunjukan Perdana “Te wo Tsunaginagara” oleh JKT48</h3>
              <p class="news-excerpt">“Te wo Tsunaginagara” (Sambil Menggandeng Erat Tanganku) merupakan setlist pertama dari team T JKT48....</p>
              <a href="#" class="read-more">Read More →</a>
            </div>
          </div>
          
          <!-- News Item 3 -->
          <div class="news-item">
            <div class="news-image" style="background-image: url('IMG/NEWS/news3png.png')"></div>
            <div class="news-content">
              <div class="news-date">24 November 2024</div>
              <h3 class="news-title">Informasi Peraturan dan Timetable JKT48 26th Single Personal Meet and Greet Festival</h3>
              <p class="news-excerpt">JKT48 akan kembali mengadakan JKT48 26th Single Personal Meet & Greet Festival pada tanggal 8 Februari 2025 di ICE Indonesia, BSD City, Tangerang....</p>
              <a href="#" class="read-more">Read More →</a>
            </div>
          </div>
          
          <!-- News Item 4 -->
          <div class="news-item">
            <div class="news-image" style="background-image: url('IMG/NEWS/news4.jpg')"></div>
            <div class="news-content">
              <div class="news-date">14 Maret 2025</div>
              <h3 class="news-title">Pengumuman Mengenai 11th Anniversary Generasi 3 JKT48 Party!</h3>
              <p class="news-excerpt">We are excited to announce the dates for our upcoming Fan Meeting Tour 2025! JKT48 will be visiting 8 cities across Indonesia, providing fans with an opportunity to meet their favorite members...</p>
              <a href="#" class="read-more">Read More →</a>
            </div>
          </div>
        </div>
        
        <!-- Pagination -->
        <div class="pagination">
          <a href="#" class="active">1</a>
        </div>
      </div>
      
      <!-- Sidebar -->
      <div class="sidebar">
        
        <!-- Recent News -->
        <div class="news-categories">
          <h3>RECENT NEWS</h3>
          <ul class="category-list">
            <li><a href="#">Pengumuman Mengenai #KuSangatSuka Exclusive Showcase</a></li>
            <li><a href="#">Pengumuman Mengenai Pertunjukan Perdana “Te wo Tsunaginagara” oleh JKT48</a></li>
            <li><a href="#">Informasi Peraturan dan Timetable JKT48 26th Single Personal Meet and Greet Festival</a></li>
            <li><a href="#">Pengumuman Mengenai 11th Anniversary Generasi 3 JKT48 Party!</a></li>
          </ul>
        </div>
        
        <!-- Archive -->
        <div class="news-categories">
          <h3>ARCHIVES</h3>
          <ul class="category-list">
            <li><a href="#">2025 <span class="category-count">4</span></a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>

 <!-- Footer -->
  <?php include 'footer.php'; ?>

  <div class="modal-overlay" id="newsModal">
    <div class="modal-container">
      <div class="modal-header">
        <h2 class="modal-title" id="modalTitle">News Title</h2>
        <button class="modal-close" id="modalClose">&times;</button>
      </div>
      <div class="modal-body">
        <div class="modal-image" id="modalImage" style="background-image: url('/api/placeholder/800/400')"></div>
        <div class="modal-date" id="modalDate">March 20, 2025</div>
        <div class="modal-content" id="modalContent">
          <!-- Content will be loaded dynamically -->
        </div>
      </div>
    </div>
  </div>

  <script src="JS/news.js"></script>
</body>
</html>