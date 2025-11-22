<?php
include 'koneksi.php';
$id = $_GET['id'];

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $bio = $_POST['biography'];
    $conn->query("UPDATE authors SET name='$name', biography='$bio' WHERE id=$id");
    header("Location: authors.php");
}

$data = $conn->query("SELECT * FROM authors WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Author</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #fef7d4, #cbe7ff);
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            max-width: 600px;
            margin: 50px auto;
            border-radius: 1rem;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .card-header {
            background-color: #004aad;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
            text-align: center;
        }

        .btn-warning {
            background-color: #ffc107;
            color: black;
            border: none;
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }

        .btn-secondary {
            background-color: #6c757d;
            border: none;
        }

        .form-control, textarea {
            border-radius: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-header">
            ✏️ Edit Author
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($data['name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Biography</label>
                    <textarea name="biography" class="form-control" rows="4"><?= htmlspecialchars($data['biography']) ?></textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="authors.php" class="btn btn-secondary">← Kembali</a>
                    <button type="submit" name="update" class="btn btn-warning">💾 Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
