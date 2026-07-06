<?php
$phone = '0793821442';           // CHANGE LATER
$email = 'skylinetheatreproduction@gmail.com';   // CHANGE LATER
$location = 'Mombasa, Kenya';    // CHANGE LATER

$waNumber = '+254793821442';      // CHANGE LATER (format 2547xxxxxxx)
$waText = rawurlencode("Hello Skyline Theatre Production, I’d like to inquire about set text performances/workshops.");
$waLink = "https://wa.me/{$waNumber}?text={$waText}";
?>

<h1>Contact</h1>
<p class="muted">Talk to us for bookings, quotes, workshops, and school performances.</p>

<div class="cards contact-grid">
  <div class="card-item">
    <h3>Call / WhatsApp</h3>
    <p><strong>Phone:</strong> <?= htmlspecialchars($phone) ?></p>
    <div class="actions">
      <a class="btn" target="_blank" rel="noopener" href="<?= htmlspecialchars($waLink) ?>">WhatsApp Us</a>
      <a class="btn ghost" href="tel:<?= htmlspecialchars($phone) ?>">Call Now</a>
    </div>
  </div>

  <div class="card-item">
    <h3>Email</h3>
    <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
    <a class="link" href="mailto:<?= htmlspecialchars($email) ?>">Send an Email →</a>
  </div>

  <div class="card-item">
    <h3>Location</h3>
    <p><strong>Based in:</strong> <?= htmlspecialchars($location) ?></p>
    <p class="muted">We travel to schools across counties depending on scheduling.</p>
    <a class="link" href="/public?page=bookings">Request a Booking →</a>
  </div>

  <div class="card-item">
    <h3>Booking Checklist</h3>
    <ul class="list">
      <li>Set text title</li>
      <li>Preferred date and time</li>
      <li>County / location</li>
      <li>Audience size</li>
      <li>Package type (performance/workshop/clinic)</li>
    </ul>
  </div>
</div>