<section id="home" class="home-hero">
  <div class="home-overlay"></div>


  <div class="home-content">
    <p class="home-kicker">Set Text Performances • Revision Workshops • Drama Clinics</p>

    

    <h1 class="home-title">Skyline Theatre Production</h1>
    <p class="home-tagline">
      Bringing set texts to life through theatre — engaging performances and school-focused training.
    </p>
    

    <div class="home-actions">
      <a class="btn" href="/public?page=bookings">Book Now</a>
      <a class="btn ghost" href="/public?page=set-texts">Browse Set Texts</a>
    </div>
  </div>
</section>

<!-- Image Gallery Section -->
<section id="home-gallery" class="home-gallery">
  <div class="gallery-grid">
    <div class="gallery-item">
      <img src="/assets/img/performance1.jpg" alt="Performance 1">
      <div class="gallery-overlay"></div>
      <p class="gallery-caption">Interactive Perfomance</p>
    </div>
    <div class="gallery-item">
      <img src="/assets/img/performance2.jpg" alt="Performance 2">
      <div class="gallery-overlay"></div>
      <p class="gallery-caption">Settext Perfomance</p>
    </div>
    <div class="gallery-item">
      <img src="/assets/img/performance3.jpg" alt="Performance 3">
      <div class="gallery-overlay"></div>
      <p class="gallery-caption">Drama Clinics</p>
    </div>
  </div>
</section>



<section id="about" class="section">
  <div class="container">
    <h1>About Skyline Theatre Production</h1>

    <p class="muted">
      Skyline Theatre Production is a theatre company specializing in set text performances and training for schools.
      We help learners understand themes, characters, context, and key scenes through engaging live theatre and workshops.
    </p>

    <div class="about-grid">
      <!-- Text Card -->
      <div class="card-item">
        <h3>What we do</h3>
        <ul class="list">
          <li>School set text performances (full play or key scenes)</li>
          <li>Revision workshops (themes, characters, plot, context)</li>
          <li>Drama clinics (speech, stage movement, confidence)</li>
          <li>Festival and competition preparation</li>
        </ul>

        <h3 style="margin-top:14px;">Why schools choose us</h3>
        <ul class="list">
          <li>Curriculum-aligned delivery</li>
          <li>Interactive sessions + Q&amp;A</li>
          <li>Professional stagecraft and discipline</li>
          <li>Flexible scheduling and travel</li>
        </ul>
      </div>

      <!-- Video Card -->
      <div class="video-card">
        <video class="about-video" controls playsinline preload="metadata">
          <source src="/assets/video/about.mp4" type="video/mp4">
          Your browser does not support the video tag.
        </video>
        <p class="muted tiny" style="margin:10px 2px 0;">
          Watch a short highlight of our performances and workshops.
        </p>
      </div>
    </div>
  </div>
</section>

<section id="set-texts" class="section">
  <?php include __DIR__ . '/set-texts.php'; ?>
</section>

<section id="services" class="services-hero">
  <div class="services-overlay"></div>

  <div class="container services-hero-content">
    <h1>Our Services</h1>

    <p class="rotator">
      <span class="muted">We deliver:</span>
      <span id="rotateText" class="rotate-text">Set Text Performances</span>
    </p>

    <div class="actions">
      <a class="btn" href="/#bookings">Request a Booking</a>
      <a class="btn ghost" href="/#set-texts">Browse Set Texts</a>
    </div>
  </div>
</section>

<!-- Services detailed cards (existing page content) -->
<section class="section">
  <?php include __DIR__ . '/services.php'; ?>
</section>

<section id="gallery" class="section">
  <?php include __DIR__ . '/gallery.php'; ?>
</section>

<section id="bookings" class="section">
  <?php include __DIR__ . '/bookings.php'; ?>
</section>

<section id="contact" class="section">
  <?php include __DIR__ . '/contact.php'; ?>
</section>

<script src="/assets/js/script.js"></script>