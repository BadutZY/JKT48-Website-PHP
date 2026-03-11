<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>JKT48 - Theater</title>
  <link rel="stylesheet" href="CSS/theater.css">
  <link rel="stylesheet" href="CSS/skrol.css">
  <link rel="icon website" type="ico" href="IMG/favicon.ico">
</head>
<body>
  <!-- Header (same as index.html) -->
  <?php include 'header.php'; ?>

  <!-- Theater Main Content -->
  <main class="container">
    <section class="theater-section">
      <div class="section-title">
        <h2>JKT48 THEATER</h2>
      </div>

      <div class="theater-location">
        <div class="theater-image">
          <a href="IMG/THEATER/teater1.jpg" target="_blank"><img src="IMG/THEATER/teater1.jpg" alt="JKT48 Theater Interior"></a> 
          <a href="IMG/THEATER/teater2.jpg" target="_blank"><img src="IMG/THEATER/teater2.jpg" alt="JKT48 Theater Interior"></a>
        </div>
        <div class="theater-address">
          <h3 style="color: #cf0000; margin-bottom: 15px;">Theater Location</h3>
          <p><strong>Address:</strong><br>
          JKT48 Theater<br>
          Mall FX Sudirman, 4th Floor<br>
          Jl. Jenderal Sudirman, Kav. 52-53<br>
          Senayan, Kebayoran Baru<br>
          Jakarta Selatan 12190, Indonesia</p>
          <br>
          <p><strong>Petunjuk:</strong><br>
          <br>
          Mobil:<br>
          Dekat dengan Stadion Gelora Bung Karno<br>
          <br>
          Transjakarta:<br>
          Berhenti di Halte Gelora Bung Karno</p>

          <iframe 
            class="google-map" 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d495.78702285041976!2d106.80398704295689!3d-6.2246231046720215!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f14e455ccd9f%3A0xd635e33c7c001b3d!2sFX%20Sudirman!5e0!3m2!1sid!2sid!4v1750134988900!5m2!1sid!2sid" 
            allowfullscreen="" 
            loading="lazy">
          </iframe>
        </div>
      </div>

      <div class="theater-schedule">
        <div class="section-title">
          <h2>UPCOMING THEATER SHOWS</h2>
        </div>
        <table>
          <thead>
            <tr>
              <th>Date</th>
              <th>Team</th>
              <th>Time</th>
              <th>Venue</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>5 Februari 2025</td>
              <td>Pajama Drive</td>
              <td>19:00 WIB</td>
              <td>JKT48 Theater</td>
              <td style="color: #cf0000; font-weight: bold;">Tickets Available</td>
            </tr>
            <tr>
              <td>6 Februari 2025</td>
              <td>Cara Meminum Ramune</td>
              <td>19:00 WIB</td>
              <td>JKT48 Theater</td>
              <td style="color: #cf0000; font-weight: bold;">Tickets Available</td>
            </tr>
            <tr>
              <td>9 Februari 2025</td>
              <td>Ingin Bertemu</td>
              <td>16:00 WIB</td>
              <td>JKT48 Theater</td>
              <td style="color: #cf0000; font-weight: bold;">Tickets Available</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="ticket-info">
        <a href="schedule.html" class="ticket-button">VIEW FULL SCHEDULE</a>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <?php include 'footer.php'; ?>

  <script src="JS/theater.js"></script>
</body>
</html>
