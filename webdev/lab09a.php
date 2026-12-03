<?php
require_once __DIR__ . '/dbconnect.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$defaultPictures = [
    [
        'picture_id' => 1,
        'description' => 'Horseshoe Falls sending cool mist into the summer sky at Niagara Falls.',
        'location' => 'Niagara Falls, Ontario',
        'date' => '2025-07-18',
        'file' => 'niagara_falls.jpg',
    ],
    [
        'picture_id' => 2,
        'description' => 'Toronto skyline and the CN Tower overlooking Lake Ontario at dusk.',
        'location' => 'Toronto, Ontario',
        'date' => '2025-09-14',
        'file' => 'toronto_skyline.jpg',
    ],
    [
        'picture_id' => 3,
        'description' => 'Autumn maple foliage reflected across a calm lake in Algonquin Provincial Park.',
        'location' => 'Algonquin Park, Ontario',
        'date' => '2024-10-12',
        'file' => 'algonquin_park.jpg',
    ],
    [
        'picture_id' => 4,
        'description' => 'Gothic Revival architecture and the Peace Tower rising above Parliament Hill.',
        'location' => 'Ottawa, Ontario',
        'date' => '2024-06-22',
        'file' => 'parliament_hill.jpg',
    ],
    [
        'picture_id' => 5,
        'description' => 'Clear turquoise Georgian Bay water meeting rugged limestone cliffs near Tobermory.',
        'location' => 'Tobermory, Ontario',
        'date' => '2023-08-05',
        'file' => 'tobermory_coast.jpg',
    ],
    [
        'picture_id' => 6,
        'description' => 'The Yukon River winding through the green boreal forest under a wide summer sky.',
        'location' => 'Dawson City, Yukon, Canada',
        'date' => '2026-06-15',
        'file' => 'yukon_river.jpg',
    ],
    [
        'picture_id' => 7,
        'description' => 'Glacier-fed turquoise water of Moraine Lake framed by the Valley of the Ten Peaks.',
        'location' => 'Banff, Alberta',
        'date' => '2025-08-29',
        'file' => 'banff_moraine.jpg',
    ],
    [
        'picture_id' => 8,
        'description' => 'Vermilion torii gates lining the forested hillside trail at Fushimi Inari Taisha.',
        'location' => 'Kyoto, Japan',
        'date' => '2024-04-09',
        'file' => 'kyoto_fushimi.jpg',
    ],
    [
        'picture_id' => 9,
        'description' => 'Historic palazzi and boats lining the Grand Canal under golden afternoon light.',
        'location' => 'Venice, Italy',
        'date' => '2023-05-19',
        'file' => 'venice_canal.jpg',
    ],
    [
        'picture_id' => 10,
        'description' => 'Ancient brick pagodas rising through warm morning mist across the plains of Bagan.',
        'location' => 'Bagan, Myanmar',
        'date' => '2023-11-28',
        'file' => 'bagan_temples.jpg',
    ],
    [
        'picture_id' => 11,
        'description' => 'Mount Kirkjufell and cascading waterfalls beneath a clear Arctic twilight sky.',
        'location' => 'Grundarfjordur, Iceland',
        'date' => '2022-09-10',
        'file' => 'kirkjufell_iceland.jpg',
    ],
    [
        'picture_id' => 12,
        'description' => 'The Eiffel Tower rising above stone bridges and tree-lined embankments along the Seine.',
        'location' => 'Paris, France',
        'date' => '2026-05-03',
        'file' => 'paris_seine.jpg',
    ],
];

$notice = '';
$formError = '';
$pictures = [];
$formDescription = '';
$formLocation = '';
$formDate = '';
$formFile = '';

if ($connect !== null) {
    try {
        $createSql = "CREATE TABLE IF NOT EXISTS pictures (
            picture_id INT PRIMARY KEY,
            description TEXT NOT NULL,
            location VARCHAR(150) NOT NULL,
            `date` DATE NOT NULL,
            file VARCHAR(255) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        mysqli_query($connect, $createSql);

        $action = $_POST['action'] ?? '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'reset') {
            mysqli_query($connect, 'TRUNCATE TABLE pictures');
            $stmt = mysqli_prepare(
                $connect,
                'INSERT INTO pictures (picture_id, description, location, `date`, file) VALUES (?, ?, ?, ?, ?)'
            );
            foreach ($defaultPictures as $pic) {
                mysqli_stmt_bind_param(
                    $stmt,
                    'issss',
                    $pic['picture_id'],
                    $pic['description'],
                    $pic['location'],
                    $pic['date'],
                    $pic['file']
                );
                mysqli_stmt_execute($stmt);
            }
            mysqli_stmt_close($stmt);
            $notice = 'Reset the pictures table and populated all 12 default travel photo records.';
        } elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'add') {
            $formDescription = trim((string) ($_POST['description'] ?? ''));
            $formLocation = trim((string) ($_POST['location'] ?? ''));
            $formDate = trim((string) ($_POST['date'] ?? ''));
            $formFile = trim((string) ($_POST['file'] ?? ''));

            $dateValid = false;
            if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $formDate, $m) === 1) {
                $dateValid = checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
            }

            $fileValid = preg_match('/^[A-Za-z0-9._-]+\.(jpe?g|png|gif|webp)$/i', $formFile) === 1
                && strpos($formFile, '..') === false
                && is_file(__DIR__ . '/' . $formFile);

            if ($formDescription === '' || strlen($formDescription) > 500) {
                $formError = 'Enter a short description (1 to 500 characters).';
            } elseif ($formLocation === '' || strlen($formLocation) > 150) {
                $formError = 'Enter a location with province or country (e.g., Kingston, Ontario).';
            } elseif (!$dateValid) {
                $formError = 'Enter a valid date in YYYY-MM-DD format.';
            } elseif (!$fileValid) {
                $formError = 'Enter an existing image filename located in the webdev folder (no URLs or paths).';
            } else {
                $nextResult = mysqli_query($connect, 'SELECT COALESCE(MAX(picture_id), 0) + 1 AS next_id FROM pictures');
                $nextRow = mysqli_fetch_assoc($nextResult);
                mysqli_free_result($nextResult);
                $nextId = (int) ($nextRow['next_id'] ?? 1);

                $stmt = mysqli_prepare(
                    $connect,
                    'INSERT INTO pictures (picture_id, description, location, `date`, file) VALUES (?, ?, ?, ?, ?)'
                );
                mysqli_stmt_bind_param($stmt, 'issss', $nextId, $formDescription, $formLocation, $formDate, $formFile);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                $notice = "Added picture #{$nextId} ({$formFile}) to the pictures table.";
                $formDescription = $formLocation = $formDate = $formFile = '';
            }
        } else {
            $stmt = mysqli_prepare(
                $connect,
                'INSERT IGNORE INTO pictures (picture_id, description, location, `date`, file) VALUES (?, ?, ?, ?, ?)'
            );
            $inserted = 0;
            foreach ($defaultPictures as $pic) {
                mysqli_stmt_bind_param(
                    $stmt,
                    'issss',
                    $pic['picture_id'],
                    $pic['description'],
                    $pic['location'],
                    $pic['date'],
                    $pic['file']
                );
                mysqli_stmt_execute($stmt);
                $inserted += mysqli_stmt_affected_rows($stmt);
            }
            mysqli_stmt_close($stmt);

            if ($inserted > 0) {
                $notice = "Inserted {$inserted} travel photo record(s) into the pictures table.";
            } else {
                $notice = 'Database table verified: all default travel photo records are already present.';
            }
        }

        $listResult = mysqli_query(
            $connect,
            'SELECT picture_id, description, location, `date`, file FROM pictures ORDER BY picture_id ASC'
        );
        while ($row = mysqli_fetch_assoc($listResult)) {
            $pictures[] = $row;
        }
        mysqli_free_result($listResult);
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
  <title>Lab 09a | Populate Travel Photo Database | William Khine</title>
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
        <li><a href="lab09a" aria-current="page">Populate</a></li>
        <li><a href="lab09b">Directory</a></li>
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
        <h2>Problem 1: Populating the Travel Photo Database</h2>
        <span class="count-pill"><?= count($pictures) ?> records</span>
      </div>

      <?php if ($dbError !== ''): ?>
        <p class="error" role="alert"><?= e($dbError) ?></p>
      <?php elseif ($notice !== ''): ?>
        <p class="notice"><?= e($notice) ?></p>
      <?php endif; ?>

      <p>
        This script ensures the <code>pictures</code> table exists and populates it with 12 travel photo
        records using procedural <code>mysqli_</code> prepared statements.
      </p>

      <div class="actions-row">
        <form action="lab09a" method="post">
          <input type="hidden" name="action" value="reset">
          <button type="submit" class="button-secondary">Restore Default 12 Records</button>
        </form>
        <a class="button-link" href="lab09b">View Sorted Directory</a>
      </div>

      <?php if (count($pictures) > 0): ?>
        <div class="table-scroll" role="region" aria-label="Populated pictures table" tabindex="0">
          <table class="directory-table">
            <thead>
              <tr>
                <th scope="col">ID</th>
                <th scope="col">Preview</th>
                <th scope="col">Location</th>
                <th scope="col">Date</th>
                <th scope="col">Description</th>
                <th scope="col">File</th>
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
                  <td><?= e($pic['location']) ?></td>
                  <td class="mono"><?= e($pic['date']) ?></td>
                  <td><?= e($pic['description']) ?></td>
                  <td class="mono"><?= e($pic['file']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>

    <section>
      <h2>Add a Picture Record</h2>
      <p class="hint">
        Optional form to insert another record referencing an image file already stored in this folder.
      </p>

      <?php if ($formError !== ''): ?>
        <p class="error" role="alert"><?= e($formError) ?></p>
      <?php endif; ?>

      <form action="lab09a" method="post">
        <input type="hidden" name="action" value="add">
        <div class="form-grid">
          <div class="field">
            <label for="location">Location (City, Province/Country)</label>
            <input
              id="location"
              name="location"
              type="text"
              maxlength="150"
              placeholder="e.g., Kingston, Ontario"
              value="<?= e($formLocation) ?>"
              required
            >
          </div>
          <div class="field">
            <label for="date">Date Taken (YYYY-MM-DD)</label>
            <input
              id="date"
              name="date"
              type="date"
              value="<?= e($formDate) ?>"
              required
            >
          </div>
          <div class="field">
            <label for="file">Image Filename (same folder)</label>
            <input
              id="file"
              name="file"
              type="text"
              maxlength="255"
              placeholder="e.g., niagara_falls.jpg"
              value="<?= e($formFile) ?>"
              required
            >
          </div>
          <div class="field field-full">
            <label for="description">Description</label>
            <input
              id="description"
              name="description"
              type="text"
              maxlength="500"
              placeholder="Brief description of the travel photograph"
              value="<?= e($formDescription) ?>"
              required
            >
          </div>
        </div>
        <button type="submit">Insert Picture Record</button>
      </form>
    </section>
  </main>

  <footer>William Khine | 501164722 | Fall 2026</footer>
</body>
</html>
