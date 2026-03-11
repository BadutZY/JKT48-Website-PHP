<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>JKT48 - Theater Tickets Shop</title>
  <link rel="stylesheet" href="CSS/shop.css">
  <link rel="stylesheet" href="CSS/skrol.css">
  <link rel="icon website" type="ico" href="IMG/favicon.ico">
</head>
<body>
  <!-- Header (Same as index.html) -->
  <?php include 'header.php'; ?>

  <!-- Theater Tickets Section -->
  <section class="container">
    <div class="section-title">
      <h2>THEATER TICKETS</h2>
    </div>
    
    <div class="tickets-grid">
      <div class="ticket-card" data-performance="pajama-05-03">
        <div class="ticket-image" style="background-image: url('IMG/Setlist/pajama.jpeg')"></div>
        <div class="ticket-details">
          <h3 class="ticket-title">Pajama Drive</h3>
          <div class="ticket-info">
            <div class="ticket-date">5 Maret 2026 - 19:00</div>
            <div class="ticket-price">Rp 200.000</div>
          </div>
          <a href="#" class="ticket-buy-btn">BUY TICKET</a>
        </div>
      </div>

      <div class="ticket-card" data-performance="ramune-06-03">
        <div class="ticket-image" style="background-image: url('IMG/Setlist/ramune.jpeg')"></div>
        <div class="ticket-details">
          <h3 class="ticket-title">Cara Meminum Ramune</h3>
          <div class="ticket-info">
            <div class="ticket-date">6 Maret 2026 - 19:00</div>
            <div class="ticket-price">Rp 200.000</div>
          </div>
          <a href="#" class="ticket-buy-btn">BUY TICKET</a>
        </div>
      </div>

      <div class="ticket-card" data-performance="percin-09-03">
        <div class="ticket-image" style="background-image: url('IMG/Setlist/percin.jpeg')"></div>
        <div class="ticket-details">
          <h3 class="ticket-title">Pertaruhan Cinta</h3>
          <div class="ticket-info">
            <div class="ticket-date">9 Maret 2026 - 19:00</div>
            <div class="ticket-price">Rp 200.000</div>
          </div>
          <a href="#" class="ticket-buy-btn">BUY TICKET</a>
        </div>
      </div>

      <div class="ticket-card" data-performance="twt-13-03">
        <div class="ticket-image" style="background-image: url('IMG/Setlist/twt.jpeg')"></div>
        <div class="ticket-details">
          <h3 class="ticket-title">Sambil Memegang Erat Tanganku</h3>
          <div class="ticket-info">
            <div class="ticket-date">13 Maret 2026 - 19:00</div>
            <div class="ticket-price">Rp 200.000</div>
          </div>
          <a href="#" class="ticket-buy-btn">BUY TICKET</a>
        </div>
      </div>

    </div>
  </section>

  <!-- Footer -->
  <?php include 'footer.php'; ?>

  <!-- Ticket Purchase Modal -->
  <div id="ticketModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h2 id="modalTicketTitle">Purchase Ticket</h2>
        <span class="close-modal" onclick="closeModal()">&times;</span>
      </div>
      <div class="modal-body">
        <div class="performance-details-container">
          <label>Performance Details:</label>
          <div id="performanceDetails" class="performance-details"></div>
        </div>
        <form id="ticketPurchaseForm" class="ticket-purchase-form">
          <input type="hidden" id="selectedPerformance" name="performance">
          
          <div class="form-group">
            <label>Quantity</label>
            <div class="quantity-control">
              <button type="button" class="quantity-btn" onclick="changeQuantity(-1)">-</button>
              <input type="number" id="ticketQuantity" class="quantity-input" value="1" min="1" max="10" readonly>
              <button type="button" class="quantity-btn" onclick="changeQuantity(1)">+</button>
            </div>
          </div>
          
          <div class="form-group">
            <label for="nameInput">Full Name</label>
            <input type="text" id="nameInput" required placeholder="Enter your full name">
          </div>
          
          <div class="form-group">
            <label for="emailInput">Email</label>
            <input type="email" id="emailInput" required placeholder="Enter your email">
          </div>
          
          <div class="total-price" id="totalPriceDisplay">
            Total: Rp 150.000
          </div>
          
          <button type="submit" class="purchase-submit">Proceed to Payment</button>
        </form>
      </div>
    </div>
  </div>

  <script src="JS/shop.js"></script>
  <script src="Sweet-Alert-2/package/dist/sweetalert2.all.min.js"></script>
</body>
</html>