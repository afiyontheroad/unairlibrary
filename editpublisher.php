<?php
include 'koneksi.php';
$id = $_GET['id'];

// Proses update data
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $conn->query("UPDATE publisher SET name='$name', address='$address', contact='$contact' WHERE id=$id");
    header("Location: publisher.php");
    exit();
}

$data = $conn->query("SELECT * FROM publisher WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Edit Publisher</title>
    <style>
        /* Reset */
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #e9f0fb;
            padding: 20px;
            margin: 0;
            color: #222;
            display: flex;
            justify-content: center;
            min-height: 100vh;
            align-items: flex-start;
        }
        .container {
            background: #fff;
            max-width: 480px;
            width: 100%;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
            border-top: 6px solid #0d6efd;
        }
        h2 {
            margin-bottom: 30px;
            color: #0d6efd;
            font-weight: 700;
            text-align: center;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        label {
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
            color: #333;
        }
        input[type="text"],
        textarea {
            padding: 12px 15px;
            font-size: 16px;
            border: 2px solid #c7d1f0;
            border-radius: 8px;
            transition: border-color 0.3s ease;
            width: 100%;
            resize: vertical;
            font-family: inherit;
        }
        input[type="text"]:focus,
        textarea:focus {
            border-color: #0d6efd;
            outline: none;
            background-color: #f0f6ff;
        }
        textarea {
            min-height: 100px;
        }
        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 10px;
        }
        button, a.btn {
            flex: 1;
            padding: 12px 0;
            font-weight: 600;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            user-select: none;
            transition: background-color 0.3s ease;
            border: none;
            color: white;
        }
        button {
            background-color: #0d6efd;
        }
        button:hover {
            background-color: #084298;
        }
        a.btn {
            background-color: #6c757d;
            color: white;
            display: inline-block;
            line-height: 1;
            padding-top: 12px;
            padding-bottom: 12px;
        }
        a.btn:hover {
            background-color: #5a6268;
        }
        @media (max-width: 480px) {
            .container {
                padding: 25px 20px;
            }
            h2 {
                font-size: 24px;
            }
            button, a.btn {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Publisher</h2>
        <form method="POST">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="<?= htmlspecialchars($data['name']) ?>" required>

            <label for="address">Address</label>
            <textarea id="address" name="address" required><?= htmlspecialchars($data['address']) ?></textarea>

            <label for="contact">Contact</label>
            <input id="contact" type="text" name="contact" value="<?= htmlspecialchars($data['contact']) ?>" required>

            <div class="btn-group">
                <button type="submit" name="update">Simpan Perubahan</button>
                <a href="publisher.php" class="btn">Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>
