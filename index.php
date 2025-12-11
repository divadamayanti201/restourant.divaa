<?php
// index.php
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <title>Resto Harmoni Hijau</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <!-- ===== NAVBAR ===== -->
    <header>
      <nav>
        <a href="#beranda">Beranda</a>
        <a href="#produk">Produk</a>
        <a href="#tentang">Tentang Kami</a>
        <a href="#kontak">Kontak</a>
      </nav>
    </header>

    <!-- ===== BERANDA ===== -->
    <section id="beranda" class="hero">
      <div class="hero-content">
        <h1>Selamat Datang di <span>Senja Resto</span></h1>
        <p>Rasakan kelezatan hidangan pilihan dengan cita rasa elegan dan bahan segar berkualitas.</p>
        <a href="#produk" class="btn-utama">Lihat Menu Kami</a>
      </div>

      <div class="hero-image">
        <img src="pann.jpg" alt="Restoran" />
      </div>
    </section>

    <!-- ===== PRODUK ===== -->
    <section id="produk" class="container">
      <br>
      <center><h2>Best seller</h2></center>
<br>
      <div class="produk-grid">
        <div class="card">
          <img src="b.jpg" />
          <h3>Bruschetta</h3>
          <p>Rp 50.000</p>
          <a class="detail-button" href="pesan.php?produk=Bruschetta&harga=50000">Pesan Sekarang</a>
        </div>

        <div class="card">
          <img src="pi.jpg" />
          <h3>Pizza</h3>
          <p>Rp 35.000</p>
          <a class="detail-button" href="pesan.php?produk=Pizza&harga=35000">Pesan Sekarang</a>
        </div>

        <div class="card">
          <img src="g.jpg" />
          <h3>Gnocchi</h3>
          <p>Rp 45.000</p>
          <a class="detail-button" href="pesan.php?produk=Gnocchi&harga=45000">Pesan Sekarang</a>
        </div>
      </div>

      <section class="section">
        <br>
        <center><h2>Produk Kami</h2></center>
<br>
        <div class="product-container">
          <!-- contoh product-card, pastikan query produk & harga sesuai -->
          <div class="product-card">
            <img src="b.jpg" alt="Bruschetta" />
            <h3>Bruschetta</h3>
            <p>Roti panggang renyah dengan topping tomat, bawang putih, minyak zaitun, dan basil segar.</p>
            <br />
            <strong>Rp. 50.000</strong>
            <br />
            <a class="detail-button" href="pesan.php?produk=Bruschetta&harga=50000">Pesan Sekarang</a>
          </div>

          <div class="product-card">
            <img src="p.jpg" alt="Panzanella" />
            <h3>Panzanella</h3>
            <p>Salad roti Tuscan yang menyegarkan.</p>
            <br />
            <strong>Rp. 60.000</strong>
            <br />
            <a class="detail-button" href="pesan.php?produk=Panzanella&harga=60000">Pesan Sekarang</a>
          </div>

          <div class="product-card">
            <img src="s.jpg" alt="Spageti" />
            <h3>Spageti Bolognese</h3>
            <p>Pasta klasik dengan saus daging khas Bologna.</p>
            <br />
            <strong>Rp. 55.000</strong>
            <br />
            <a class="detail-button" href="pesan.php?produk=Spageti%20Bolognese&harga=55000">Pesan Sekarang</a>
          </div>

          <div class="product-card">
            <img src="tir.jpg" alt="Spageti" />
            <h3>Tiramisu</h3>
            <p>dessert Italia berlapis krim mascarpone dan biskuit kopi dengan taburan kakao lembut.</p>
            <br />
            <strong>Rp. 50.000</strong>
            <br />
            <a class="detail-button" href="pesan.php?produk=Tiramisu&harga=50000">Pesan Sekarang</a>
          </div>
         

    <div class="product-card">
        <img src="nasi.jpg" alt="Nasi Ikan Woku">
        <h3>Nasi Ikan Woku</h3>
        <p>Menu khas Manado dengan rempah yang kuat dan aroma segar.</p>
        <br />
            <strong>Rp. 60.000</strong>
            <br />
            <a class="detail-button" href="pesan.php?produk=Nasi Ikan Woku&harga=60000">Pesan Sekarang</a>
    </div>

    <div class="product-card">
        <img src="ayambakar.jpg" alt="ayambakar">
        <h3>Ayam Bakar</h3>
        <p>Dibakar dengan bumbu rahasia, manis pedas gurih.</p>
        <br />
            <strong>Rp. 25.000</strong>
            <br />
            <a class="detail-button" href="pesan.php?produk=Ayam Bakar&harga=25000">Pesan Sekarang</a>
            
    </div>

    <div class="product-card">
        <img src="sop.jpg" alt="sop">
        <h3>Sop Rempah Hangat</h3>
        <p>Sop premium dengan rempah alami khas Nusantara.</p>
        <br />
            <strong>Rp. 30.000</strong>
            <br />
            <a class="detail-button" href="pesan.php?produk=Sop Rempah Hangat&harga=30000">Pesan Sekarang</a>
    </div>

    <div class="product-card">
        <img src="salad.jpg" alt="salad">
        <h3>Salad Hijau</h3>
        <p>Kombinasi sayuran segar dan dressing lemon olive.</p>
         <br />
            <strong>Rp. 30.000</strong>
            <br />
            <a class="detail-button" href="pesan.php?produk=Salad Hijau&harga=30000">Pesan Sekarang</a>
    </div>

    <div class="product-card">
        <img src="steak.jpg" alt="steak">
        <h3>Steak Premium</h3>
        <p>Daging pilihan dengan saus spesial rasa smoky.</p>
         <br />
            <strong>Rp. 67.000</strong>
            <br />
            <a class="detail-button" href="pesan.php?produk=Steak Premium&harga=67000">Pesan Sekarang</a>
    </div>

    <div class="product-card">
        <img src="paste.jpg" alt="paste">
        <h3>Pasta Creamy Mushroom</h3>
        <p>Pasta lembut dengan creamy sauce jamur yang kaya rasa.</p>
        <br />
            <strong>Rp. 60.000</strong>
            <br />
            <a class="detail-button" href="pesan.php?produk=Pasta Creamy Mushroom&harga=60000">Pesan Sekarang</a>
    </div>

    <div class="product-card">
        <img src="pi.jpg" alt="pi">
        <h3>Pizza</h3>
        <p>roti panggang tipis dengan saus tomat, keju, dan berbagai topping seperti daging, sayuran, atau seafood.</p>
        <br />
            <strong>Rp. 60.000</strong>
            <br />
            <a class="detail-button" href="pesan.php?produk=Pizza&harga=60000">Pesan Sekarang</a>
    </div>
    <div class="product-card">
        <img src="g.jpg" alt="g">
        <h3>Gnocchi</h3>
        <p>pasta lembut dari kentang yang dimasak dengan saus.</p>
        <br />
            <strong>Rp. 75.000</strong>
            <br />
            <a class="detail-button" href="pesan.php?produk=Gnocchi&harga=75000">Pesan Sekarang</a>
    </div>

   
    

</div>


          <!-- tambah product-card sesuai kebutuhan -->
        </div>
      </section>
    </section>

   <!-- TENTANG KAMI--> 
<section id="tentang" class="about-section">
  <div class="about-content">
    <div class="about-image">
      <img src="res.jpg" alt="Tentang Resto">
    </div>

    <div class="about-text">
      <h2 class="about-title">Tentang Kami</h2>

      <p class="about-desc">
        <strong>Senja Resto</strong> adalah restoran bernuansa hijau natural yang menghadirkan suasana tenang,
        elegan, dan modern. Kami mengutamakan bahan makanan segar pilihan, kualitas rasa terbaik,
        serta pelayanan yang ramah dan hangat untuk menciptakan pengalaman bersantap yang istimewa.
      </p>

      <a href="#produk" class="about-btn">Lihat Menu Kami</a>
    </div>
  </div>
</section>

   <!-- KONTAK -->
<section id="kontak" class="contact-section">
    <h2 class="contact-title">Hubungi Kami</h2>
    <p class="contact-subtitle">Silakan kirim pesan, kritik, atau pemesanan Anda melalui formulir berikut.</p>

    <form action="kirim_pesan.php" method="POST" class="contact-form">

        <label>Nama Lengkap</label>
        <input type="text" name="nama" placeholder="Masukkan nama anda" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="Masukkan email anda" required>

        <label>Nomor HP</label>
        <input type="text" name="hp" placeholder="" required>

        <label>Pesan Anda</label>
        <textarea name="pesan" rows="4" placeholder="Tulis pesan" required></textarea>

        <button type="submit" class="contact-btn">Kirim Pesan</button>
    </form>
</section>
<!---FOOTER--->
<footer class="footer">
    <p>© 2025 Senja Resto • Cita Rasa Elegan dalam Setiap Sajian</p>
</footer>

    
  </body>
</html>
