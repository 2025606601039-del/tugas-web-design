<?php
require_once __DIR__ . '/includes/data.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if (!isset($_SESSION['wishlist'])) $_SESSION['wishlist'] = [];
    if ($action === 'add' && isset($bookById[$id]) && !in_array($id, $_SESSION['wishlist'])) $_SESSION['wishlist'][] = $id;
    if ($action === 'remove') $_SESSION['wishlist'] = array_values(array_diff($_SESSION['wishlist'], [$id]));
    $redirect = $action === 'add' ? 'wishlist.php?added=1' : 'wishlist.php';
    header('Location: ' . $redirect); exit;
}
$pageTitle = 'Wishlist';
$ids = $_SESSION['wishlist'] ?? [];
$savedBooks = array_filter($books, fn($b) => in_array($b['id'], $ids));
require __DIR__ . '/includes/header.php';
?>
<main class="page-shell">
  <div class="page-intro"><span class="eyebrow">DISIMPAN UNTUK NANTI</span><h1>Wishlist <em>bacaan.</em></h1><p>Daftar buku yang ingin kamu baca berikutnya.</p></div>
  <?php if (isset($_GET['added'])): ?><p class="notice">Buku berhasil disimpan ke wishlist.</p><?php endif; ?>
  <?php if ($savedBooks): ?>
    <div class="book-grid">
      <?php foreach ($savedBooks as $book): ?>
        <article class="book-card">
          <a class="cover cover-<?= $book['color'] ?>" href="detail.php?id=<?= $book['id'] ?>"><span><?= htmlspecialchars($book['category']) ?></span><strong><?= htmlspecialchars($book['cover']) ?></strong><small>RUANGBACA</small></a>
          <div class="book-info"><h3><a href="detail.php?id=<?= $book['id'] ?>"><?= htmlspecialchars($book['title']) ?></a></h3><p><?= htmlspecialchars($book['author']) ?></p>
            <form method="post"><input type="hidden" name="id" value="<?= $book['id'] ?>"><input type="hidden" name="action" value="remove"><button class="remove-link" type="submit">Hapus dari wishlist ×</button></form>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="empty-state"><div class="empty-icon">♡</div><h2>Wishlist kamu masih kosong.</h2><p>Simpan buku yang menarik perhatianmu dari halaman detail buku.</p><a class="button button-dark" href="katalog.php">Jelajahi katalog</a></div>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
