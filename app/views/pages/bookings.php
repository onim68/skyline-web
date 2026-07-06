<?php
$success = false;
$error = '';

$school_name     = trim($_POST['school_name'] ?? '');
$contact_person  = trim($_POST['contact_person'] ?? '');
$phone           = trim($_POST['phone'] ?? '');
$email           = trim($_POST['email'] ?? '');
$county          = trim($_POST['county'] ?? '');
$preferred_date  = trim($_POST['preferred_date'] ?? '');
$audience_size   = trim($_POST['audience_size'] ?? '');
$service_type    = trim($_POST['service_type'] ?? '');
$set_text        = trim($_POST['set_text'] ?? ($_GET['set_text'] ?? ''));
$message         = trim($_POST['message'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Basic validation
  if ($school_name === '' || $contact_person === '' || $phone === '') {
    $error = "School name, contact person, and phone are required.";
  } else {
    $success = true;
  }
}

// WhatsApp prefill (for quick sending)
$waNumber = '2547XXXXXXXX'; // CHANGE LATER
$waText = rawurlencode(
  "Hello Skyline Theatre Production,\n" .
  "I would like to book a set text performance/workshop.\n\n" .
  "School: {$school_name}\n" .
  "Contact: {$contact_person}\n" .
  "Phone: {$phone}\n" .
  "Email: {$email}\n" .
  "County: {$county}\n" .
  "Preferred date: {$preferred_date}\n" .
  "Audience size: {$audience_size}\n" .
  "Service: {$service_type}\n" .
  "Set text: {$set_text}\n" .
  "Message: {$message}\n"
);
$waLink = "https://wa.me/{$waNumber}?text={$waText}";
?>

<h1>Bookings / Request a Quote</h1>
<p class="muted">Fill the form below. We’ll confirm availability and share a quote.</p>

<?php if ($success): ?>
  <div class="alert success">
    <strong>Booking submitted successfully ✅</strong>
    <p class="muted">You can also send the same details via WhatsApp for faster follow-up.</p>
    <div class="actions">
      <a class="btn" target="_blank" rel="noopener" href="<?= htmlspecialchars($waLink) ?>">Send via WhatsApp</a>
      <a class="btn ghost" href="/?page=bookings">Submit another booking</a>
    </div>
  </div>
<?php elseif ($error): ?>
  <div class="alert danger">
    <strong>Error:</strong> <?= htmlspecialchars($error) ?>
  </div>
<?php endif; ?>

<form class="form card-form" method="post" action="/?page=bookings">
  <div class="grid-2">
    <label>
      School Name*<br>
      <input name="school_name" value="<?= htmlspecialchars($school_name) ?>" required>
    </label>

    <label>
      Contact Person*<br>
      <input name="contact_person" value="<?= htmlspecialchars($contact_person) ?>" required>
    </label>

    <label>
      Phone*<br>
      <input name="phone" value="<?= htmlspecialchars($phone) ?>" placeholder="07XXXXXXXX" required>
    </label>

    <label>
      Email<br>
      <input type="email" name="email" value="<?= htmlspecialchars($email) ?>">
    </label>

    <label>
      County<br>
      <input name="county" value="<?= htmlspecialchars($county) ?>" placeholder="e.g. Mombasa">
    </label>

    <label>
      Preferred Date<br>
      <input type="date" name="preferred_date" value="<?= htmlspecialchars($preferred_date) ?>">
    </label>

    <label>
      Audience Size<br>
      <input type="number" min="1" name="audience_size" value="<?= htmlspecialchars($audience_size) ?>" placeholder="e.g. 350">
    </label>

    <label>
      Service Type<br>
      <select name="service_type">
        <option value="">Select…</option>
        <option <?= $service_type==='Full Performance'?'selected':'' ?>>Full Performance</option>
        <option <?= $service_type==='Revision Workshop'?'selected':'' ?>>Revision Workshop</option>
        <option <?= $service_type==='Drama Clinic'?'selected':'' ?>>Drama Clinic</option>
        <option <?= $service_type==='Festival/Competition Prep'?'selected':'' ?>>Festival/Competition Prep</option>
      </select>
    </label>

    <label>
      Set Text<br>
      <input name="set_text" value="<?= htmlspecialchars($set_text) ?>" placeholder="e.g. (Set text title)">
    </label>
  </div>

  <label>
    Message / Details<br>
    <textarea name="message" rows="5" placeholder="Venue, time, special requirements..."><?= htmlspecialchars($message) ?></textarea>
  </label>

  <div class="actions">
    <button class="btn" type="submit">Submit Booking</button>
    <a class="btn ghost" target="_blank" rel="noopener" href="<?= htmlspecialchars($waLink) ?>">Send via WhatsApp</a>
  </div>

  <p class="muted tiny">
    Note: We will connect this form to the database next so bookings are stored automatically.
  </p>
</form>