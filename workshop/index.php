<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = ["r.Title NOT IN ('JS Audio Summary', 'VS Code Setup for Mac', 'VS Code Setup for Windows')"];
$params = [];
if ($search !== '') {
    $where[] = 'r.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'r.Platform = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Resource r';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT r.ResourceID, r.Title, r.ResourceType, r.Platform, r.ResourceURL, r.ModuleID, r.Snippet, r.MainImage'
     . $fromSql . $whereSql
     . ' ORDER BY r.ResourceID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// pictures to show when a resource has no uploaded image
$defaultImages = [
    'slides' => 'desk.jpg',
    'video' => 'laps_1.jpg',
    'audio' => 'earphones.jpg',
    'code' => 'laps_1.jpg',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <section class="top-nav">
    <header>
      <a href="#home">
        <img src="logo.png" alt="Learn Loop Logo" class="logo-img">
      </a>
    </header>
    <nav class="navbar">
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="#courses">Resources</a></li>
        <li><a href="add.php">Add Resource</a></li>
        <li><a href="#media">Watch/Listen</a></li>
      </ul>
    </nav>
    <?php if (isset($_SESSION['user_id'])): ?>
      <a class="sign-btn bn20" href="logout.php">Logout</a>
    <?php else: ?>
      <a class="sign-btn bn20" href="login.php">Sign in</a>
    <?php endif; ?>
  </section>

  <main id="home">
    <article class="hero">
      <div class="hero-text">
        <h1>Build Full-Stack JavaScript Apps.</h1>
        <p>Go from writing your first lines of JavaScript to running scalable Node.js backends. Follow structured roadmaps and watch hands-on tutorials.</p>
        <a href="#courses" class="primary-btn">Explore Resources</a>
      </div>
      <figure class="hero-image">
        <img src="code.jpg" alt="JavaScript code displayed on a laptop screen" />
        <figcaption>Fig: 1.1 Modern JavaScript Development</figcaption>
      </figure>
    </article>


    <form method="get" action="index.php" class="search-form">
      <input type="search" name="q" placeholder="Search"
             value="<?= htmlspecialchars($search) ?>">
      <select name="filter">
        <option value="">All Platforms</option>
        <option value="All" <?= $filter === 'All' ? 'selected' : '' ?>>All</option>
        <option value="Windows" <?= $filter === 'Windows' ? 'selected' : '' ?>>Windows</option>
        <option value="Mac OS" <?= $filter === 'Mac OS' ? 'selected' : '' ?>>Mac OS</option>
      </select>
      <button type="submit">Search</button>
      <a href="index.php">Reset</a>
    </form>

    <section id="courses" class="basics">
      <?php if (!$rows): ?>
        <p>No records found.</p>
      <?php endif; ?>

      <?php foreach ($rows as $row): ?>
        <div>
          <article class="card">
            <?php if (!empty($row['MainImage'])): ?>
              <img src="uploads/<?= rawurlencode($row['MainImage']) ?>" alt="<?= htmlspecialchars($row['Title']) ?>">
            <?php else: ?>
              <?php $type = strtolower($row['ResourceType']); ?>
              <img src="<?= $defaultImages[$type] ?? 'desk.jpg' ?>" alt="<?= htmlspecialchars($row['Title']) ?>">
            <?php endif; ?>
            <h2><?= htmlspecialchars($row['Title']) ?></h2>
            <p class="card-tag">
              <?= htmlspecialchars($row['ResourceType']) ?> &bull;
              <?= htmlspecialchars($row['Platform']) ?> &bull;
              Module <?= (int) $row['ModuleID'] ?>
            </p>
            <?php if (!empty($row['Snippet'])): ?>
              <pre class="snnipet"><?= htmlspecialchars($row['Snippet']) ?></pre>
            <?php endif; ?>
            <p class="card-link">
              <a href="<?= htmlspecialchars($row['ResourceURL']) ?>" target="_blank" rel="noopener noreferrer">Open Resource</a>
            </p>
            <p class="card-actions">
              <a href="edit.php?id=<?= (int) $row['ResourceID'] ?>">Edit</a>
              <a href="delete.php?id=<?= (int) $row['ResourceID'] ?>">Delete</a>
            </p>
          </article>
        </div>
      <?php endforeach; ?>
    </section>


    <div class="pagination">
      <?php
      for ($i = 1; $i <= $totalPages; $i++) {
          $linkParams = ['page' => $i];
          if ($search !== '') {
              $linkParams['q'] = $search;
          }
          if ($filter !== '') {
              $linkParams['filter'] = $filter;
          }
          $url = 'index.php?' . http_build_query($linkParams);
          echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
      }
      ?>
    </div>

    <aside id="resources" class="tutorials">
      <h2>Tutorial on how to download VS code</h2>
      <div>
        <a href="https://youtu.be/wU7IQLIOwoo?si=82x9UyWvymp2XYxH" target="_blank">Windows</a>
        <a href="https://youtu.be/DA03DODTP5w?si=H9-1eNWYA30eNlkD" target="_blank">Mac OS</a>
      </div>
    </aside>

    <section id="media" class="audio">
      <audio controls>
        <source src="audio.mp3" type="audio/mpeg">
      </audio>
    </section>

    <section id="video" class="video">
      <video controls width="640">
        <source src="video.webm" type="video/webm">
        Your browser does not support the video tag.
      </video>
    </section>
  </main>

  <footer class="site-footer">
    <div class="footer-container">
      <div class="footer-brand">
        <a href="#home">
          <img src="logo.png" alt="Learn Loop Logo" class="footer-logo" />
        </a>
        <p>Your student hub for mastering modern JavaScript and Node.js backends.</p>
      </div>

      <div class="footer-links">
        <h4>Platform</h4>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="#courses">Resources</a></li>
          <li><a href="add.php">Add Resource</a></li>
          <li><a href="#media">Watch/Listen</a></li>
        </ul>
      </div>

      <div class="footer-links">
        <h4>Learning Tracks</h4>
        <ul>
          <li><a href="#courses">JavaScript ES6+</a></li>
          <li><a href="#video">Node.js</a></li>
          <li><a href="https://developer.mozilla.org/en-US/docs/Web/JavaScript" target="_blank">MDN JS Docs</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; 2026 Learn Loop. All rights reserved.</p>
    </div>
  </footer>

</body>
</html>