<?php
$pageTitle = 'Tentang Kami';
$sent = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $message) $sent = true;
    else $error = 'Mohon lengkapi nama, email yang valid, dan pesan.';
}
require __DIR__ . '/includes/header.php';
?>
<main class="page-shell">
  <div class="page-intro"><span class="eyebrow">CERITA KAMI</span><h1>Tentang <em>RuangBaca.</em></h1><p>Ruang kecil untuk buku-buku besar dan ide-ide yang terus tumbuh.</p></div>
  <section class="about-panel"><div class="about-mark">RB<span>.</span></div><div><span class="eyebrow">MISI KAMI</span><h2>Buku bukan sekadar benda. Ia adalah pintu menuju cara pandang yang baru.</h2><p>RuangBaca adalah konsep toko buku independen yang mengkurasi bacaan lintas genre. Kami percaya setiap orang berhak menemukan cerita yang terasa dekat, sekaligus menantang pemikirannya.</p></div></section>
  <section class="contact-section">
    <div><span class="eyebrow">SAPA KAMI</span><h2>Punya cerita<br>untuk dibagikan?</h2><p>Kirim pesan atau saran untuk RuangBaca.</p></div>
    <div>
      <?php if ($sent): ?><p class="notice">Terima kasih, <?= htmlspecialchars($name) ?>. Pesan kamu berhasil divalidasi (demo).</p><?php else: ?>
        <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <form class="contact-form" method="post">
          <label>Nama<input name="name" required placeholder="Nama kamu"></label>
          <label>Email<input type="email" name="email" required placeholder="nama@email.com"></label>
          <label>Pesan<textarea name="message" rows="4" required placeholder="Tulis pesan kamu..."></textarea></label>
          <button class="button button-dark" type="submit">Kirim pesan ↗</button>
        </form>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
