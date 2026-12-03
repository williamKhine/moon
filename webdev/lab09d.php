<?php
require_once __DIR__ . '/dbconnect.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$locations = [];
$years = [];
$results = [];
$searched = isset($_GET['search']);
$selectedLocation = trim((string) ($_GET['location'] ?? ''));
$selectedYear = trim((string) ($_GET['year'] ?? ''));

if ($connect !== null) {
    try {
        $locResult = mysqli_query($connect, 'SELECT DISTINCT location FROM pictures ORDER BY location ASC');
        while ($row = mysqli_fetch_assoc($locResult)) {
            $locations[] = $row['location'];
        }
        mysqli_free_result($locResult);

        $yearResult = mysqli_query(
            $connect,
            'SELECT DISTINCT YEAR(`date`) AS photo_year FROM pictures ORDER BY photo_year DESC'
        );
        while ($row = mysqli_fetch_assoc($yearResult)) {
            if ($row['photo_year'] !== null) {
                $years[] = (string) $row['photo_year'];
            }
        }
        mysqli_free_result($yearResult);

        if ($selectedLocation !== '' && !in_array($selectedLocation, $locations, true)) {
            $selectedLocation = '';
        }
        if ($selectedYear !== '' && !in_array($selectedYear, $years, true)) {
            $selectedYear = '';
        }

        if ($searched) {
            $conditions = [];
            $types = '';
            $params = [];

            if ($selectedLocation !== '') {
                $conditions[] = 'location = ?';
                $types .= 's';
                $params[] = $selectedLocation;
            }
            if ($selectedYear !== '') {
                $conditions[] = 'YEAR(`date`) = ?';
                $types .= 'i';
                $params[] = (int) $selectedYear;
            }

            $sql = 'SELECT picture_id, description, location, `date`, file FROM pictures';
            if (count($conditions) > 0) {
                $sql .= ' WHERE ' . implode(' AND ', $conditions);
            }
            $sql .= ' ORDER BY `date` DESC, picture_id DESC';

            $stmt = mysqli_prepare($connect, $sql);
            if ($types !== '') {
                mysqli_stmt_bind_param($stmt, $types, ...$params);
            }
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $picId, $picDesc, $picLoc, $picDate, $picFile);
            while (mysqli_stmt_fetch($stmt)) {
                $results[] = [
                    'picture_id' => $picId,
                    'description' => $picDesc,
                    'location' => $picLoc,
                    'date' => $picDate,
                    'file' => $picFile,
                ];
            }
            mysqli_stmt_close($stmt);
        }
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
  <title>Lab 09d | Dynamic Photo Search | William Khine</title>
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
        <li><a href="lab09d" aria-current="page">Search</a></li>
        <li><a href="lab09e">Gallery</a></li>
        <li><a href="https://cs.torontomu.ca/~pkhine/">Home</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section>
      <h2>Problem 4: Dynamic Multi-Criteria Search &amp; Filter</h2>
      <p>
        Filter options below are generated live from distinct locations and years stored in MySQL.
      </p>

      <?php if ($dbError !== ''): ?>
        <p class="error" role="alert"><?= e($dbError) ?></p>
      <?php elseif (count($locations) === 0 && count($years) === 0): ?>
        <p class="empty-state">
          No database records are available yet. Run <a href="lab09a">Populate (lab09a)</a> first.
        </p>
      <?php else: ?>
        <form action="lab09d" method="get" class="filter-form">
          <input type="hidden" name="search" value="1">
          <div>
            <label for="location">Location</label>
            <select id="location" name="location">
              <option value=""<?= $selectedLocation === '' ? ' selected' : '' ?>>All locations</option>
              <?php foreach ($locations as $loc): ?>
                <option value="<?= e($loc) ?>"<?= $selectedLocation === $loc ? ' selected' : '' ?>>
                  <?= e($loc) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <fieldset>
            <legend>Year taken</legend>
            <div class="year-options">
              <label class="year-option">
                <input type="radio" name="year" value=""<?= $selectedYear === '' ? ' checked' : '' ?>>
                All years
              </label>
              <?php foreach ($years as $year): ?>
                <label class="year-option">
                  <input type="radio" name="year" value="<?= e($year) ?>"<?= $selectedYear === $year ? ' checked' : '' ?>>
                  <?= e($year) ?>
                </label>
              <?php endforeach; ?>
            </div>
          </fieldset>

          <div class="actions-row">
            <button type="submit">Search Photos</button>
            <a class="button-link button-secondary" href="lab09d">Reset</a>
          </div>
        </form>
      <?php endif; ?>
    </section>

    <?php if ($dbError === '' && $searched): ?>
      <section>
        <div class="section-header">
          <h2>Matching Travel Photos</h2>
          <span class="count-pill"><?= count($results) ?> match<?= count($results) === 1 ? '' : 'es' ?></span>
        </div>

        <?php if (count($results) === 0): ?>
          <p class="empty-state">No travel photos matched your selected location and year.</p>
        <?php else: ?>
          <div class="photo-grid">
            <?php foreach ($results as $pic): ?>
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
    <?php elseif ($dbError === ''): ?>
      <section>
        <p class="hint">
          Select a location and/or year above and click <strong>Search Photos</strong> to query the database.
        </p>
      </section>
    <?php endif; ?>
  </main>

  <footer>William Khine | 501164722 | Fall 2026</footer>
</body>
</html>
