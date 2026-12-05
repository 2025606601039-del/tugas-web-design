<?php
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'Beranda';
require __DIR__ . '/includes/header.php';
?>
<main>
  <section class="hero">
    <div class="hero-copy">
      <span class="eyebrow">TOKO BUKU INDEPENDEN</span>
      <h1>Temukan cerita yang <em>tinggal</em> lebih lama.</h1>
      <p>RuangBaca merayakan buku pilihan, penulis istimewa, dan sudut pandang baru. Temukan bacaan berikutnya di sini.</p>
      <div class="hero-actions">
        <a class="button button-dark" href="katalog.php">Jelajahi katalog <span>↗</span></a>
        <a class="text-link" href="tentang.php">Kenali RuangBaca</a>
      </div>
      <div class="hero-note"><span class="dot"></span> Kurasi kecil, cerita tanpa batas.</div>
    </div>
    <div class="hero-art" aria-label="Ilustrasi tumpukan buku">
      <div class="sun"></div><div class="plant">✳</div>
      <div class="book-stack">
        <div class="book book-one"><small>RUANG BACA</small><strong>SENI<br>MENJEDA</strong><span>CATATAN KECIL</span></div>
        <div class="book book-two"><small>KUMPULAN CERITA</small><strong>JALAN<br>PULANG</strong><span>EDISI PILIHAN</span></div>
        <div class="book book-three"><small>ESAI &amp; GAGASAN</small><strong>SEBUAH<br>KEMUNGKINAN</strong><span>RUANGBACA PRESS</span></div>
      </div>
      <div class="art-caption">BACA • RASA • BERTUMBUH</div>
    </div>
  </section>

  <section class="section">
    <div class="section-heading">
      <div><span class="eyebrow">PILIHAN KURATOR</span><h2>Buku yang layak<br>masuk daftar bacaanmu.</h2></div>
      <a class="text-link" href="katalog.php">Lihat semua buku ↗</a>
    </div>
    <div class="book-grid">
      <?php foreach (array_slice($books, 0, 4) as $book): ?>
        <?php include __DIR__ . '/includes/book-card.php'; ?>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="quote-band">
    <span class="eyebrow">CATATAN PEMBACA</span>
    <blockquote>“Toko buku yang membuat saya ingin membaca pelan-pelan lagi. Pilihannya terasa personal.”</blockquote>
    <p>— Nadia, pembaca RuangBaca</p>
  </section>
  <section class="newsletter">
    <div><span class="eyebrow">SURAT DARI RUANG BACA</span><h2>Temukan bacaan baru<br>setiap bulannya.</h2></div>
    <form class="newsletter-form" action="tentang.php" method="get">
      <label class="sr-only" for="email-news">Alamat email</label>
      <input id="email-news" type="email" name="email" placeholder="Alamat email kamu" required>
      <button class="button button-dark" type="submit">Ikut kabar kami ↗</button>
    </form>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
