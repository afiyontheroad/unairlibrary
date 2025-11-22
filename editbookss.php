<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: bookss.php");
    exit();
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM books WHERE id=$id");
if ($result->num_rows === 0) {
    echo "Data tidak ditemukan!";
    exit();
}
$book = $result->fetch_assoc();

if (isset($_POST['submit'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $author_id = intval($_POST['author_id']);
    $publisher_id = intval($_POST['publisher_id']);
    $year = $conn->real_escape_string($_POST['year']);
    $category = $conn->real_escape_string($_POST['category']);

    $sql = "UPDATE books SET 
                title='$title',
                author_id=$author_id,
                publisher_id=$publisher_id,
                year='$year',
                category=" . ($category ? "'$category'" : "NULL") . "
            WHERE id=$id";

    if ($conn->query($sql)) {
        header("Location: bookss.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}

$authors = $conn->query("SELECT * FROM authors");
$publishers = $conn->query("SELECT * FROM publisher");
$enum_categories = ['Fiksi', 'Non-Fiksi', 'Sains', 'Sejarah', 'Teknologi'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Book</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom right, #e3f2fd, #fffde7);
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
        }

        .container-box {
            max-width: 750px;
            margin: auto;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            padding: 40px;
        }

        h2 {
            text-align: center;
            color: #0d47a1;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
        }

        td {
            padding: 10px 0;
            vertical-align: top;
        }

        td:first-child {
            width: 30%;
            font-weight: bold;
            color: #333;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 2px solid #bbdefb;
            transition: 0.3s;
        }

        input:focus,
        select:focus {
            border-color: #fdd835;
            outline: none;
            box-shadow: 0 0 5px rgba(253, 216, 53, 0.5);
        }

        .form-buttons {
            text-align: center;
            margin-top: 30px;
        }

        .btn-primary {
            background-color: #1976d2;
            border: none;
            padding: 10px 30px;
            font-weight: bold;
        }

        .btn-primary:hover {
            background-color: #0d47a1;
        }

        .btn-warning {
            background-color: #fdd835;
            border: none;
            color: black;
            font-weight: bold;
            padding: 10px 30px;
            margin-right: 10px;
        }

        .btn-warning:hover {
            background-color: #fbc02d;
        }

        @media (max-width: 576px) {
            td {
                display: block;
                width: 100%;
            }

            td:first-child {
                margin-bottom: 5px;
            }

            .form-buttons {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container-box">
        <h2>Edit Book</h2>
        <form method="POST">
            <table>
                <tr>
                    <td>Title</td>
                    <td><input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required></td>
                </tr>
                <tr>
                    <td>Author</td>
                    <td>
                        <select name="author_id" required>
                            <option value="">-- Pilih Author --</option>
                            <?php while ($a = $authors->fetch_assoc()): ?>
                                <option value="<?= $a['id'] ?>" <?= $a['id'] == $book['author_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($a['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Publisher</td>
                    <td>
                        <select name="publisher_id" required>
                            <option value="">-- Pilih Publisher --</option>
                            <?php while ($p = $publishers->fetch_assoc()): ?>
                                <option value="<?= $p['id'] ?>" <?= $p['id'] == $book['publisher_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($p['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Category</td>
                    <td>
                        <select name="category">
                            <option value="">-- Pilih Category --</option>
                            <?php foreach ($enum_categories as $cat): ?>
                                <option value="<?= $cat ?>" <?= $book['category'] === $cat ? 'selected' : '' ?>>
                                    <?= $cat ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Year</td>
                    <td><input type="number" name="year" value="<?= htmlspecialchars($book['year']) ?>" required></td>
                </tr>
            </table>

            <div class="form-buttons">
                <a href="bookss.php" class="btn btn-warning">← Kembali</a>
                <button type="submit" name="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</body>
</html>
