<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT ResourceID, Title, ResourceType, Platform, ResourceURL, ModuleID, Snippet, MainImage
     FROM Resource
     WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$title = $record['Title'];
$resourceType = $record['ResourceType'];
$platform = $record['Platform'];
$resourceUrl = $record['ResourceURL'];
$moduleId = (string) $record['ModuleID'];
$snippet = $record['Snippet'] ?? '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $resourceType = trim($_POST['resource_type'] ?? '');
    $platform = trim($_POST['platform'] ?? '');
    $resourceUrl = trim($_POST['resource_url'] ?? '');
    $moduleId = trim($_POST['module_id'] ?? '');
    $snippet = trim($_POST['snippet'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be 150 characters or less.';
    }
    if ($resourceType === '' || mb_strlen($resourceType) > 50) {
        $errors[] = 'Resource Type is required and must be 50 characters or less.';
    }
    if ($platform === '' || mb_strlen($platform) > 50) {
        $errors[] = 'Platform is required and must be 50 characters or less.';
    }
    if ($resourceUrl === '' || mb_strlen($resourceUrl) > 255) {
        $errors[] = 'Resource URL is required and must be 255 characters or less.';
    }

    if (mb_strlen($snippet) > 2000) {
        $errors[] = 'Code Snippet must be 2000 characters or less.';
    }

    $moduleIdInt = filter_var($moduleId, FILTER_VALIDATE_INT);
    if ($moduleIdInt === false || $moduleIdInt < 1) {
        $errors[] = 'Module ID must be a valid positive whole number.';
    } else {
        $check = $pdo->prepare('SELECT ModuleID FROM Module WHERE ModuleID = :mid');
        $check->execute(['mid' => $moduleIdInt]);
        if (!$check->fetch()) {
            $errors[] = 'That Module ID does not exist in the Module table.';
        }
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Resource
                 SET Title = :title,
                     ResourceType = :resource_type,
                     Platform = :platform,
                     ResourceURL = :resource_url,
                     ModuleID = :module_id,
                     Snippet = :snippet,
                     MainImage = COALESCE(:image, MainImage)
                 WHERE ResourceID = :id'
            );
            $stmt->execute([
                'title' => $title,
                'resource_type' => $resourceType,
                'platform' => $platform,
                'resource_url' => $resourceUrl,
                'module_id' => $moduleIdInt,
                'snippet' => $snippet === '' ? null : $snippet,
                'image' => $imageFile,
                'id' => $id,
            ]);

            if ($imageFile !== null && !empty($record['MainImage'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['MainImage']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Resource</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
  <a href="index.php">Home</a> |
  <a href="add.php">Add Resource</a> |
  <a href="logout.php">Logout</a>
</nav>

<h1>Edit Resource</h1>

<?php if ($errors): ?>
  <ul class="errors">
    <?php foreach ($errors as $error): ?>
      <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
  <label for="title">Title</label><br>
  <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>"><br><br>

  <label for="resource_type">Resource Type</label><br>
  <input type="text" id="resource_type" name="resource_type" value="<?= htmlspecialchars($resourceType) ?>"><br><br>

  <label for="platform">Platform</label><br>
  <input type="text" id="platform" name="platform" value="<?= htmlspecialchars($platform) ?>"><br><br>

  <label for="resource_url">Resource URL</label><br>
  <input type="text" id="resource_url" name="resource_url" value="<?= htmlspecialchars($resourceUrl) ?>"><br><br>

  <label for="module_id">Module ID</label><br>
  <input type="number" id="module_id" name="module_id" value="<?= htmlspecialchars($moduleId) ?>"><br><br>

  <label for="snippet">Code Snippet (optional)</label><br>
  <textarea id="snippet" name="snippet" rows="6"><?= htmlspecialchars($snippet) ?></textarea><br><br>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label><br>
  <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp"><br><br>

  <button type="submit">Save changes</button>
</form>

</body>
</html>