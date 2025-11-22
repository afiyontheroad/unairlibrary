<?php
include 'koneksi.php';

$message = ''; // Pesan notifikasi

// Hapus data jika ada parameter delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM loans WHERE id=$id");
    header("Location: booking.php");
    exit();
}

// Proses simpan data baru
if (isset($_POST['submit'])) {
    $student_id = intval($_POST['student_id']);
    $book_id = intval($_POST['book_id']);
    $loan_date = $conn->real_escape_string($_POST['loan_date']);
    $return_date = $conn->real_escape_string($_POST['return_date']);

    // Cek apakah kombinasi student_id dan book_id sudah ada
    $check = $conn->query("SELECT * FROM loans WHERE student_id=$student_id AND book_id=$book_id");
    if ($check->num_rows == 0) {
        $conn->query("INSERT INTO loans (student_id, book_id, loan_date, return_date) VALUES ($student_id, $book_id, '$loan_date', '$return_date')");
        $message = '<div class="alert success">✅ Peminjaman berhasil ditambahkan.</div>';
    } else {
        $message = '<div class="alert error">⚠️ Peminjaman ini sudah tercatat. Satu siswa hanya boleh meminjam buku yang sama satu kali.</div>';
    }
}

// Ambil data loans dengan join student dan book
$result = $conn->query("SELECT loans.id, students.name AS student_name, books.title AS book_title, loans.loan_date, loans.return_date FROM loans 
    JOIN students ON loans.student_id = students.id
    JOIN books ON loans.book_id = books.id
    ORDER BY loans.id DESC");

// Ambil data students & books untuk dropdown
$students = $conn->query("SELECT id, name FROM students");
$books = $conn->query("SELECT id, title FROM books");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Data Booking</title>
    <style>
        body {
            background-color: #eef6fc;
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        h2 {
            color: #0d6efd;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 700;
        }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            max-width: 700px;
            margin: 0 auto 40px auto;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            display: grid;
            gap: 15px;
            grid-template-columns: 1fr 1fr;
        }
        form > div {
            display: flex;
            flex-direction: column;
        }
        label {
            font-weight: 600;
            margin-bottom: 6px;
            color: #0d6efd;
        }
        select, input[type="date"] {
            padding: 8px 10px;
            border-radius: 8px;
            border: 1.8px solid #ccc;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        select:focus, input[type="date"]:focus {
            outline: none;
            border-color: #0d6efd;
            box-shadow: 0 0 6px rgba(13, 110, 253, 0.5);
        }
        button {
            grid-column: 1 / -1;
            background-color: #0d6efd;
            border: none;
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
            padding: 12px 0;
            border-radius: 10px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: rgb(17, 51, 85);
        }
        a.btn-back {
            grid-column: 1 / -1;
            display: inline-block;
            background-color:#0d6efd;
            color: white;
            text-align: center;
            padding: 12px 0;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s ease;
            user-select: none;
        }
        a.btn-back:hover {
            background-color:rgb(17, 51, 85);
        }
        table {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-radius: 12px;
            overflow: hidden;
            background: white;
        }
        thead {
            background-color: #0d6efd;
            color: white;
        }
        thead th {
            padding: 12px 15px;
            font-weight: 700;
            text-align: center;
            user-select: none;
        }
        tbody td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        tbody tr:hover {
            background-color: #e3f0ff;
        }
        a.btn {
            padding: 5px 12px;
            border-radius: 7px;
            color: white;
            font-weight: 600;
            text-decoration: none;
            font-size: 0.9rem;
            margin: 0 3px;
            display: inline-block;
            user-select: none;
            transition: background-color 0.3s ease;
        }
        a.btn-warning {
            background-color: #f59e0b;
        }
        a.btn-warning:hover {
            background-color: #b45309;
        }
        a.btn-danger {
            background-color: #ef4444;
        }
        a.btn-danger:hover {
            background-color: #b91c1c;
        }
        .alert {
            max-width: 700px;
            margin: 0 auto 25px auto;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: 600;
            text-align: center;
            user-select: none;
        }
        .alert.success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #10b981;
        }
        .alert.error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #ef4444;
        }
        @media (max-width: 640px) {
            form {
                grid-template-columns: 1fr;
            }
            table {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <h2>Loans</h2>

    <?= $message ?>

    <!-- Form Tambah -->
    <form method="POST">
        <div>
            <label for="student_id">Student</label>
            <select id="student_id" name="student_id" required>
                <option value="" disabled selected>-- Pilih Student --</option>
                <?php
                $students->data_seek(0);
                while ($s = $students->fetch_assoc()):
                ?>
                    <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div>
            <label for="book_id">Book</label>
            <select id="book_id" name="book_id" required>
                <option value="" disabled selected>-- Pilih Book --</option>
                <?php
                $books->data_seek(0);
                while ($b = $books->fetch_assoc()):
                ?>
                    <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['title']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div>
            <label for="loan_date">Loan Date</label>
            <input type="date" id="loan_date" name="loan_date" required>
        </div>
        <div>
            <label for="return_date">Return Date</label>
            <input type="date" id="return_date" name="return_date">
        </div>
        <button type="submit" name="submit">Tambah</button>
        <a href="index.php" class="btn-back">Kembali</a>
    </form>

    <!-- Tabel Data -->
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Student</th>
                <th>Book</th>
                <th>Loan Date</th>
                <th>Return Date</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            if ($result->num_rows > 0):
                while ($row = $result->fetch_assoc()):
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['student_name']) ?></td>
                    <td><?= htmlspecialchars($row['book_title']) ?></td>
                    <td><?= htmlspecialchars($row['loan_date']) ?></td>
                    <td><?= htmlspecialchars($row['return_date']) ?></td>
                    <td>
                        <a href="editbooking.php?id=<?= $row['id'] ?>" class="btn btn-warning">Edit</a>
                        <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-danger">Delete</a>
                    </td>
                </tr>
            <?php
                endwhile;
            else:
            ?>
                <tr>
                    <td colspan="6" style="font-style: italic; color: #555;">Belum ada data peminjaman.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
