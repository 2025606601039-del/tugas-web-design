<article class="book-card">
  <a class="cover cover-<?= $book['color'] ?>" href="detail.php?id=<?= $book['id'] ?>" aria-label="Lihat <?= htmlspecialchars($book['title']) ?>">
    <span><?= htmlspecialchars($book['category']) ?></span><strong><?= htmlspecialchars($book['cover']) ?></strong><small>RUANGBACA • PILIHAN</small>
  </a>
  <div class="book-info">
    <div class="rating"><span>★★★★★</span> <?= number_format($book['rating'], 1) ?></div>
    <h3><a href="detail.php?id=<?= $book['id'] ?>"><?= htmlspecialchars($book['title']) ?></a></h3>
    <p><?= htmlspecialchars($book['author']) ?></p>
    <div class="book-bottom"><strong>Rp <?= number_format($book['price'], 0, ',', '.') ?></strong><a href="detail.php?id=<?= $book['id'] ?>" aria-label="Detail buku">↗</a></div>
  </div>
</article>
