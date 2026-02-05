<?php
// Mengambil koneksi database dari file db.php
require 'db.php';

// --- LOGIKA PROGRAM ---

// Menambah tugas baru
if (isset($_POST['add_task']) && !empty($_POST['task'])) {
    $task = $_POST['task'];
    $stmt = $pdo->prepare("INSERT INTO tasks (task) VALUES (?)");
    $stmt->execute([$task]);
}

// Menandai tugas sebagai selesai
if (isset($_GET['done'])) {
    $id = $_GET['done'];
    $stmt = $pdo->prepare("UPDATE tasks SET status = 1 WHERE id = ?");
    $stmt->execute([$id]);
}

// Menghapus tugas
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
    $stmt->execute([$id]);
}

// Mengambil daftar tugas dari database
$stmt = $pdo->query("SELECT * FROM tasks ORDER BY created_at DESC");
$tasks = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>To-Do List Saya</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; display: flex; justify-content: center; padding: 50px; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 400px; }
        .done { text-decoration: line-through; color: gray; }
        ul { list-style: none; padding: 0; }
        li { background: #eee; margin: 5px 0; padding: 10px; display: flex; justify-content: space-between; }
        input[type="text"] { width: 70%; padding: 8px; }
        button { padding: 8px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Daftar Tugas</h2>
        <form method="POST">
            <input type="text" name="task" placeholder="Tugas baru..." required>
            <button type="submit" name="add_task">Tambah</button>
        </form>
        <ul>
            <?php foreach ($tasks as $t): ?>
                <li>
                    <span class="<?= $t['status'] ? 'done' : '' ?>">
                        <?= htmlspecialchars($t['task']) ?>
                    </span>
                    <div>
                        <?php if (!$t['status']): ?>
                            <a href="?done=<?= $t['id'] ?>">✅</a>
                        <?php endif; ?>
                        <a href="?delete=<?= $t['id'] ?>" onclick="return confirm('Hapus?')">❌</a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>