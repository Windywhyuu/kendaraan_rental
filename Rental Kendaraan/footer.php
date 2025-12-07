<footer class="footer">

  <!-- FONT GOOGLE -->
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500&display=swap" rel="stylesheet">
  <!-- FONT AWESOME ICON -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    .footer {
      background-color: #d0e8f2; /* Soft Blue Background */
      color: #333;
      padding: 30px 20px 15px; /* dikurangi dari 50px 20px 20px */
      font-family: 'Segoe UI', sans-serif;
      position: relative;
      overflow: hidden;
    }

    .footer::before {
      content: "";
      background: url('https://cdn-icons-png.flaticon.com/512/2040/2040670.png') no-repeat left bottom,
                  url('https://cdn-icons-png.flaticon.com/512/891/891462.png') no-repeat right top;
      background-size: 120px, 100px; /* diper kecilkan dari 170px & 140px */
      opacity: 0.15;
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 0;
    }

    .footer-container {
      position: relative;
      z-index: 1;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      max-width: 1200px;
      margin: auto;
    }

    .footer-about,
    .footer-links,
    .footer-contact,
    .footer-social {
      flex: 1 1 200px;
      margin: 15px; /* dikurangi margin */
    }

    .footer h3 { font-family: 'Fredoka', sans-serif; font-size: 26px; font-weight: 600; color: #000; }
    .footer h3 span { color: #5da9e9; }
    .footer h4 { color: #2b2b2b; margin-bottom: 10px; font-weight: bold; } /* margin dikurangi */
    .footer p, .footer a { color: #444; font-size: 14px; line-height: 1.5; text-decoration: none; }
    .footer a:hover { color: #000; }

    .footer-links ul { list-style: none; padding: 0; }
    .footer-links ul li { margin-bottom: 8px; display: flex; align-items: center; }
    .footer-links ul li i { margin-right: 8px; color: #5da9e9; font-size: 18px; width: 20px; text-align: center; }

    .footer-social .social-icons { display: flex; gap: 15px; margin-top: 10px; justify-content: flex-start; }
    .footer-social i { font-size: 20px; transition: transform 0.3s; }
    .footer-social i:hover { transform: scale(1.2); }
    .social-names { display: flex; gap: 25px; margin-top: 5px; font-size: 13px; color: #444; }

    .footer::after {
      content: "";
      position: absolute;
      width: 50px; height: 50px; /* dikurangi dari 70px */
      background: #5da9e9;
      border-radius: 15px 0 0 0;
      bottom: 0;
      right: 0;
      opacity: 0.15;
      z-index: 0;
      box-shadow: 2px -2px 10px rgba(0,0,0,0.1);
    }

    .footer-bottom {
      text-align: center;
      margin-top: 20px;
      font-size: 13px;
      color: #666;
      border-top: 1px solid #ccc;
      padding-top: 10px;
      position: relative;
      z-index: 1;
    }

    @media (max-width: 768px) {
      .footer-container { flex-direction: column; align-items: flex-start; }
      .footer-about, .footer-links, .footer-contact, .footer-social { margin-bottom: 20px; }
      .social-names { gap: 15px; flex-wrap: wrap; }
    }
  </style>

  <div class="footer-container">
    <div class="footer-about">
      <h3>Rental<span>skanega</span></h3>
      <p>Rental Mobil SKANEGA – Solusi transportasi cepat, aman, dan nyaman untuk perjalanan Anda.</p>
    </div>
    <div class="footer-links">
      <h4>Layanan</h4>
      <ul>
        <li><i class="fas fa-calendar-day"></i> Harian</li> 
        <li><i class="fas fa-calendar-alt"></i> Bulanan</li> 
        <li><i class="fas fa-bolt"></i> Layanan Express</li>
      </ul>
    </div>
    <div class="footer-contact">
      <h4>Kontak Kami</h4>
      <p><i class="fas fa-map-marker-alt"></i> Jl.Air Panas No.13, Nglimut</p>
      <p><i class="fas fa-phone"></i> 0812-3456-7890</p>
      <p><i class="fas fa-clock"></i> Senin - Sabtu: 08.00 - 20.00</p>
    </div>
    <div class="footer-social">
      <h4>Ikuti Kami</h4>
      <div class="social-icons">
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-whatsapp"></i></a>
      </div>
      <div class="social-names">
        <div>@skantal</div>
        <div>&nbsp;</div>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <p>&copy; <?php echo date("Y"); ?>  Rental Kendaraan. All rights reserved.</p>
  </div>

</footer>
