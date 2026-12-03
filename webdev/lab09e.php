<?php
require_once __DIR__ . '/dbconnect.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$totalImages = 0;
$images = [];

if ($connect !== null) {
    try {
        $countResult = mysqli_query($connect, 'SELECT COUNT(*) AS total FROM pictures');
        $countRow = mysqli_fetch_assoc($countResult);
        $totalImages = (int) ($countRow['total'] ?? 0);
        mysqli_free_result($countResult);

        $imageResult = mysqli_query(
            $connect,
            'SELECT file, description FROM pictures ORDER BY `date` DESC, picture_id DESC'
        );
        while ($row = mysqli_fetch_assoc($imageResult)) {
            $images[] = $row;
        }
        mysqli_free_result($imageResult);
    } catch (mysqli_sql_exception $ex) {
        $dbError = 'Database query failed: ' . $ex->getMessage();
    }
    mysqli_close($connect);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lab 09e | Image Gallery &amp; Counter | William Khine</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body>
  <header class="site-header">
    <h1>William Khine</h1>
    <p>CPS530 — Lab 09/10: Travel Photo Database with PHP &amp; MySQL</p>
    <nav aria-label="Lab 09 navigation">
      <ul>
        <li><a href="https://lab09.khine.dev/">Portal</a></li>
        <li><a href="lab09a">Populate</a></li>
        <li><a href="lab09b">Directory</a></li>
        <li><a href="lab09c">Ontario</a></li>
        <li><a href="lab09d">Search</a></li>
        <li><a href="lab09e" aria-current="page">Gallery</a></li>
        <li><a href="https://cs.torontomu.ca/~pkhine/">Home</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section>
      <h2>Problem 5: Responsive Image Gallery &amp; Asset Counter</h2>
      <?php if ($dbError !== ''): ?>
        <p class="error" role="alert"><?= e($dbError) ?></p>
      <?php else: ?>
        <div class="asset-counter" aria-label="Total images in database">
          <span class="asset-count"><?= $totalImages ?></span>
          <span class="asset-label">total images in the database</span>
        </div>
      <?php endif; ?>
    </section>

    <?php if ($dbError === ''): ?>
      <section aria-label="Image-only travel photo gallery">
        <?php if (count($images) === 0): ?>
          <p class="empty-state">
            No images are currently stored in the database. Run <a href="lab09a">Populate (lab09a)</a> first.
          </p>
        <?php else: ?>
          <div class="image-only-gallery">
            <?php foreach ($images as $img): ?>
              <div class="gallery-tile">
                <img src="<?= e($img['file']) ?>" alt="<?= e($img['description']) ?>" loading="lazy">
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    <?php endif; ?>
  </main>

  <footer>William Khine | 501164722 | Fall 2026</footer>
</body>
</html>
