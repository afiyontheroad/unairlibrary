<?php
include 'koneksi.php';

$sql = "SELECT books.id, books.title, books.year, authors.name AS author_name, authors.biography 
        FROM books 
        LEFT JOIN authors ON books.author_id = authors.id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>List Buku</title>
  <link rel="stylesheet" href="style1.css" />
</head>
<body>
<section class="books-section">
  <input type="text" id="book-search" placeholder="Cari judul buku..." />
 <ul class="books">
  <!-- Buku dari database -->
  <?php while ($book = $result->fetch_assoc()): ?>
    <!-- <li class="book-item" id="book-<?= $book['id'] ?>"> -->
      <!-- <a href="booking.php?book_id=<?= $book['id'] ?>">
        <img src="img/<?= strtolower(str_replace(' ', '', $book['title'])) ?>.jpg" 
             alt="<?= htmlspecialchars($book['title']) ?>" 
             width="150"> -->
      </a>
      <div class="book-info">
        <!-- <strong>Penulis:</strong> <?= htmlspecialchars($book['author_name']) ?><br>
        <small><em><?= nl2br(htmlspecialchars($book['biography'])) ?></em></small> -->
      </div>
    </li>
  <?php endwhile; ?>

  <!-- Buku statis -->
  <li><a href="booking.php"><img src="img/arkeologitransportasi.jpeg" alt="arkeologi transportasi"></a></li>
  <li><a href="booking.php"><img src="img/bibliografi beranotasi tokoh-tokoh.jpeg" alt="bibliografi beranotasi buku minangkabau"></a></li>
  <li><a href="booking.php"><img src="img/metodepenelitiansosial.jpg" alt="metode penelitian sosial"></a></li>
  <li><a href="booking.php"><img src="img/kamusbahasainggris.jpg" alt="kamus bahasa inggris"></li></a>
  <li><a href="booking.php"><img src="img/airlanggamelawancovid.jpeg" alt="airlangga melawan covid-19"></li></a>
  <li><a href="booking.php"><img src="img/papyrus.jpg" alt="papyrus"></li></a>
  <li><a href="booking.php"><img src="img/jurnallayananmasyarakat.png" alt="jurnal layanan masyarakat"></li></a>
  <li><a href="booking.php"><img src="img/pengembangankoleksiperpustakaan.jpeg" alt="pengembangan koleksi perpustakaan perguruan tinggi"></a></li>
  <li><a href="booking.php"><img src="img/komputercerdasuntukmahasiswainfor.jpg" alt="komputer cerdas untuk mahasiswa teknik informatika"></a></li>
  <li><a href="booking.php"><img src="img/msoffice.jpg" alt="microsoft/mc office"></a></li>
  <li><a href="booking.php"><img src="img/kamusjepangindo.jpeg" alt="kamus bahasa jepang indonesia"></a></li>
  <li><a href="booking.php"><img src="img/kamusperancisindo.jpeg" alt="kamus bahasa perancis indonesia"></a></li> 
  <li><a href="booking.php"><img src="img/filosofiteras.jpg" alt="filosofi teras"></a></li>
  <li><a href="booking.php"><img src="img/beranitidakdisukai.png" alt="berani tidak disukai"></a></li>
  <li><a href="booking.php"><img src="img/thepowerofhabit.png" alt="the power of habit"></a></li>
  <li><a href="booking.php"><img src="img/thepsychologyofmoney.jpg" alt="the psychology of money"></a></li>
  
  
</ul>


</section>

<script>
  const searchInput = document.getElementById("book-search");
  const bookItems = document.querySelectorAll(".books li");

  searchInput.addEventListener("input", function () {
    const query = this.value.toLowerCase().trim();

    bookItems.forEach((item) => {
      const img = item.querySelector("img");
      const title = img.getAttribute("alt")?.toLowerCase() || "";

      if (title.includes(query)) {
        item.removeAttribute("hidden");
      } else {
        item.setAttribute("hidden", true);
      }
    });
  });
</script>
</body>
</html>
