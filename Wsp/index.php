<?php
require_once 'functions.php';
require_once 'functions.php';


$featuredCourses = [
    [
        "title" => "String Interpolation with Template Literals",
        "topic" => "JS Basics",
        "description" => "Combine variables cleanly inside strings using backticks (`) instead of +.",
        "code" => "const studentName = \"YOUR_NAME\";\nconst moduleCount = 4;\nconst message = `Welcome back, \${studentName}! You have \${moduleCount} JS modules left.`;\nconsole.log(message);",
        "featured" => true,
        "category" => [
            "Code" => "JS101",
            "Level" => "Beginner",
            "Length" => "2 weeks"
        ]
    ],
    [
        "title" => "Filter & Transform Arrays",
        "topic" => "Arrays",
        "description" => "Extract completed lessons and create a clean list of titles in two lines.",
        "code" => "const lessons = [\n  { title: \"Variables\", done: true },\n  { title: \"DOM Events\", done: false },\n  { title: \"Async JS\", done: true }\n];\nconst completed = lessons\n  .filter(item => item.done)\n  .map(item => item.title);\nconsole.log(completed); // [\"Variables\", \"Async JS\"]",
        "featured" => false,
        "category" => [
            "Code" => "JS102",
            "Level" => "Intermediate",
            "Length" => "3 weeks"
        ]
    ],
    [
        "title" => "Toggle Dark Mode or Active State",
        "topic" => "DOM",
        "description" => "Select a button and toggle a CSS class on the page when clicked.",
        "code" => "const toggleBtn = document.querySelector(\"#theme-btn\");\ntoggleBtn.addEventListener(\"click\", () => {\n  document.body.classList.toggle(\"dark-theme\");\n});",
        "featured" => false,
        "category" => [
            "Code" => "JS103",
            "Level" => "Beginner",
            "Length" => "2 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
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
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#beginner-courses">Beginner</a></li>
        <li><a href="#media">Watch/Listen</a></li>
        <li><a href="#resources">Resources</a></li>
      </ul>
    </nav>
    <button class="sign-btn bn20">Sign in</button>
  </section>

  <main id="home">
    <article class="hero">
      <div class="hero-text">
        <h1>Build Full-Stack JavaScript Apps.</h1>
        <p>Go from writing your first lines of JavaScript to running scalable Node.js backends. Follow structured roadmaps and watch hands-on tutorials.</p>
        <a href="#courses" class="primary-btn">Explore JS Courses</a>
      </div>
      <figure class="hero-image">
        <img src="code.jpg" alt="JavaScript code displayed on a laptop screen" />
        <figcaption>Fig: 1.1  Modern JavaScript Development</figcaption>
      </figure>
    </article>

    <section id="courses" class="basics">
      <?php foreach ($featuredCourses as $course): ?>
        <div>
          <article>
            <h2><?= htmlspecialchars($course["title"]) ?></h2>
            <p><?= htmlspecialchars($course["topic"]) ?></p>
            <small>Description: <?= htmlspecialchars($course["description"]) ?></small>
            <br>
            <strong>Code:</strong>
            <div class="snnipet">
              <?= nl2br(htmlspecialchars($course["code"])) ?>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </section>

    <section id="beginner-courses" class="basics">
      <h2>Beginner Courses</h2>
      <?php foreach ($beginnerCourses as $course): ?>
        <div>
          <article>
            <h3><?= htmlspecialchars($course["title"]) ?></h3>
            <p><?= htmlspecialchars($course["topic"]) ?> &bull; <?= formatDuration((int) $course["category"]["Length"]) ?></p>
            <small>Description: <?= htmlspecialchars($course["description"]) ?></small>
          </article>
        </div>
      <?php endforeach; ?>
    </section>

    <section id="course-overview" class="basics">
      <h2>Courses at a Glance</h2>
      <ul>
        <?php foreach ($courseSummaries as $summary): ?>
          <li><?= htmlspecialchars($summary) ?></li>
        <?php endforeach; ?>
      </ul>
      <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
    </section>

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
          <li><a href="#home">Home</a></li>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#beginner-courses">Beginner</a></li>
          <li><a href="#media">Watch/Listen</a></li>
          <li><a href="#resources">Resources</a></li>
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