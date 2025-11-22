<?php
include 'koneksi.php';

// Hapus data
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM books WHERE id=$id");
    header("Location: bookss.php");
    exit();
}

// Simpan data
if (isset($_POST['submit'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $author_id = intval($_POST['author_id']);
    $publisher_id = intval($_POST['publisher_id']);
    $year = $conn->real_escape_string($_POST['year']);
    $category = $conn->real_escape_string($_POST['category']);

    $sql = "INSERT INTO books (title, author_id, publisher_id, year, category)
            VALUES ('$title', $author_id, $publisher_id, '$year', '$category')";

    if (!$conn->query($sql)) {
        echo "<div class='error'>Error: " . $conn->error . "</div>";
    } else {
        header("Location: bookss.php");
        exit();
    }
}

$authors = $conn->query("SELECT * FROM authors");
$publishers = $conn->query("SELECT * FROM publisher");

$result = $conn->query("SELECT books.*, authors.name AS author_name, publisher.name AS publisher_name
    FROM books
    LEFT JOIN authors ON books.author_id = authors.id
    LEFT JOIN publisher ON books.publisher_id = publisher.id");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manajemen Buku</title>
    <style>
        :root {
            --primary-blue: #1d4ed8;
            --hover-blue: #2563eb;
            --yellow: #facc15;
            --light-gray: #f4f6f8;
            --dark-gray: #334155;
            --white: #fff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #fef9c3, #dbeafe);
            color: var(--dark-gray);
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: var(--primary-blue);
            font-size: 2.2rem;
            margin-bottom: 30px;
        }

        form {
            background: var(--white);
            padding: 25px 30px;
            border-radius: 14px;
            max-width: 960px;
            margin: 0 auto 40px auto;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }

        form label {
            font-weight: bold;
            color: var(--dark-gray);
            margin-bottom: 6px;
            display: block;
        }

        form input,
        form select {
            padding: 10px 12px;
            border: 2px solid #cbd5e1;
            border-radius: 8px;
            width: 100%;
            font-size: 1rem;
            transition: 0.3s ease;
        }

        form input:focus,
        form select:focus {
            border-color: var(--primary-blue);
            outline: none;
            box-shadow: 0 0 6px rgba(37, 99, 235, 0.4);
        }

        form button {
            grid-column: 1 / -1;
            background: var(--yellow);
            color: #1e293b;
            font-size: 1.1rem;
            font-weight: bold;
            padding: 12px 0;
            border: none;
            border-radius: 10px;
            transition: background-color 0.3s ease;
        }

        form button:hover {
            background: #eab308;
        }

        .table-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            background: var(--white);
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        thead {
            background-color: var(--primary-blue);
            color: white;
        }

        thead th {
            padding: 14px 16px;
            font-weight: 600;
            text-align: center;
        }

        tbody td {
            padding: 14px 16px;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
        }

        tbody td:first-child {
            font-weight: bold;
        }

        tbody td:nth-child(2) {
            text-align: left;
        }

        tbody tr:hover {
            background: #eff6ff;
        }

        .btn {
            padding: 7px 14px;
            font-size: 0.9rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            color: #fff;
            transition: 0.3s ease;
            margin: 2px;
        }

        .btn-edit {
            background-color: #fbbf24;
        }

        .btn-edit:hover {
            background-color: #f59e0b;
        }

        .btn-delete {
            background-color: #ef4444;
        }

        .btn-delete:hover {
            background-color: #dc2626;
        }

        .error {
            max-width: 960px;
            margin: 0 auto 15px auto;
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px;
            text-align: center;
            border-radius: 8px;
            font-weight: bold;
        }

        @media (max-width: 640px) {
            form {
                grid-template-columns: 1fr;
                padding: 20px;
            }

            thead th, tbody td {
                font-size: 0.9rem;
                padding: 10px;
            }

            .btn {
                padding: 6px 10px;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <h2>📚 Manajemen Data Buku</h2>

    <!-- Form Tambah Buku -->
    <form method="POST">
        <div>
            <label for="title">Judul Buku</label>
            <input type="text" id="title" name="title" placeholder="Contoh: Atomic Habits" required>
        </div>
        <div>
            <label for="author_id">Penulis</label>
            <select id="author_id" name="author_id" required>
                <option value="" disabled selected>-- Pilih Penulis --</option>
                <?php while ($a = $authors->fetch_assoc()): ?>
                    <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div>
            <label for="publisher_id">Penerbit</label>
            <select id="publisher_id" name="publisher_id" required>
                <option value="" disabled selected>-- Pilih Penerbit --</option>
                <?php while ($p = $publishers->fetch_assoc()): ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div>
            <label for="category">Kategori</label>
            <select id="category" name="category" required>
                <option value="" disabled selected>-- Pilih Kategori --</option>
                <option value="Fiksi">Fiksi</option>
                <option value="Non-Fiksi">Non-Fiksi</option>
                <option value="Sains">Sains</option>
                <option value="Sejarah">Sejarah</option>
                <option value="Teknologi">Teknologi</option>
            </select>
        </div>
        <div>
            <label for="year">Tahun Terbit</label>
            <input type="number" id="year" name="year" min="1000" max="<?= date('Y') ?>" placeholder="Contoh: 2023" required>
        </div>
        <button type="submit" name="submit">➕ Tambah Buku</button>
    </form>

    <!-- Tabel Buku -->
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Kategori</th>
                    <th>Tahun</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td style="text-align:left;"><?= htmlspecialchars($row['title']) ?></td>
                        <td><?= htmlspecialchars($row['author_name']) ?></td>
                        <td><?= htmlspecialchars($row['publisher_name']) ?></td>
                        <td><?= htmlspecialchars($row['category']) ?></td>
                        <td><?= htmlspecialchars($row['year']) ?></td>
                        <td>
                            <a href="editbookss.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                            <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus buku ini?')" class="btn btn-delete">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($result->num_rows === 0): ?>
                    <tr><td colspan="7" style="font-style: italic; color: #555;">Belum ada data buku.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
