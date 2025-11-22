<?php
include 'koneksi.php';

// Hapus data
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM authors WHERE id=$id");
    header("Location: authors.php");
}

// Simpan data
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $bio = $_POST['biography'];
    $conn->query("INSERT INTO authors (name, biography) VALUES ('$name', '$bio')");
    header("Location: authors.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Authors</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #cbe7ff, #fef7d4);
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 0 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .card-header {
            background-color: #004aad;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .form-control, .form-select, textarea {
            border-radius: 10px;
        }

        .btn-primary {
            background-color: #004aad;
            border: none;
        }

        .btn-primary:hover {
            background-color: #003080;
        }

        .btn-warning {
            background-color: #ffc107;
            border: none;
            color: #000;
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
        }

        .btn-danger:hover {
            background-color: #bb2d3b;
        }

        .table thead {
            background-color: #004aad;
            color: white;
        }

        .table td, .table th {
            vertical-align: middle;
        }

        @media (max-width: 768px) {
            .table thead {
                display: none;
            }

            .table, .table tbody, .table tr, .table td {
                display: block;
                width: 100%;
            }

            .table tr {
                margin-bottom: 1rem;
                border-bottom: 2px solid #ddd;
            }

            .table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }

            .table td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: 45%;
                text-align: left;
                font-weight: bold;
            }
        }
    </style>
</head>
<body>
<div class="container my-5">
    <div class="card">
        <div class="card-header text-center">
            📚 Data Authors
        </div>
        <div class="card-body">
            <!-- Form Tambah -->
            <form method="POST" class="row g-3 mb-4">
                <div class="col-md-4">
                    <input type="text" name="name" class="form-control" placeholder="Author name" required>
                </div>
                <div class="col-md-5">
                    <textarea name="biography" class="form-control" placeholder="Biography" rows="1"></textarea>
                </div>
                <div class="col-md-3 d-grid">
                    <button type="submit" name="submit" class="btn btn-primary">➕ Tambah</button>
                </div>
            </form>

            <!-- Tabel Data -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Biography</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM authors");
                    $no = 1;
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td data-label='No'>{$no}</td>
                            <td data-label='Name'>" . htmlspecialchars($row['name']) . "</td>
                            <td data-label='Biography'>" . htmlspecialchars($row['biography']) . "</td>
                            <td data-label='Action'>
                                <a href='editauthors.php?id={$row['id']}' class='btn btn-sm btn-warning me-1'>✏️ Edit</a>
                                <a href='?delete={$row['id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Yakin hapus?')\">🗑️ Delete</a>
                            </td>
                        </tr>";
                        $no++;
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
