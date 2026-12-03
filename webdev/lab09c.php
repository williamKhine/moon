<?php
require_once __DIR__ . '/dbconnect.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$ontarioPhotos = [];

if ($connect !== null) {
    try {
        $sql = "SELECT picture_id, description, location, `date`, file
                FROM pictures
                WHERE location LIKE '%Ontario%'
                ORDER BY `date` DESC, picture_id DESC";
        $result = mysqli_query($connect, $sql);
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $ontarioPhotos[] = $row;
            }
        }
        mysqli_free_result($result);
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
  <title>Lab 09c | Ontario Photos | William Khine</title>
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
        <li><a href="lab09c" aria-current="page">Ontario</a></li>
        <li><a href="lab09d">Search</a></li>
        <li><a href="lab09e">Gallery</a></li>
        <li><a href="https://cs.torontomu.ca/~pkhine/">Home</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section>
      <div class="section-header">
        <h2>Problem 3: Featured Gallery — Ontario Photos</h2>
        <span class="count-pill"><?= count($ontarioPhotos) ?> Ontario photo<?= count($ontarioPhotos) === 1 ? '' : 's' ?></span>
      </div>

      <?php if ($dbError !== ''): ?>
        <p class="error" role="alert"><?= e($dbError) ?></p>
      <?php elseif (count($ontarioPhotos) === 0): ?>
        <p class="empty-state">No photos taken in Ontario were found in the database.</p>
      <?php else: ?>
        <p>Photographs captured across Ontario, filtered via SQL and ordered from newest to oldest.</p>
        <div class="photo-grid">
          <?php foreach ($ontarioPhotos as $pic): ?>
            <figure class="photo-card">
              <img
                src="<?= e($pic['file']) ?>"
                alt="<?= e($pic['description']) ?>"
                loading="lazy"
              >
              <figcaption>
                <p class="photo-location"><?= e($pic['location']) ?></p>
                <p class="photo-description"><?= e($pic['description']) ?></p>
              </figcaption>
            </figure>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </main>

  <footer>William Khine | 501164722 | Fall 2026</footer>
</body>
</html>
