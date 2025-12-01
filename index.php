<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DYSA Block Booking</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Roboto&display=swap" rel="stylesheet">
<style>
/* ===== GLOBAL ===== */
body {
  font-family: 'Roboto', sans-serif;
  background: #f3f4f6;
  color: #1f2937;
}

/* ===== HERO SECTION ===== */
.landing-section {
  padding: 80px 0;
  background: linear-gradient(135deg, #ffb100 0%, #f3f4f6 100%);
}
.hero-title {
  font-family: 'Montserrat', sans-serif;
  font-size: 3rem;
  font-weight: 700;
  color: #1f2937;
}
.hero-title span {
  color: #2563eb;
}
.hero-text {
  font-size: 1.2rem;
  color: #374151;
  margin-top: 20px;
  line-height: 1.8;
}
.btn-main {
  background-color: #2563eb;
  color: #fff;
  padding: 15px 40px;
  font-size: 1.1rem;
  border-radius: 50px;
  font-weight: 600;
  border: none;
  transition: all 0.3s ease;
}
.btn-main:hover {
  background-color: #1d4ed8;
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}
.carousel-item img {
  height: 380px;
  width: 100%;
  object-fit: cover;
  border-radius: 15px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}

/* ===== ABOUT SECTION ===== */
.about-box {
  margin-top: 60px;
  padding: 40px;
  border-radius: 20px;
  background: #fff;
  box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}
.about-box h3 {
  font-family: 'Montserrat', sans-serif;
  font-weight: 700;
  margin-bottom: 20px;
  color: #1f2937;
}
.about-box p {
  color: #4b5563;
  line-height: 1.8;
  font-size: 1rem;
}
</style>
</head>
<body>
<section class="landing-section">
  <div class="container">
    <div class="row align-items-center">

      <!-- LEFT SIDE TEXT -->
      <div class="col-md-6 mb-4">
        <h1 class="hero-title">Welcome to <span>DYSA Block Industry</span></h1>
        <p class="hero-text">
          Your trusted source for high-quality building blocks in Samaru Zaria. Book online with ease — fast, reliable, and stress-free.
        </p>
        <a href="login.php" class="btn btn-main mt-3">Book Blocks Now</a>
      </div>

      <!-- RIGHT SIDE CAROUSEL -->
      <div class="col-md-6">
        <div id="landingCarousel" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="1.png" alt="Slide 1">
            </div>
            <div class="carousel-item">
              <img src="2.png" alt="Slide 2">
            </div>
            <div class="carousel-item">
              <img src="3.png" alt="Slide 3">
            </div>
          </div>

          <button class="carousel-control-prev" type="button" data-bs-target="#landingCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>

          <button class="carousel-control-next" type="button" data-bs-target="#landingCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
      </div>

    </div>

    <!-- ABOUT SECTION BELOW -->
    <div class="about-box mt-5">
      <h3>About DYSA Block Industry</h3>
      <p>
        DYSA Block Industry is a leading producer of durable cement blocks in Samaru, Zaria. Our new digital booking platform allows customers to order blocks online, schedule pickup, and avoid delays associated with the manual booking process.
      </p>
    </div>

  </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>