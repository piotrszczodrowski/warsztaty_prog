<?php
// strefa czasowa
date_default_timezone_set('Europe/Warsaw');

// katalog/json
$jsonFile = 'tasks.json';
$uploadDir = 'uploads/';

// tworzenie katalogu
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// wczytanie pliku
function loadTasks($file) {
    if (!file_exists($file)) return [];
    $content = file_get_contents($file);
    return json_decode($content, true) ?: [];
}

function saveTasks($file, $tasks) {
    file_put_contents($file, json_encode($tasks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

$tasks = loadTasks($jsonFile);
$errors = [];
$success = "";

// usuwanie zadania
if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];
    if (isset($tasks[$id])) {
        // usuwanie załącznika
        if (!empty($tasks[$id]['attachment'])) {
            @unlink($uploadDir . $tasks[$id]['attachment']);
        }
        array_splice($tasks, $id, 1);
        saveTasks($jsonFile, $tasks);
        header("Location: index.php");
        exit;
    }
}

if (isset($_POST['clear_all'])) {
    // czyszczenie folderu uploads
    $files = glob($uploadDir . '*');
    foreach ($files as $file) {
        if (is_file($file)) unlink($file);
    }
    $tasks = [];
    saveTasks($jsonFile, $tasks);
    $success = "Wyczyszczono całą listę i usunięto pliki.";
}

// dodawanie zadania
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_task'])) {
    $title = trim($_POST['title'] ?? '');
    $category = $_POST['category'] ?? '';
    $priority = $_POST['priority'] ?? '';
    $status = $_POST['status'] ?? 'Nowe';
    $dueDate = $_POST['due_date'] ?? '';
    $desc = trim($_POST['desc'] ?? '');

    // walidacja
    if (empty($title)) $errors[] = "Tytuł jest wymagany.";
    if (empty($category)) $errors[] = "Kategoria jest wymagana.";
    if (empty($priority)) $errors[] = "Priorytet jest wymagany.";
    if (empty($dueDate)) $errors[] = "Data wykonania jest wymagana.";

    // upload
    $attachmentName = "";
    if (empty($errors) && isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
        $originalName = $_FILES['attachment']['name'];
        $uniqueName = time() . '_' . uniqid() . '_' . basename($originalName);

        if (move_uploaded_file($_FILES['attachment']['tmp_name'], $uploadDir . $uniqueName)) {
            $attachmentName = $uniqueName;
        } else {
            $errors[] = "Błąd podczas przenoszenia pliku.";
        }
    }

    if (empty($errors)) {
        $newTask = [
            'title' => $title,
            'desc' => $desc,
            'category' => $category,
            'priority' => $priority,
            'status' => $status,
            'due_date' => $dueDate,
            'attachment' => $attachmentName,
            'created_at' => time() // timestamp
        ];

        $tasks[] = $newTask;
        saveTasks($jsonFile, $tasks);
        $success = "Zadanie dodane pomyślnie!";

        // reset formularza
        $_POST = [];
    }
}

// statystyki
$stats = [
    'total' => count($tasks),
    'overdue' => 0,
    'priority' => ['Wysoki' => 0, 'Średni' => 0, 'Niski' => 0],
    'status' => ['Nowe' => 0, 'W toku' => 0, 'Zakończone' => 0]
];

foreach ($tasks as $t) {
    // zliczanie przeterminowanych
    $isOverdue = (strtotime($t['due_date']) < strtotime('today') && $t['status'] !== 'Zakończone');
    if ($isOverdue) $stats['overdue']++;

    if (isset($stats['priority'][$t['priority']])) $stats['priority'][$t['priority']]++;
    if (isset($stats['status'][$t['status']])) $stats['status'][$t['status']]++;
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Menedżer Zadań JSON</title>
    <style>
        body { font-family: sans-serif; background: #f0f2f5; padding: 20px; color: #333; }
        .container { max-width: 1000px; margin: 0 auto; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 20px; }
        .stat-card { background: white; padding: 15px; border-radius: 8px; text-align: center; border-bottom: 4px solid #3b82f6; }
        .overdue-alert { color: #dc3545; font-weight: bold; }
        .overdue-row { background-color: #fff1f0 !important; }
        form { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .full { grid-column: span 2; }
        label { font-weight: bold; display: block; margin-bottom: 5px; }
        input, select, textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #3b82f6; color: white; }
        .btn { padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; color: white; font-weight: bold; }
        .btn-add { background: #28a745; }
        .btn-delete { background: #dc3545; padding: 5px 10px; font-size: 0.8em; }
        .btn-clear { background: #6c757d; margin-bottom: 10px; }
        .error { color: #721c24; background: #f8d7da; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Menedżer Zadań (JSON + Upload)</h1>

    <div class="stats-grid">
        <div class="stat-card"><strong>Suma</strong><br><?= $stats['total'] ?></div>
        <div class="stat-card" style="border-color: #dc3545;"><strong>Po terminie</strong><br><?= $stats['overdue'] ?></div>
        <div class="stat-card"><strong>Priorytety</strong><br><small>W: <?= $stats['priority']['Wysoki'] ?> | Ś: <?= $stats['priority']['Średni'] ?> | N: <?= $stats['priority']['Niski'] ?></small></div>
        <div class="stat-card"><strong>Statusy</strong><br><small>N: <?= $stats['status']['Nowe'] ?> | T: <?= $stats['status']['W toku'] ?> | Z: <?= $stats['status']['Zakończone'] ?></small></div>
    </div>

    <div class="card">
        <h2>Dodaj zadanie</h2>
        <?php if (!empty($errors)): ?>
            <div class="error"><?= implode('<br>', $errors) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div style="color: green; margin-bottom: 15px;"><?= $success ?></div>
        <?php endif; ?>

        <form action="index.php" method="POST" enctype="multipart/form-data">
            <div>
                <label>Tytuł *</label>
                <input type="text" name="title" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
            </div>
            <div>
                <label>Kategoria *</label>
                <select name="category">
                    <option value="">Wybierz...</option>
                    <?php foreach (['Domowe', 'Praca', 'Nauka', 'Hobby', 'Inne'] as $cat): ?>
                        <option value="<?= $cat ?>" <?= (($_POST['category'] ?? '') == $cat) ? 'selected' : '' ?>><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="full">
                <label>Opis</label>
                <textarea name="desc"><?= htmlspecialchars($_POST['desc'] ?? '') ?></textarea>
            </div>
            <div>
                <label>Priorytet *</label>
                <select name="priority">
                    <option value="">Wybierz...</option>
                    <option value="Wysoki" <?= (($_POST['priority'] ?? '') == 'Wysoki') ? 'selected' : '' ?>>Wysoki</option>
                    <option value="Średni" <?= (($_POST['priority'] ?? '') == 'Średni') ? 'selected' : '' ?>>Średni</option>
                    <option value="Niski" <?= (($_POST['priority'] ?? '') == 'Niski') ? 'selected' : '' ?>>Niski</option>
                </select>
            </div>
            <div>
                <label>Status</label>
                <select name="status">
                    <option value="Nowe" <?= (($_POST['status'] ?? '') == 'Nowe') ? 'selected' : '' ?>>Nowe</option>
                    <option value="W toku" <?= (($_POST['status'] ?? '') == 'W toku') ? 'selected' : '' ?>>W toku</option>
                    <option value="Zakończone" <?= (($_POST['status'] ?? '') == 'Zakończone') ? 'selected' : '' ?>>Zakończone</option>
                </select>
            </div>
            <div>
                <label>Data wykonania *</label>
                <input type="date" name="due_date" value="<?= htmlspecialchars($_POST['due_date'] ?? '') ?>">
            </div>
            <div>
                <label>Załącznik (Etap 3)</label>
                <input type="file" name="attachment">
            </div>
            <button type="submit" name="add_task" class="btn btn-add full">Dodaj zadanie</button>
        </form>
    </div>

    <div class="card">
        <h2>Lista zadań</h2>
        <form method="POST" onsubmit="return confirm('Czy na pewno wyczyścić wszystko?')">
            <button type="submit" name="clear_all" class="btn btn-clear">Wyczyść wszystkie</button>
        </form>

        <?php if (empty($tasks)): ?>
            <p>Brak zadań w pliku JSON.</p>
        <?php else: ?>
            <table>
                <thead>
                <tr>
                    <th>Tytuł</th>
                    <th>Kategoria</th>
                    <th>Data utworzenia</th>
                    <th>Termin</th>
                    <th>Załącznik</th>
                    <th>Akcje</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($tasks as $id => $task):
                    $isOverdue = (strtotime($task['due_date']) < strtotime('today') && $task['status'] !== 'Zakończone');
                    ?>
                    <tr class="<?= $isOverdue ? 'overdue-row' : '' ?>">
                        <td>
                            <strong><?= htmlspecialchars($task['title']) ?></strong><br>
                            <small><?= htmlspecialchars($task['desc']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($task['category']) ?></td>
                        <td><?= date('d.m.Y H:i', $task['created_at']) ?></td>
                        <td class="<?= $isOverdue ? 'overdue-alert' : '' ?>">
                            <?= htmlspecialchars($task['due_date']) ?>
                            <?= $isOverdue ? '<br>PO TERMINIE!' : '' ?>
                        </td>
                        <td>
                            <?php if (!empty($task['attachment'])): ?>
                                <a href="<?= $uploadDir . $task['attachment'] ?>" target="_blank">Pobierz</a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="delete_id" value="<?= $id ?>">
                                <button type="submit" class="btn btn-delete">Usuń</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

</body>
</html>