<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: students.php");
    exit();
}

$id = (int)$_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id=$id");
if ($result->num_rows === 0) {
    echo "<script>alert('Data siswa tidak ditemukan'); window.location='students.php';</script>";
    exit();
}

$data = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $class = $_POST['class'];
    $phone = $_POST['phone'];

    $stmt = $conn->prepare("UPDATE students SET name=?, class=?, phone=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $class, $phone, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: students.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Edit Siswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <style>
        body {
            background: linear-gradient(to right, #e0f0ff, #fff9ec);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #0077ff;
            font-size: 2rem;
            margin-bottom: 30px;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        label {
            font-weight: bold;
            margin-bottom: 5px;
        }
        input {
            padding: 10px;
            border-radius: 10px;
            border: 2px solid #ddd;
            width: 100%;
            font-size: 1rem;
        }
        .btn-group {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }
        button, .btn-back {
            padding: 10px 25px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        button[name="update"] {
            background-color: #f9be00;
            color: #333;
        }
        button[name="update"]:hover {
            background-color: #e0a800;
        }
        .btn-back {
            background-color: #0077ff;
            color: white;
            text-decoration: none;
            text-align: center;
        }
        .btn-back:hover {
            background-color: #005fcc;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Data Siswa</h2>
        <form action="" method="post">
            <div>
                <label for="name">Nama</label>
                <input type="text" id="name" name="name" required value="<?= htmlspecialchars($data['name']) ?>" />
            </div>
            <div>
                <label for="class">Kelas</label>
                <input type="text" id="class" name="class" required value="<?= htmlspecialchars($data['class']) ?>" />
            </div>
            <div>
                <label for="phone">Nomor HP</label>
                <input type="text" id="phone" name="phone" required value="<?= htmlspecialchars($data['phone']) ?>" />
            </div>
            <div class="btn-group">
                <button type="submit" name="update">Simpan</button>
                <a href="students.php" class="btn-back">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
