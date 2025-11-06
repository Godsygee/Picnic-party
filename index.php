<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Luv's Picnic — Landing</title>

  <style>
    /* ----------------- Base / Reset ----------------- */
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html,body { height: 100%; font-family: "Arial", sans-serif; -webkit-font-smoothing:antialiased; }
    a { color: inherit; text-decoration: none; }

    /* ----------------- Page layout ----------------- */
    body {
      background: #f9f7ff;   /* same as register.php */
      color: #fff;
      overflow-x: hidden;
      --accent: rgba(255,0,106,0.92); 
      --accent-2: #db7093;
      --glow: 0 0 18px rgba(176,66,166,0.16);
      --glass: rgba(255,255,255,0.04);
    }

    /* ----------------- NAVBAR ----------------- */
    nav {
      position: fixed;
      top: 18px;
      left: 50%;
      transform: translateX(-50%);
      width: calc(100% - 120px);
      max-width: 1200px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 26px;
      border-radius: 14px;
      background: rgba(0,0,0,0.3);
      backdrop-filter: blur(6px);
      z-index: 40;
    }
    nav ul {
    list-style: none;     /* removes dots ✅ */
    display: flex;
    gap: 18px;
    align-items: center;
}


    nav ul li a {
      padding: 8px 14px;
      border-radius: 8px;
      transition: 0.3s;
      font-weight:600;
    }
    nav ul li a:hover {
      background: linear-gradient(90deg, var(--accent), var(--accent-2));
      transform: translateY(-3px);
    }

    nav .cta {
  padding: 8px 14px;
  border-radius: 8px;
  font-weight: 700;
  background: transparent !important;   /* no highlight ✅ */
  box-shadow: none !important;          /* remove drop shadow ✅ */
  color: #fff;
}

nav .cta:hover {
  background: rgba(255,255,255,0.1);   /* soft hover only */
  transform: translateY(-2px);
  box-shadow: none;
}


    nav.hide {
  opacity: 0;
  pointer-events: none;
}


    /* ----------------- HERO ----------------- */
    .hero {
      position: relative;
      width: 100%;
      height: 100vh;
      overflow: hidden;
      display: block;
      transition: background-image 1.2s ease-in-out;
      background-size: cover;
      background-position: center;
    }

    .overlay {
      position:absolute;
      inset:0;
      background: rgba(0,0,0,0.5);
      display:flex; flex-direction:column;
      align-items:center; justify-content:center;
      text-align:center;
      padding:24px;
      z-index: 5;
    }

    .overlay h1 {
      font-size: 68px;
      color: var(--accent);
      font-weight: 900;
      margin-bottom: 18px;
    }

    /* paragraph */
    .overlay p {
      max-width: 760px;
      font-size: 18px;
      margin-bottom: 15px;
      line-height: 1.6;
    }

    .countdown {
      font-size: 22px;
      margin-bottom: 16px;
      font-weight: bold;
    }

    .btn {
      padding: 12px 26px;
      background: linear-gradient(90deg, var(--accent), var(--accent-2));
      border-radius: 10px;
      font-weight: bold;
      font-size: 20px;
    }

    /* ----------------- Registration Section ----------------- */
    #register {
      padding: 80px 20px;
      max-width: 900px;
      margin: 0 auto;
      text-align:center;
    }
    #register h2 {
      font-size: 42px;
      color: var(--accent-2);
      margin-bottom: 20px;
    }

    form {
      background: rgba(255,255,255,0.05);
      padding: 30px;
      border-radius: 12px;
      backdrop-filter: blur(6px);
      display: grid;
      gap: 18px;
    }

    input, select {
      padding: 14px;
      border-radius: 8px;
      font-size: 16px;
      border: none;
      outline: none;
    }

    .submit-btn {
      background: var(--accent);
      color: #fff;
      font-weight: bold;
      cursor: pointer;
      padding: 14px;
      border-radius: 10px;
    }

    section {
  background: #f9f7ff;
  color: #db7093;
  border-radius: 0;
}

.about-section {
  padding: 120px;
  background: #f9f7ff; /* same as register.php background */
  color: #db7093;
}

.about-inner {
  max-width: 1100px;
  margin: auto;
  text-align: center;
}

.about-title {
  font-size: 36px;
  font-weight: 800;
  margin-bottom: 15px;
  color: #db7093;
}

.about-text {
  font-size: 17px;
  max-width: 700px;
  margin: 0 auto 40px auto;
  line-height: 1.7;
  color: #b05c85;
}

/* Feature cards */
.about-features {
  display: flex;
  justify-content: center;
  gap: 25px;
  margin-top: 40px;
  flex-wrap: wrap;
}

.feature-card {
  background: white;
  width: 300px;
  padding: 30px 22px;
  border-radius: 18px;
  box-shadow: 0 4px 15px rgba(108, 0, 255, 0.1);
  text-align: center;
  transition: 0.4s;
  border: 1px solid rgba(219,112,147,0.25);
}

.feature-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 12px 25px rgba(108, 0, 255, 0.18);
}

.feature-card .icon {
  font-size: 40px;
  margin-bottom: 12px;
}

.feature-card h3 {
  font-size: 20px;
  color: #db7093;
  margin-bottom: 10px;
}

.feature-card p {
  font-size: 14px;
  color: #b05c85;
  line-height: 1.5;
}

/* phone version */
@media (max-width: 850px) {
  .about-features {
    flex-direction: column;
    align-items: center;
  }

  .feature-card {
    width: 90%;
  }
}

/* ==================== GALLERY SECTION ==================== */
.gallery-section {
  background: #f9f7ff; /* same background as register */
  padding: 120px;
  color: #db7093;
  text-align: center;
}

.gallery-title {
  font-size: 36px;
  font-weight: 800;
  margin-bottom: 10px;
}

.gallery-subtitle {
  font-size: 16px;
  max-width: 650px;
  margin: 0 auto 40px auto;
  line-height: 1.6;
  color: #b05c85;
}

/* Gallery grid */
.gallery-grid {
  display: grid;
  gap: 18px;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  max-width: 1100px;
  margin: auto;
}

/* Image cards */
.g-card {
  position: relative;
  overflow: hidden;
  border-radius: 18px;
  background: white;
  height: 260px;
  box-shadow: 0 4px 14px rgba(108, 0, 255, 0.12);
  transition: 0.4s;
  border: 1px solid rgba(219,112,147,0.22);
}

/* Different shapes */
.g-card.tall { height: 360px; }
.g-card.wide { grid-column: span 2; }

@media (max-width: 760px) {
  .g-card.wide { grid-column: span 1; }
}

/* Images */
.g-card img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: 0.5s ease;
}

/* Hover zoom */
.g-card:hover img {
  transform: scale(1.07);
}

/* Hover shadow */
.g-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 28px rgba(108, 0, 255, 0.22);
}


/* ==================== CONTACT SECTION ==================== */
.contact-section {
  background: #f9f7ff; /* same background as register + gallery */
  padding: 120px;
  color: #db7093;
}

.contact-title {
  font-size: 36px;
  font-weight: 800;
  text-align: center;
  margin-bottom: 10px;
}

.contact-subtitle {
  text-align: center;
  max-width: 650px;
  margin: 0 auto 40px auto;
  color: #b05c85;
  font-size: 16px;
  line-height: 1.6;
}

/* Contact Wrapper */
.contact-wrapper {
  display: flex;
  gap: 40px;
  max-width: 1100px;
  margin: auto;
}

@media (max-width: 900px) {
  .contact-wrapper {
    flex-direction: column;
  }
}

/* LEFT SIDE */
.contact-info {
  flex: 1;
  background: white;
  border-radius: 16px;
  padding: 30px;
  box-shadow: 0 4px 12px rgba(108, 0, 255, 0.12);
  border: 1px solid rgba(219,112,147,0.22);
}

.contact-info h3 {
  font-size: 22px;
  margin-bottom: 10px;
}

/* Social Icons */
.social-icons {
  display: flex;
  gap: 15px;
  margin-top: 10px;
}

.icon {
  width: 42px;
  height: 42px;
  border-radius: 50%;
  background: white;
  display: flex;
  justify-content: center;
  align-items: center;
  color: #db7093;
  font-size: 22px;
  border: 1px solid rgba(219,112,147,0.35);
  box-shadow: 0 3px 10px rgba(108, 0, 255, 0.10);
  transition: .3s;
}

.icon:hover {
  transform: translateY(-4px) scale(1.1);
  color: white;
}

/* RIGHT SIDE — Form */
.contact-form {
  flex: 1.3;
  background: white;
  border-radius: 16px;
  padding: 30px 40px;
  box-shadow: 0 4px 12px rgba(108, 0, 255, 0.12);
  border: 1px solid rgba(219,112,147,0.22);
}

.contact-form h3 {
  margin-bottom: 20px;
}

.contact-form form {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.contact-form input,
.contact-form textarea {
  padding: 12px;
  border: 1px solid #db7093;
  border-radius: 10px;
  font-size: 15px;
  outline: none;
}

.contact-form textarea {
  min-height: 120px;
  resize: vertical;
}

/* Button */
.contact-form button {
  padding: 12px;
  background: linear-gradient(135deg, #db7093, #b060ff);
  color: white;
  border: none;
  border-radius: 25px;
  font-size: 16px;
  cursor: pointer;
  font-weight: 600;
  transition: 0.3s;
}

.contact-form button:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 18px rgba(108,0,255,0.3);
}


/* =================== FOOTER =================== */
.footer {
  background: linear-gradient(135deg, #db7093, #b060ff);
  color: white;
  padding: 60px 20px 20px;
  margin-top: 80px;
}

.footer-content {
  max-width: 1200px;
  margin: auto;
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 40px;
}

.footer-section {
  flex: 1;
  min-width: 250px;
}

.footer-logo {
  font-size: 28px;
  font-weight: 800;
  margin-bottom: 10px;
}

.footer-section h3 {
  margin-bottom: 15px;
  font-size: 20px;
  font-weight: 600;
}

.footer-section p {
  margin-bottom: 10px;
  line-height: 1.6;
}

/* Quick links */
.footer-section ul {
  list-style: none;
}

.footer-section ul li {
  margin-bottom: 8px;
}

.footer-section ul li a {
  text-decoration: none;
  color: #ffe7f2;
  transition: 0.3s;
}

.footer-section ul li a:hover {
  color: #ffffff;
  padding-left: 5px;
}

/* Social Icons */
.footer-socials a {
  display: inline-block;
  margin-right: 12px;
  font-size: 26px;
  color: white;
  transition: .3s;
}

.footer-socials a:hover {
  transform: translateY(-4px) scale(1.1);
  color: #ffe8ff;
}

/* Bottom strip */
.footer-bottom {
  text-align: center;
  padding-top: 20px;
  border-top: 1px solid rgba(255,255,255,0.3);
  margin-top: 30px;
  font-size: 14px;
}


  </style>
</head>
<body>

  <!-- NAV -->
  <nav>
    <div class="logo">🎉 Luv's Picnic</div>
    <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="#gallery">Gallery</a></li>
      <li><a href="#register" class="cta">Register</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </nav>

  <!-- HERO -->
  <div class="hero" id="home" style="background-image:url('picnic 1.jpg.jpg')">
    <div class="overlay">
      <h1>LUV'S PICNIC</h1>

      <p>
        Picnic Party alert! Join us for a sunny day of food, friends, and fun in the great outdoors!<br>
        Bring your wonderful selves, blanket to sit on, enjoy great food and great company.<br>
        Let's make some unforgettable memories!
      </p>

      <div class="countdown" id="countdown"></div>

      <a href="#register" class="btn">Register Now!</a>
    </div>
  </div>

  <!-- ✅ ✅ REGISTRATION PAGE INSIDE THE LANDING PAGE -->
  <!-- REGISTER PREVIEW SECTION -->
<section id="register" class="reveal">
  <div style="
    max-width: 1100px;
    margin: 0 auto;
    padding: 80px 20px;
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    align-items: center;
  ">

    <!-- LEFT SIDE (images & info PREVIEW) -->
    <div style="flex: 1; min-width: 320px;">
      <h2 style="color: #db7093; font-size: 32px; margin-bottom: 10px; font-weight: 800;">
        Register for the Picnic!
      </h2>
      <p style="color: #db7093; margin-bottom: 15px; font-size: 16px;">
        Be part of the most exciting campus picnic — filled with music, food, games, and unforgettable moments!  
      </p>


      <p style="margin-top: 20px; color: #db7093;">
        Click below to complete your registration.
      </p>
    </div>

    <!-- RIGHT SIDE: BUTTON ONLY -->
    <div style="flex: 1; min-width: 300px; text-align: center;">
      <a href="register.php" style="
        background: linear-gradient(90deg, rgba(255,0,106,0.92), #db7093);
        padding: 15px 40px;
        border-radius: 12px;
        color: white;
        font-size: 18px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 10px 30px rgba(176,66,166,0.25);
        display: inline-block;
        transition: 0.3s;
      "
      onmouseover="this.style.transform='scale(1.05)'"
      onmouseout="this.style.transform='scale(1)'">
        Go to Full Registration →
      </a>
    </div>

  </div>
</section>

  <!-- About, Gallery, Contact sections (unchanged from your layout) -->
    <section id="about" class="reveal about-section">
  <div class="about-inner">

    <h2 class="about-title">About Luv’s Picnic</h2>

    <p class="about-text">
      Luv’s Picnic is an annual experience created for students who love 
      vibes, music, games, food, and unforgettable memories.  
      This year, we are bringing the perfect blend of relaxation and excitement — 
      a beautiful outdoor event filled with laughter, activities, entertainment, 
      and community.
    </p>

    <div class="about-features">

      <div class="feature-card">
        <div class="icon">🎶</div>
        <h3>Music & Performances</h3>
        <p>Enjoy live music, DJs, dance sessions, and a vibrant atmosphere.</p>
      </div>

      <div class="feature-card">
        <div class="icon">📸</div>
        <h3>Photo Moments</h3>
        <p>Snap breathtaking pictures with friends in beautifully designed spots.</p>
      </div>

      <div class="feature-card">
        <div class="icon">🎮</div>
        <h3>Fun Games</h3>
        <p>Compete in fun, social games that keep everyone active and excited.</p>
      </div>

    </div>

  </div>
</section>


  <section id="gallery" class="reveal gallery-section">
  <h2 class="gallery-title">Event Gallery</h2>
  <p class="gallery-subtitle">A glimpse of the vibes, fun, and memories we create together.</p>

  <div class="gallery-grid">

    <div class="g-card"><img src="picnic 1.jpg.jpg" alt=""></div>
    <div class="g-card tall"><img src="picnic 2.jpg.jpg" alt=""></div>
    <div class="g-card"><img src="picnic 3.jpg.jpg" alt=""></div>
    <div class="g-card wide"><img src="picnic 4.jpg.jpg" alt=""></div>
    <div class="g-card"><img src="picnic 5.jpg.jpg" alt=""></div>

  </div>
</section>

<section id="contact" class="reveal contact-section">

  <h2 class="contact-title">Get in Touch</h2>
  <p class="contact-subtitle">
    Have questions? Want more info about the event? We're here for you.
  </p>

  <div class="contact-wrapper">

    <!-- LEFT: Info -->
    <div class="contact-info">
      <h3>Contact Details</h3>
      <p><strong>Email:</strong> luvspicnic@gmail.com</p><br>
      <p><strong>Phone:</strong> +233 59 318 3813</p><br>
      <p><strong>Location:</strong> Legon botanical gardens, Accra</p><br>

      <h3 style="margin-top:25px;">Follow Us</h3>


<div id="contact-socials" style="margin-top: 10px;">

  <p><strong>Facebook:</strong> Luv's Picnic Official</p><br>
  <p><strong>Instagram:</strong> @luv_picnic</p><br>
  <p><strong>Twitter:</strong> @luvszpicnic</p><br>
  <p><strong>YouTube:</strong> Luv's Picnic Events</p><br>

</div>

      </div>

    <!-- RIGHT: Contact Form -->
    <div class="contact-form">
      <h3>Send Us a Message</h3>


      <form>
        <input type="text" placeholder="Your Name" required>
        <input type="email" placeholder="Your Email" required>
        <textarea placeholder="Your Message" required></textarea>

        <button type="submit">Send Message</button>
      </form>
    </div>

  </div>

</section>

 
<script>
/* Countdown (unchanged) */
(function(){
  const eventDate = new Date("November 8, 2025 09:00:00").getTime();
  const timer = document.getElementById("countdown");

  function tick(){
    const now = Date.now();
    const distance = eventDate - now;

    if (distance <= 0){
      timer.innerHTML = "🎉 It's Picnic Time!";
      return;
    }

    const d = Math.floor(distance/(1000*60*60*24));
    const h = Math.floor((distance%(1000*60*60*24))/(1000*60*60));
    const m = Math.floor((distance%(1000*60*60))/(1000*60));
    const s = Math.floor((distance%(1000*60))/1000);

    timer.innerHTML = `${d}d ${h}h ${m}m ${s}s left`;
  }

  setInterval(tick,1000);
  tick();
})();

// Hide navbar after leaving hero area
(function hideNavOnScroll(){
  const nav = document.querySelector("nav");
  const hero = document.querySelector(".hero");

  window.addEventListener("scroll", () => {
    const heroHeight = hero.offsetHeight;
    const scrolled = window.scrollY;

    if (scrolled > heroHeight - 100) {
      nav.classList.add("hide");  // hide nav
    } else {
      nav.classList.remove("hide"); // show nav on hero
    }
  });
})();

</script>
<footer class="footer">
  <div class="footer-content">

    <!-- Column 1: Logo & About -->
    <div class="footer-section">
      <h2 class="footer-logo">🎉 Luv's Picnic</h2>
      <p>
        A day full of joy, music, games, and unforgettable memories.  
        Join us to celebrate friendship, love & fun!
      </p>

      <div class="footer-socials" id="social-icons">
         <div class="footer-socials">
        <a href="#"><ion-icon name="logo-facebook"></ion-icon></a>
        <a href="#"><ion-icon name="logo-instagram"></ion-icon></a>
        <a href="#"><ion-icon name="logo-twitter"></ion-icon></a>
        <a href="#"><ion-icon name="logo-youtube"></ion-icon></a>
      </div>
    </div>

      </div>

    <!-- Column 2: Quick Links -->
    <div class="footer-section">
      <h3>Quick Links</h3>
      <ul>
        <li><a href="#hero">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#gallery">Gallery</a></li>
        <li><a href="#contact">Contact</a></li>
        <li><a href="#register">Register</a></li>
      </ul>
    </div>

    <!-- Column 3: Contact Info -->
    <div class="footer-section">
      <h3>Contact Us</h3>
      <p>Email: luvspicnic@gmail.com</p>
      <p>Phone: +233 59 318 3813</p>
      <p>Accra, Ghana</p>
    </div>

  </div>

  <div class="footer-bottom">
    © 2025 Luv's Picnic • All Rights Reserved  
  </div>
</footer>

</body>
</html>