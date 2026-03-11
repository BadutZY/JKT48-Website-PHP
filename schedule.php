<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>JKT48 - Schedule</title>
  <link rel="stylesheet" href="CSS/schedule.css">
  <link rel="stylesheet" href="CSS/skrol.css">
  <link rel="icon website" type="ico" href="IMG/favicon.ico">
</head>
<body>
  <!-- Header -->
  <?php include 'header.php'; ?>

  <!-- Main Schedule Section -->
  <section class="container">
    <div class="section-title">
      <h2>JKT48 SCHEDULE</h2>
    </div>

    <div class="schedule-filter">
      <button class="active" data-filter="all">All Events</button>
      <button data-filter="theater">Theater Shows</button>
      <button data-filter="event">MNG Events</button>
      <button data-filter="release">Concert</button>
    </div>

    <div class="schedule-table">
      <table>
        <thead>
          <tr>
            <th>Date</th>
            <th>Event</th>
            <th>Time</th>
            <th>Venue</th>
            <th>Type</th>
          </tr>
        </thead>
        <tbody>
          <tr data-type="theater">
            <td>5 Februari 2026</td>
            <td>Pajama Drive</td>
            <td>19:00 WIB</td>
            <td>JKT48 Theater</td>
            <td>Theater Show</td>
          </tr>
          <tr data-type="theater">
            <td>6 Maret 2026</td>
            <td>Cara Meminum Ramune</td>
            <td>19:00 WIB</td>
            <td>JKT48 Theater</td>
            <td>Theater Show</td>
          </tr>
          <tr data-type="theater">
            <td>9 Maret 2026</td>
            <td>Pertaruhan Cinta</td>
            <td>19:00 WIB</td>
            <td>JKT48 Theater</td>
            <td>Theater Show</td>
          </tr>
          <tr data-type="theater">
            <td>13 Maret 2026</td>
            <td>Sambil Memegang Erat Tanganku</td>
            <td>19:00 WIB</td>
            <td>JKT48 Theater</td>
            <td>Theater Show</td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>

  <main class="container">
    <section class="theater-section">
      <div class="ticket-info">
        <h3 style="color: #cf0000; margin-bottom: 15px;">Informasi Tiket</h3>
        <p>Silahkan klik tombol di bawah untuk membeli tiket Theater JKT48</p>
        <!-- <p style="margin-top: 10px; color: #666;">Ticket prices start from Rp 100.000 per show</p> -->
        <a href="shop.html" class="ticket-button">PURCHASE TICKETS</a>
      </div>
    </section>
  </main>

  <!-- Modal Container -->
  <div id="theater-modal" class="modal">
    <div class="modal-content">
      <span class="modal-close">&times;</span>
      <div class="modal-header">
        <h2 id="modal-event-title">Event Title</h2>
      </div>
      <div class="modal-body">
        <div class="left-column">
          <img id="modal-event-image" src="/api/placeholder/400/300" alt="Event Image">
          <div class="modal-details">
            <p><strong>Setlist:</strong> <span id="modal-event-team"></span></p>
            <p><strong>Date:</strong> <span id="modal-event-date"></span></p>
            <p><strong>Time:</strong> <span id="modal-event-time"></span></p>
            <p><strong>Venue:</strong> <span id="modal-event-venue"></span></p>
            
            <div class="modal-cta">
              <a href="shop.html" id="modal-ticket-link" class="modal-ticket-btn">Purchase Tickets</a>
            </div>
          </div>
        </div>
        <div class="modal-members">
          <h3>Performing Members</h3>
          <div id="modal-member-list" class="member-grid">
            <!-- Members will be dynamically inserted here -->
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <?php include 'footer.php'; ?>

  <script src="JS/schedule.js"></script>
</body>
</html>