<?php
$wallpaperSource = 'https://ihypress.de/wallpapers/astronomy/wallpaper.php?image=';
$wallpapers = [
  'messier74' => ['title' => 'Messier 74', 'image' => '50'],
  'eagle' => ['title' => 'Eagle Nebula', 'image' => '45'],
  'monkey-head' => ['title' => 'Monkey Head Nebula', 'image' => '39'],
  'hubble-deep-field' => ['title' => 'Hubble Deep Field', 'image' => '31'],
  'pillars' => ['title' => 'Pillars of Creation', 'image' => '01'],
];

header('Cache-Control: private, no-store');
$savedWallpaper = $_COOKIE['fav_wallpaper'] ?? '';
$favorite = is_string($savedWallpaper) && isset($wallpapers[$savedWallpaper]) ? $savedWallpaper : null;

$rows = $columns = null;
$tableError = $wallpaperError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $form = $_POST['form'] ?? '';
  if ($form === 'wallpaper') {
    $choice = $_POST['wallpaper'] ?? '';
    if (!is_string($choice) || !isset($wallpapers[$choice])) {
      $wallpaperError = 'Select one of the wallpapers below and try again.';
    } elseif (
      setcookie('fav_wallpaper', $choice, [
        'expires' => time() + 172800,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
      ])
    ) {
      header('Location: ./#wallpapers', true, 303);
      exit();
    } else {
      $wallpaperError = 'Your favorite could not be saved. Please try again.';
    }
  } elseif ($form === 'table') {
    $range = ['options' => ['min_range' => 3, 'max_range' => 12]];
    $rows = filter_input(INPUT_POST, 'rows', FILTER_VALIDATE_INT, $range);
    $columns = filter_input(INPUT_POST, 'columns', FILTER_VALIDATE_INT, $range);
    if (!is_int($rows) || !is_int($columns)) {
      $tableError = 'Enter a whole number from 3 to 12 in both fields, then submit again.';
      $rows = $columns = null;
    }
  }
}

date_default_timezone_set('America/Toronto');
$hour = (int) date('G');
if ($hour >= 5 && $hour < 12) {
  $theme = 'morning';
} elseif ($hour >= 12 && $hour < 17) {
  $theme = 'afternoon';
} elseif ($hour >= 17 && $hour < 21) {
  $theme = 'evening';
} else {
  $theme = 'night';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lab 08 | PHP | William Khine</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body>
  <header class="site-header">
    <h1>William Khine</h1>
    <p>CPS530 — Lab 08: Server-Side Programming with PHP</p>
    <nav><a href="../">Home</a></nav>
  </header>
  <main>
    <section>
      <h2>Problem 1: Time-Aware Greeting</h2>
      <div class="hero <?= $theme ?>">
        <p>Good <?= $theme ?></p>
      </div>
    </section>

    <section id="multiplication">
      <h2>Problem 2: Multiplication Table</h2>
      <p id="table-help">Enter a whole number from 3 to 12 for each dimension.</p>
      <?php if ($tableError): ?>
        <p class="error" id="table-error" role="alert"><?= $tableError ?></p>
      <?php endif; ?>
      <form action="./#multiplication" method="post" novalidate>
        <input type="hidden" name="form" value="table">
        <div class="dimensions">
          <div>
            <label for="rows">Rows</label>
            <input id="rows" name="rows" type="number" min="3" max="12" step="1" required
              aria-describedby="table-help<?= $tableError ? ' table-error' : '' ?>" value="<?= $rows ?>">
          </div>
          <div>
            <label for="columns">Columns</label>
            <input id="columns" name="columns" type="number" min="3" max="12" step="1" required
              aria-describedby="table-help<?= $tableError ? ' table-error' : '' ?>" value="<?= $columns ?>">
          </div>
        </div>
        <button type="submit">Generate table</button>
      </form>
      <?php if ($rows !== null): ?>
        <div class="table-scroll" role="region" aria-labelledby="table-caption" tabindex="0">
          <table>
            <caption id="table-caption"><?= $rows ?> × <?= $columns ?> multiplication table</caption>
            <thead>
              <tr>
                <th scope="col">×</th>
                <?php for ($column = 1; $column <= $columns; $column++): ?>
                  <th scope="col"><?= $column ?></th>
                <?php endfor; ?>
              </tr>
            </thead>
            <tbody>
              <?php for ($row = 1; $row <= $rows; $row++): ?>
                <tr>
                  <th scope="row"><?= $row ?></th>
                  <?php for ($column = 1; $column <= $columns; $column++): ?>
                    <td><?= $row * $column ?></td>
                  <?php endfor; ?>
                </tr>
              <?php endfor; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>

    <section id="wallpapers">
      <h2>Problem 3: Favorite Astronomical Wallpaper</h2>
      <?php if ($favorite !== null): ?>
        <figure class="wallpaper-banner">
          <img class="wallpaper-header" src="<?= $wallpaperSource . $wallpapers[$favorite]['image'] ?>" alt="">
          <figcaption>Your favorite · <?= $wallpapers[$favorite]['title'] ?></figcaption>
        </figure>
      <?php else: ?>
        <p>Welcome! Select your favorite astronomical wallpaper below to personalize your view.</p>
      <?php endif; ?>
      <?php if ($wallpaperError): ?>
        <p class="error" role="alert"><?= $wallpaperError ?></p>
      <?php endif; ?>
      <form action="./#wallpapers" method="post">
        <input type="hidden" name="form" value="wallpaper">
        <fieldset>
          <legend>Choose a wallpaper</legend>
          <div class="wallpaper-options">
            <?php foreach ($wallpapers as $id => $wallpaper): ?>
              <label class="wallpaper-option">
                <img
                  src="<?= $wallpaperSource . $wallpaper['image'] ?>"
                  alt=""
                  loading="lazy"
                  width="1920"
                  height="1080"
                >
                <span>
                  <input
                    type="radio"
                    name="wallpaper"
                    value="<?= $id ?>"
                    required<?= $favorite === $id ? ' checked' : '' ?>
                  >
                  <?= $wallpaper['title'] ?>
                </span>
              </label>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <button type="submit">Save favorite</button>
      </form>
    </section>
  </main>
  <footer>William Khine | 501164722 | Fall 2026</footer>
</body>
</html>
