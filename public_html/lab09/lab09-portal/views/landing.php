<?php
$e = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lab 09/10 | Travel Photo Portal | William Khine</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body>
  <header class="site-header">
    <h1>William Khine</h1>
    <p>CPS530 — Lab 09/10: Travel Photo Database Portal (FlightPHP)</p>
    <nav aria-label="Portal navigation">
      <ul>
        <li><a href="/" aria-current="page">Portal</a></li>
        <li><a href="https://cs.torontomu.ca/~pkhine/">CS Home</a></li>
        <li><a href="<?= $e($baseUrl) ?>/lab09a">Populate</a></li>
        <li><a href="<?= $e($baseUrl) ?>/lab09b">Directory</a></li>
        <li><a href="<?= $e($baseUrl) ?>/lab09c">Ontario</a></li>
        <li><a href="<?= $e($baseUrl) ?>/lab09d">Search</a></li>
        <li><a href="<?= $e($baseUrl) ?>/lab09e">Gallery</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section class="intro-section">
      <div class="section-header">
        <h2>Travel Photo Application Overview</h2>
        <span class="badge">FlightPHP · External Host</span>
      </div>
      <p>
        This portal is powered by the <strong>FlightPHP</strong> micro-framework and serves as the
        unified entry point for my CPS530 Lab 09/10 travel photo application. The database-driven
        pages run on the departmental <code>webdev.cs.torontomu.ca</code> Unix server using MySQL
        and procedural <code>mysqli_</code> queries, with Apache <code>.htaccess</code> rewrite rules
        providing clean, extensionless URLs (<code>/lab09a</code> through <code>/lab09e</code>).
      </p>
      <p class="vpn-note">
        <strong>Network Note:</strong> Links to <code>webdev.cs.torontomu.ca</code> require the TMU
        Computer Science VPN or on-campus network access.
      </p>
    </section>

    <section>
      <h2>Lab 09/10 Sub-Tasks</h2>
      <div class="task-grid">
        <?php foreach ($tasks as $task): ?>
          <article class="task-card">
            <a class="task-thumb-link" href="<?= $e($task['url']) ?>">
              <img src="<?= $e($task['image']) ?>" alt="<?= $e($task['alt']) ?>" loading="lazy">
            </a>
            <div class="task-body">
              <div class="task-meta">
                <span class="problem-label"><?= $e($task['problem']) ?></span>
                <span class="topic-badge"><?= $e($task['topic']) ?></span>
              </div>
              <h3>
                <a href="<?= $e($task['url']) ?>"><?= $e($task['title']) ?></a>
              </h3>
              <p><?= $e($task['description']) ?></p>
              <div class="task-footer">
                <code>/<?= $e($task['id']) ?></code>
                <a class="button-link" href="<?= $e($task['url']) ?>">Open <?= $e($task['id']) ?></a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  </main>

  <footer>William Khine | 501164722 | Fall 2026</footer>
</body>
</html>
