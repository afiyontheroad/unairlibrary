<?php
include 'koneksi.php';

function resetId($conn) {
    $conn->query("CREATE TEMPORARY TABLE temp_students AS SELECT name, class, phone FROM students ORDER BY id ASC");
    $conn->query("TRUNCATE TABLE students");
    $conn->query("INSERT INTO students (name, class, phone) SELECT name, class, phone FROM temp_students");
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM students WHERE id=$id");
    resetId($conn);
    header("Location: students.php");
    exit();
}

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $class = $_POST['class'];
    $phone = $_POST['phone'];

    $all_ids = [];
    $result_ids = $conn->query("SELECT id FROM students ORDER BY id ASC");
    while ($row = $result_ids->fetch_assoc()) {
        $all_ids[] = $row['id'];
    }

    $newId = 1;
    foreach ($all_ids as $id) {
        if ($newId < $id) break;
        $newId++;
    }

    $stmt = $conn->prepare("INSERT INTO students (id, name, class, phone) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $newId, $name, $class, $phone);
    $stmt->execute();
    $stmt->close();

    header("Location: students.php");
    exit();
}

$result = $conn->query("SELECT * FROM students ORDER BY id ASC");
if (!$result) {
    die("Query Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Students</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <style>
        * { box-sizing: border-box; }

        body {
            background: linear-gradient(135deg, #e0ebff, #fff9e6);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 40px 15px 60px;
            display: flex;
            justify-content: center;
            min-height: 100vh;
        }

        .container {
            background-color: #fff;
            width: 100%;
            max-width: 960px;
            padding: 30px 40px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(13, 110, 253, 0.2);
            border-top: 6px solid #0d6efd;
        }

        h2 {
            color: #0d6efd;
            text-align: center;
            margin-bottom: 40px;
            font-weight: 700;
            letter-spacing: 1.1px;
            font-size: 2.6rem;
            text-shadow: 0 1px 3px rgba(13,110,253,0.3);
        }

        form {
            background: #f9faff;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 6px 14px rgba(13,110,253,0.1);
            margin-bottom: 40px;
            display: grid;
            grid-template-columns: repeat(3, 1fr) auto;
            grid-gap: 20px;
            align-items: end;
        }

        form label {
            grid-column: span 1;
            font-weight: 900;
            color: #084298;
            margin-bottom: 6px;
            display: block;
        }

        form input[type="text"] {
            grid-column: span 1;
            padding: 12px 15px;
            font-size: 1rem;
            border-radius: 10px;
            border: 2px solid #b3c7ff;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            width: 200px;
            font-family: inherit;
        }

        form input[type="text"]:focus {
            border-color: #ffc107;
            outline: none;
            box-shadow: 0 0 8px #ffc107aa;
            background-color: #fffbe6;
        }

        /* Container tombol agar dua tombol berdampingan di kanan */
        .btn-group {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        form button {
            padding: 14px 25px;
            background: #ffc107;
            color: #222;
            font-weight: 700;
            font-size: 1rem;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            box-shadow: 0 5px 12px #d4a506aa;
            transition: background-color 0.3s ease, transform 0.2s ease;
            min-width: 110px;
        }

        form button:hover {
            background-color: #e0a800;
            transform: translateY(-2px);
        }

        .btn-booking {
            background-color: #0d6efd;
            color: white;
            box-shadow: 0 5px 12px rgba(13,110,253,0.6);
        }

        .btn-booking:hover {
            background-color: #084298;
            transform: translateY(-2px);
        }

        .btn-back {
            background-color: #0d6efd;
            color: white;
            box-shadow: 0 5px 12px rgba(13,110,253,0.6);
        }

        .btn-back:hover {
            background-color: #084298;
            transform: translateY(-2px);
        }


        .table-container {
            overflow-x: auto;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
            font-size: 1rem;
            color: #222;
            min-width: 600px;
        }

        thead tr {
            background-color: #0d6efd;
            color: white;
            text-align: center;
            font-weight: 700;
            border-radius: 12px;
            box-shadow: 0 3px 6px rgba(13,110,253,0.4);
        }

        thead th {
            padding: 15px 12px;
            border: none;
        }

        tbody tr {
            background: #fef9e7;
            box-shadow: 0 4px 12px rgba(255,193,7,0.2);
            border-radius: 12px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        tbody tr:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255,193,7,0.4);
            background: #fff3cd;
        }

        tbody tr:nth-child(even) {
            background: #e7f0ff;
            box-shadow: 0 4px 12px rgba(13,110,253,0.15);
        }

        tbody td {
            padding: 15px 12px;
            text-align: center;
            vertical-align: middle;
            border: none;
        }

        .btn-warning, .btn-danger {
            padding: 8px 14px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: background-color 0.3s ease, transform 0.2s ease;
            border: none;
            cursor: pointer;
            color: white;
            box-shadow: 0 3px 6px rgba(0,0,0,0.15);
            user-select: none;
        }

        .btn-warning {
            background-color: #0d6efd;
        }
        .btn-warning:hover {
            background-color: #084298;
            transform: scale(1.05);
        }

        .btn-danger {
            background-color: #ffc107;
            color: #222;
        }
        .btn-danger:hover {
            background-color: #e0a800;
            transform: scale(1.05);
        }

        @media (max-width: 900px) {
            form {
                grid-template-columns: 1fr 1fr;
            }
            form label, form input[type="text"] {
                grid-column: span 2;
            }
            form button, .btn-group {
                grid-column: span 2;
                justify-self: stretch;
                text-align: center;
            }
            .btn-group {
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 25px 10px 40px;
            }
            h2 {
                font-size: 1.8rem;
                margin-bottom: 30px;
            }
            form {
                padding: 20px;
                grid-template-columns: 1fr;
            }
            form label, form input[type="text"], form button, .btn-group {
                grid-column: span 1;
            }
            table {
                font-size: 14px;
                min-width: unset;
            }
            thead {
                display: none;
            }
            tbody tr {
                display: block;
                margin-bottom: 15px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                border-radius: 12px;
                background: #fffbe6;
            }
            tbody tr:nth-child(even) {
                background: #e7f0ff;
            }
            tbody td {
                display: flex;
                justify-content: space-between;
                padding: 10px 15px;
                text-align: left;
                border-bottom: 1px solid #ccc;
                font-weight: 600;
            }
            tbody td:last-child {
                border-bottom: none;
                justify-content: center;
                gap: 10px;
                font-weight: normal;
            }
        }
    </style>
</head>
<body>
    <div class="container" role="main">
        <h2>Data Siswa</h2>

        <form action="" method="post" autocomplete="off" spellcheck="false" novalidate>
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" required placeholder="Masukkan nama lengkap" />

            <label for="class">Kelas</label>
            <input type="text" id="class" name="class" required placeholder="Masukkan kelas (ex: 10A)" />

            <label for="phone">Nomor HP</label>
            <input type="text" id="phone" name="phone" required placeholder="08xxxxxxxxxx" />

            <div class="btn-group">
                <button type="submit" name="submit" aria-label="Tambah Data Siswa">Tambah</button>
                <a href="books.php"><button type="button" class="btn-booking" aria-label="Booking Buku" id="btn-booking">Pinjam Buku</button></a>
                <a href="index.php"><button type="button" class="btn-back" aria-label="back" id="btn-back">Kembali</button></a>
            </div>
        </form>

        <div class="table-container" role="region" aria-live="polite" aria-label="Daftar data siswa">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Nomor HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td data-label="ID"><?= htmlspecialchars($row['id']) ?></td>
                            <td data-label="Nama"><?= htmlspecialchars($row['name']) ?></td>
                            <td data-label="Kelas"><?= htmlspecialchars($row['class']) ?></td>
                            <td data-label="Nomor HP"><?= htmlspecialchars($row['phone']) ?></td>
                            <td data-label="Aksi">
                                <a href="editstudents.php?id=<?= $row['id'] ?>" class="btn-warning" aria-label="Edit data siswa <?= htmlspecialchars($row['name']) ?>">Edit</a>
                                <a href="?delete=<?= $row['id'] ?>" class="btn-danger" onclick="return confirm('Yakin hapus data siswa ini?')" aria-label="Hapus data siswa <?= htmlspecialchars($row['name']) ?>">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center; padding: 20px; font-style: italic; color: #666;">Belum ada data siswa</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // // Contoh aksi tombol Booking Buku
        // document.getElementById('btn-booking').addEventListener('click', function() {
        //     alert('Tombol Booking Buku ditekan!');
        //     // Kamu bisa ganti ini dengan aksi booking yang kamu inginkan
        // });
    </script>
</body>
</html>
