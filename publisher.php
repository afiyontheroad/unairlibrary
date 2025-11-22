<?php
include 'koneksi.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM publisher WHERE id=$id");
    header("Location: publisher.php");
    exit();
}

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $conn->query("INSERT INTO publisher (name, address, contact) VALUES ('$name', '$address', '$contact')");
    header("Location: publisher.php");
    exit();
}

$result = $conn->query("SELECT * FROM publisher");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Publisher</title>
    <style>
        :root {
            --bg: #e0e5ec;
            --shadow-light: #ffffff;
            --shadow-dark: #a3b1c6;
            --text: #2c3e50;
            --accent: #1a73e8;
            --radius: 14px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            font-family: 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        h2 {
            text-align: center;
            margin-bottom: 40px;
            font-size: 2rem;
            color: var(--text);
        }

        .wrapper {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 40px;
            max-width: 1200px;
            margin: auto;
        }

        .card {
            background: var(--bg);
            box-shadow: 8px 8px 16px var(--shadow-dark),
                        -8px -8px 16px var(--shadow-light);
            border-radius: var(--radius);
            padding: 30px;
        }

        .form-container {
            flex: 1 1 320px;
            max-width: 400px;
        }

        .form-container h3 {
            margin-top: 0;
            margin-bottom: 20px;
            color: var(--accent);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input, textarea {
            width: 100%;
            padding: 12px 14px;
            border: none;
            border-radius: var(--radius);
            background: var(--bg);
            box-shadow: inset 4px 4px 8px var(--shadow-dark),
                        inset -4px -4px 8px var(--shadow-light);
            font-size: 1rem;
        }

        button {
            background: var(--accent);
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: var(--radius);
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        button:hover {
            background:rgb(255, 201, 25);
        }

        .read-more {
            background: var(--accent);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: var(--radius);
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .read-more:hover {
            background:rgb(255, 201, 25);
        }

        .data-list {
            flex: 2 1 400px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
        }

        .data-card {
            background: var(--bg);
            box-shadow: 6px 6px 12px var(--shadow-dark),
                        -6px -6px 12px var(--shadow-light);
            border-radius: var(--radius);
            padding: 20px;
            transition: 0.3s ease;
        }

        .data-card:hover {
            transform: translateY(-4px);
        }

        .data-title {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--accent);
            margin-bottom: 10px;
        }

        .data-text {
            margin: 5px 0;
        }

        .actions {
            margin-top: 12px;
        }

        .actions a {
            text-decoration: none;
            font-weight: bold;
            font-size: 0.9rem;
            padding: 6px 12px;
            border-radius: var(--radius);
            margin-right: 8px;
            display: inline-block;
        }

        .edit-btn {
            background: #f0ad4e;
            color: white;
        }

        .edit-btn:hover {
            background: #ec971f;
        }

        .delete-btn {
            background: #d9534f;
            color: white;
        }

        .delete-btn:hover {
            background: #c9302c;
        }

        @media (max-width: 768px) {
            .wrapper {
                flex-direction: column;
                gap: 30px;
            }

            .data-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <h2>📚 Publisher Manager</h2>

    <div class="wrapper">
        <!-- Form Input -->
        <div class="form-container card">
            <h3>Tambah Publisher</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="address" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label>Kontak</label>
                    <input type="text" name="contact" required>
                </div>
                <button type="submit" name="submit">+ Tambah</button>
                <a href="index.php" class="read-more">Kembali</a>
            </form>
        </div>

        <!-- Data Cards -->
        <div class="data-list">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="data-card">
                    <div class="data-title"><?= htmlspecialchars($row['name']) ?></div>
                    <div class="data-text"><strong>Alamat:</strong> <?= htmlspecialchars($row['address']) ?></div>
                    <div class="data-text"><strong>Kontak:</strong> <?= htmlspecialchars($row['contact']) ?></div>
                    <div class="actions">
                        <a href="editpublisher.php?id=<?= $row['id'] ?>" class="edit-btn">✏️ Edit</a>
                        <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus?')" class="delete-btn">🗑️ Hapus</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

</body>
</html>
