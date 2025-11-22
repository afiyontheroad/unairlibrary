<?php
include 'koneksi.php';
$id = intval($_GET['id']);

// Proses update data
if (isset($_POST['update'])) {
    $student_id = intval($_POST['student_id']);
    $book_id = intval($_POST['book_id']);
    $loan_date = $_POST['loan_date'];
    $return_date = $_POST['return_date'];
    $conn->query("UPDATE loans SET student_id=$student_id, book_id=$book_id, loan_date='$loan_date', return_date='$return_date' WHERE id=$id");
    header("Location: booking.php");
    exit();
}

// Ambil data loan
$data = $conn->query("SELECT * FROM loans WHERE id=$id")->fetch_assoc();

// Ambil data students dan books untuk dropdown
$students = $conn->query("SELECT id, name FROM students");
$books = $conn->query("SELECT id, title FROM books");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Edit Loan</title>
<style>
    /* Reset */
    * {
        box-sizing: border-box;
    }
    body {
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #eef6fc;
        display: flex;
        justify-content: center;
        padding: 20px;
        min-height: 100vh;
        align-items: flex-start;
        color: #333;
    }
    .container {
        background: #fff;
        padding: 30px 40px;
        border-radius: 12px;
        max-width: 480px;
        width: 100%;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    h2 {
        color: #0d6efd;
        margin-bottom: 24px;
        text-align: center;
        font-weight: 700;
    }
    form > div {
        margin-bottom: 18px;
    }
    label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        color: #1a1a1a;
    }
    select, input[type="date"] {
        width: 100%;
        padding: 10px 14px;
        border-radius: 8px;
        border: 1.8px solid #ccc;
        font-size: 16px;
        transition: border-color 0.3s ease;
    }
    select:focus, input[type="date"]:focus {
        border-color: #0d6efd;
        outline: none;
        box-shadow: 0 0 8px rgba(13, 110, 253, 0.3);
    }
    .btn {
        cursor: pointer;
        padding: 12px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 16px;
        border: none;
        display: inline-block;
        min-width: 120px;
        text-align: center;
        text-decoration: none;
        user-select: none;
        transition: background-color 0.3s ease;
    }
    .btn-primary {
        background-color: #0d6efd;
        color: #fff;
        margin-right: 10px;
    }
    .btn-primary:hover {
        background-color: #084298;
    }
    .btn-secondary {
        background-color: #6c757d;
        color: #fff;
    }
    .btn-secondary:hover {
        background-color: #565e64;
    }
    /* Responsive */
    @media (max-width: 520px) {
        body {
            padding: 15px;
            align-items: stretch;
        }
        .container {
            padding: 25px 20px;
            max-width: 100%;
        }
        .btn {
            min-width: 100%;
            margin-bottom: 10px;
        }
        .btn-primary {
            margin-right: 0;
        }
    }
</style>
</head>
<body>
    <div class="container">
        <h2>Edit Loan</h2>
        <form method="POST">
            <div>
                <label for="student_id">Student</label>
                <select id="student_id" name="student_id" required>
                    <?php
                    $students->data_seek(0);
                    while ($s = $students->fetch_assoc()):
                        $selected = $s['id'] == $data['student_id'] ? 'selected' : '';
                    ?>
                    <option value="<?= $s['id'] ?>" <?= $selected ?>><?= htmlspecialchars($s['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div>
                <label for="book_id">Book</label>
                <select id="book_id" name="book_id" required>
                    <?php
                    $books->data_seek(0);
                    while ($b = $books->fetch_assoc()):
                        $selected = $b['id'] == $data['book_id'] ? 'selected' : '';
                    ?>
                    <option value="<?= $b['id'] ?>" <?= $selected ?>><?= htmlspecialchars($b['title']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div>
                <label for="loan_date">Loan Date</label>
                <input type="date" id="loan_date" name="loan_date" value="<?= $data['loan_date'] ?>" required>
            </div>
            <div>
                <label for="return_date">Return Date</label>
                <input type="date" id="return_date" name="return_date" value="<?= $data['return_date'] ?>">
            </div>
            <div style="text-align: center; margin-top: 30px;">
                <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
                <a href="booking.php" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>
