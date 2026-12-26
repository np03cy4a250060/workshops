<?php
require __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseName, Description, Level, LengthWeeks
     FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$errors = [];
$name = $record['CourseName'] ?? '';
$description = $record['Description'] ?? '';
$level = $record['Level'] ?? '';
$length = (string) ($record['LengthWeeks'] ?? '');
$levels = ['Beginner', 'Intermediate', 'Advanced'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = $_POST['level'] ?? '';
    $length = trim($_POST['length'] ?? '');

    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Name is required (maximum 100 characters).';
    }
    if (mb_strlen($description) > 255) {
        $errors[] = 'Description must be 255 characters or fewer.';
    }
    if (!in_array($level, $levels, true)) {
        $errors[] = 'Choose a valid level.';
    }
    if (filter_var($length, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
        $errors[] = 'Length must be a whole number of at least 1.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE Course
             SET CourseName = :name, Description = :description,
                 Level = :level, LengthWeeks = :length
             WHERE CourseID = :id'
        );
        $stmt->execute([
            'name' => $name,
            'description' => $description,
            'level' => $level,
            'length' => (int) $length,
            'id' => $id,
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Course – StudyHub</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php">StudyHub</a>
    <a href="logout.php">Logout</a>
</header>

<main class="layout">
    <div class="content">
        <h1>Edit Course</h1>

        <?php if ($errors): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post">
            <p><label for="name">Name</label><br>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>"></p>

            <p><label for="description">Description</label><br>
            <textarea id="description" name="description" rows="4" cols="40"><?= htmlspecialchars($description) ?></textarea></p>

            <p><label for="level">Level</label><br>
            <select id="level" name="level">
                <option value="">Choose a level</option>
                <?php foreach ($levels as $option): ?>
                    <option value="<?= $option ?>" <?= $level === $option ? 'selected' : '' ?>><?= $option ?></option>
                <?php endforeach; ?>
            </select></p>

            <p><label for="length">Length (weeks)</label><br>
            <input type="number" id="length" name="length" value="<?= htmlspecialchars($length) ?>"></p>

            <button type="submit" class="btn btn-primary">Save changes</button>
        </form>
    </div>
</main>
</body>
</html>