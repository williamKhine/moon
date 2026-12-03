<?php
require_once __DIR__ . '/dbconnect.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$pictures = [];

if ($connect !== null) {
    try {
        $sql = 'SELECT picture_id, description, location, `date`, file FROM pictures ORDER BY `date` DESC, picture_id DESC';
        $result = mysqli_query($connect, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            $pictures[] = $row;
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
  <title>Lab 09b | Chronological Photo Directory | William Khine</title>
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
        <li><a href="lab09b" aria-current="page">Directory</a></li>
        <li><a href="lab09c">Ontario</a></li>
        <li><a href="lab09d">Search</a></li>
        <li><a href="lab09e">Gallery</a></li>
        <li><a href="https://cs.torontomu.ca/~pkhine/">Home</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section>
      <div class="section-header">
        <h2>Problem 2: Chronological Photo Directory</h2>
        <span class="count-pill"><?= count($pictures) ?> records · newest first</span>
      </div>

      <?php if ($dbError !== ''): ?>
        <p class="error" role="alert"><?= e($dbError) ?></p>
      <?php elseif (count($pictures) === 0): ?>
        <p class="empty-state">
          No photo records were found in the database. Run <a href="lab09a">Populate (lab09a)</a> first.
        </p>
      <?php else: ?>
        <p>
          All database fields (<code>picture_id</code>, <code>description</code>, <code>location</code>,
          <code>date</code>, and <code>file</code>) sorted in descending order by date taken.
        </p>
        <div class="table-scroll" role="region" aria-label="Chronological photo directory" tabindex="0">
          <table class="directory-table">
            <thead>
              <tr>
                <th scope="col">ID</th>
                <th scope="col">Preview</th>
                <th scope="col">Date Taken</th>
                <th scope="col">Location</th>
                <th scope="col">Description</th>
                <th scope="col">Image File</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($pictures as $pic): ?>
                <tr>
                  <td class="mono"><?= (int) $pic['picture_id'] ?></td>
                  <td>
                    <img
                      class="thumb"
                      src="<?= e($pic['file']) ?>"
                      alt="<?= e($pic['location']) ?>"
                      loading="lazy"
                    >
                  </td>
                  <td class="mono"><?= e($pic['date']) ?></td>
                  <td><strong><?= e($pic['location']) ?></strong></td>
                  <td><?= e($pic['description']) ?></td>
                  <td class="mono"><?= e($pic['file']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  </main>

  <footer>William Khine | 501164722 | Fall 2026</footer>
</body>
</html>
