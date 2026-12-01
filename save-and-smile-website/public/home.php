<?php
$title = "Home";
ob_start();
?>
<link rel="stylesheet" href="./assets/styles/home.css">

<div class="home">

  <!-- Hero -->
  <section class="hero">
    <div class="wrap hero-grid">
      <div class="hero-content">
        <p class="hero-brand">Save and Smile Dental Centre</p>
        <h1>Dental care that feels easy and comfortable</h1>
        <p class="lead">
          From routine checkups and teeth whitening to repairing a damaged tooth,
          we help you keep a healthy mouth and a confident smile.
        </p>
        <div class="hero-actions">
          <a href="appointments-index.php" class="btn btn-primary">
            <i class="fas fa-calendar-plus"></i> Book an appointment
          </a>
          <a href="#about-section" class="btn btn-ghost">Learn about us</a>
        </div>
      </div>
      <div class="hero-img">
        <img src="./assets/images/save-and-smile-frontpage-img1.png" alt="Save and Smile Dental Centre">
      </div>
    </div>
  </section>

  <!-- About -->
  <section class="about" id="about-section">
    <div class="wrap about-grid">
      <div class="about-text">
        <h2>Patient-focused dental care in Cebu</h2>
        <p>
          Since 2008, Save and Smile Dental Centre has provided preventive, cosmetic
          and restorative treatments designed to protect your oral health and
          improve your smile.
        </p>
        <p>
          With modern technology, personalized service and a commitment to clinical
          excellence, we help patients of all ages feel confident, one smile at a time.
        </p>
        <a href="about.php" class="btn btn-ghost">Learn more about us</a>
      </div>
      <div class="about-art">
        <img src="./assets/images/Health Professional Vector.svg" alt="Illustration of a dental professional">
      </div>
    </div>
  </section>

  <!-- Services -->
  <section class="services">
    <div class="wrap">
      <h2>Our services</h2>
      <div class="service-layout">
        <div class="service-tabs" role="tablist" aria-label="Services"></div>
        <div class="service-panel" role="tabpanel" aria-live="polite">
          <img id="service-image" src="./assets/images/general_dentistry.png" alt="General Dentistry">
          <div class="service-body">
            <h3 id="service-title">General Dentistry</h3>
            <p id="service-text"></p>
            <a id="service-link" class="btn btn-primary" href="services.php" hidden>See all services</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Appointment -->
  <section class="appointment">
    <div class="wrap">
      <div class="appointment-card">
        <div>
          <h2>Book your visit online</h2>
          <ul>
            <li><i class="fas fa-clock"></i> Schedule with our doctors at a time that works for you.</li>
            <li><i class="fas fa-bell"></i> Get email updates, from confirmation to reminder.</li>
          </ul>
          <a href="appointments-index.php" class="btn btn-primary">
            <i class="fas fa-calendar-plus"></i> Book an appointment
          </a>
        </div>
        <img src="./assets/images/appointment_home_image2.svg" alt="Booking an appointment">
      </div>
    </div>
  </section>

</div>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const services = [
      {
        image: "./assets/images/general_dentistry.png",
        title: "General Dentistry",
        text: "Comprehensive dental care for patients of all ages, including regular check-ups, cleanings, fillings and preventive treatments."
      },
      {
        image: "./assets/images/oral_consultation.png",
        title: "Oral Consultation",
        text: "Professional oral health assessments and personalized advice to keep your teeth and gums healthy. Great for first-time visitors."
      },
      {
        image: "./assets/images/dental_care.jpg",
        title: "Dental Care",
        text: "Treatments tailored to your needs, including restorative procedures, cosmetic dentistry and advanced oral care."
      },
      {
        image: "./assets/images/visit_our_servicespage.png",
        title: "All Services",
        text: "See our full range of dental and healthcare services and find the right care for you.",
        link: "services.php"
      }
    ];

    const tabs = document.querySelector(".service-tabs");
    const img = document.getElementById("service-image");
    const title = document.getElementById("service-title");
    const text = document.getElementById("service-text");
    const link = document.getElementById("service-link");

    function show(i) {
      const s = services[i];
      img.src = s.image;
      img.alt = s.title;
      title.textContent = s.title;
      text.textContent = s.text;
      link.hidden = !s.link;
      if (s.link) link.href = s.link;
      tabs.querySelectorAll(".service-tab").forEach((t, n) =>
        t.setAttribute("aria-selected", n === i ? "true" : "false")
      );
    }

    services.forEach((s, i) => {
      const b = document.createElement("button");
      b.type = "button";
      b.className = "service-tab";
      b.setAttribute("role", "tab");
      b.textContent = s.title;
      b.addEventListener("click", () => show(i));
      tabs.appendChild(b);
    });

    show(0);
  });
</script>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>
