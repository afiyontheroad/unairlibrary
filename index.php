<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nafila | Universitas Airlangga</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
 <header>
  <div class="top-navbar">
    <nav class="top-nav">
      <a href="#beranda">Beranda</a>
      <a href="#ranking">Penghargaan</a>
      <a href="#lokasi">Lokasi</a>
      <a href="#lokasi">Kontak Kami</a>
    </nav>
  </div>

  <!-- LOGO DIPINDAH DI SINI -->
  <div class="logo">
    <img src="img/logounair-removebg-preview.png" alt="Logo UNAIR">
  </div>

  <div class="middle-navbar">
    <nav class="middle-nav">
      <a href="authors.php">AUTHORS</a>
      <a href="publisher.php">PUBLISHER</a>
    </nav>
    <nav class="middle-nav">
      <a href="students.php">SISWA</a>
      <a href="bookss.php">BUKU</a>
    </nav>
  </div>
</header>

<!-- carousel -->
 <section id="beranda"></section>
 <main>
  <ul class='slider'>
    <li class='item' style="background-image: url('img/unairdesainawal.png')"></li>
    <li class='item' style="background-image: url('img/desainawal2.png')"></li>
    <li class='item' style="background-image: url('img/desainawal3.png')"></li>
    <li class='item' style="background-image: url('img/desainawal4.png')"></li>
    </li>
  </ul>
  <nav class='nav'>
    <ion-icon class='btn prev' name="arrow-back-outline"></ion-icon>
    <ion-icon class='btn next' name="arrow-forward-outline"></ion-icon>
  </nav>
</main>
</section>

<!-- jumbotron -->
<section id="ranking" class="ranking-section">
  <div class="ranking-item">
    <img src="img/logopiala-removebg-preview (1).png" alt="QS Icon">
    <div>
      <h2>#308</h2>
      <p>QS World University Rankings</p>
    </div>
  </div>
  <div class="ranking-item">
    <img src="img/logopiala-removebg-preview (1).png" alt="QS Icon">
    <div>
      <h2>#4</h2>
      <p>Top Indonesian Universities QS WUR</p>
    </div>
  </div>
  <div class="ranking-item">
    <img src="img/logopiala-removebg-preview (1).png" alt="QS Icon">
    <div>
      <h2>#51–100</h2>
      <p>QS WUR Rankings By Subject</p>
    </div>
  </div>
  <div class="ranking-item">
    <img src="img/logopiala-removebg-preview (1).png" alt="THE Icon">
    <div>
      <h2>#81</h2>
      <p>Impact Rankings 2024</p>
    </div>
  </div>
  <div class="ranking-item">
    <img src="img/logopiala-removebg-preview (1).png" alt="Webometrics Icon">
    <div>
      <h2>#3</h2>
      <p>Webometrics: Indonesia</p>
    </div>
  </div>
  <div class="ranking-item">
    <img src="img/logopiala-removebg-preview (1).png" alt="QS Icon">
    <div>
      <h2>#52</h2>
      <p>Asian University Rankings</p>
    </div>
  </div>
  <div class="ranking-item">
    <img src="img/logopiala-removebg-preview (1).png" alt="THE Icon">
    <div>
      <h2>#501–600</h2>
      <p>Asia University Rankings 2024</p>
    </div>
  </div>
  <div class="ranking-item">
    <img src="img/logobiometrik-removebg-preview.png" alt="UI Green Metric Icon">
    <div>
      <h2>#7</h2>
      <p>UI Green Metric: Indonesia</p>
    </div>
  </div>
</section>

  <!-- books -->
   <section class="books-section">
<div class="cards">

  <input type="radio" id="radio-1" name="radio-card" checked>
  <article class="card" style="--angle:4deg">
    <img class="card-img" src="img/arkeologitransportasi.jpeg">
   <div class="card-data">
      <span class="card-num">1/7</span>
      <h2>Arkeologi Transportasi</h3>
      <p>Sebuah buku yang menjelaskan tentang perspektif perekonomian dan kewilayahan karesidenan di daerah Banyumas di tahun 1830-1940an. Buku yang diterbitkan oleh Universitas Airlangga Press. Buku ini ditulis oleh Purnawan Basundoro.
</p>
      <footer>
        <label for="radio-7" aria-label="Previous">&#10094;</label>
        <label for="radio-2" aria-label="Next">&#10095;</label>
        <a href="students.php" class="read-more">BOOKING SEKARANG</a>
      </footer>
    </div>
  </article>

  <!-- card 2 -->
  <input type="radio" id="radio-2" name="radio-card">
  <article class="card" style="--angle:-8deg">
    <img class="card-img" src="img/metodepenelitiansosial.jpg">
    <div class="card-data">
      <span class="card-num">2/7</span>
      <h2>Metode Penelitian Sosial</h3>
      <p>Buku-buku ini biasanya membahas berbagai aspek metode penelitian sosial, termasuk pendekatan kualitatif, kuantitatif, dan mixed methods, serta langkah-langkah dalam melakukan penelitian. </p>
      <footer>
        <label for="radio-1" aria-label="Previous">&#10094;</label>
        <label for="radio-3" aria-label="Next">&#10095;</label>
        <a href="students.php" class="read-more">BOOKING SEKARANG</a>
      </footer>
    </div>
  </article>

  <!-- card 3 -->
    <input type="radio" id="radio-3" name="radio-card">
  <article class="card" style="--angle:-7deg">
    <img class="card-img" src="img/airlanggamelawancovid.jpeg">
    <div class="card-data">
      <span class="card-num">3/7</span>
      <h2>Airlangga Melawan Covid-19</h3>
      <p>Buku ini dibuat saat penulis sedang berjuang melawan Covid-19. Ini cobaan terbesar dalam
        hidup penulis. Beliau berkeinginan jika sembuh membuat sebuah buku kumpulan edukasi penulis selama pandemi Covid-19.</p>
      <footer>
        <label for="radio-2" aria-label="Previous">&#10094;</label>
        <label for="radio-4" aria-label="Next">&#10095;</label>
        <a href="students.php" class="read-more">BOOKING SEKARANG</a>
      </footer>
    </div>
  </article>

  <!-- card 4 -->
    <input type="radio" id="radio-4" name="radio-card">
  <article class="card" style="--angle:11deg">
    <img class="card-img" src="img/beranitidakdisukai.png">
    <div class="card-data">
      <span class="card-num">4/7</span>
      <h2>Berani Tidak Disukai</h3>
      <p>Buku yang kaya kebijaksanaan ini akan memandu Anda memahami konsep memaafkan diri sendiri, mencintai diri, dan menyingkirkan hal-hal yang tidak penting dari pikiran.</p>
      <footer>
        <label for="radio-3" aria-label="Previous">&#10094;</label>
        <label for="radio-5" aria-label="Next">&#10095;</label>
        <a href="students.php" class="read-more">BOOKING SEKARANG</a>
      </footer>
    </div>
  </article>

  <!-- card 5 -->
    <input type="radio" id="radio-5" name="radio-card" >
  <article class="card" style="--angle:13deg">
    <img class="card-img" src="img/msoffice.jpg">
    <div class="card-data">
      <span class="card-num">5/7</span>
      <h2>Microsoft Office</h3>
      <p>Buku ini biasanya mencakup topik-topik seperti pengenalan aplikasi, cara membuat, mengedit, dan memformat dokumen, pengelolaan data dan tabel, pembuatan presentasi, serta fitur-fitur lanjutan seperti grafik dan diagram. </p>
      <footer>
        <label for="radio-4" aria-label="Previous">&#10094;</label>
        <label for="radio-6" aria-label="Next">&#10095;</label>
        <a href="students.php" class="read-more">BOOKING SEKARANG</a>
      </footer>
    </div>
  </article>

  <!-- card 6 -->
    <input type="radio" id="radio-6" name="radio-card">
  <article class="card" style="--angle:-17deg">
    <img class="card-img" src="img/filosofiteras.jpg" >
    <div class="card-data">
      <span class="card-num">6/7</span>
      <h2>Filosofi Teras</h3>
      <p>Buku ini diawali dengan menceritakan tentang sebuah survei kekhawatiran nasional yang semakin masif sekaligus menyajikan tentang sekilas kehidupan si penulis yang dipenuhi oleh emosi negatif yang berlebihan. </p>
      <footer>
        <label for="radio-5" aria-label="Previous">&#10094;</label>
        <label for="radio-7" aria-label="Next">&#10095;</label>
        <a href="students.php" class="read-more">BOOKING SEKARANG</a>
      </footer>
    </div>
  </article>

  <!-- card 7 -->
  <input type="radio" id="radio-7" name="radio-card" >
  <article class="card" style="--angle:20deg">
    <img class="card-img"src="img/kamusbahasainggris.jpg">
    <div class="card-data">
      <span class="card-num">7/7</span>
      <h2>Kamus Bahasa Inggris</h3>
      <p>Sebuah buku yang mengajarkan bagaimana mempelajari bahasa lain, yaitu bahasa Inggris. Buku ini juga bisa dijadikan sebagai patokan dalam berbahasa Inggris, semua kalangan bisa membaca.</p>
      <footer>
        <label for="radio-6" aria-label="Previous">&#10094;</label>
        <label for="radio-1" aria-label="Next">&#10095;</label>
        <a href="students.php" class="read-more">BOOKING SEKARANG</a>
      </footer>
    </div>
  </article>
  </div>
</section>

<!-- maps -->
 <script src="https://cdn.tailwindcss.com"></script>

<section id="lokasi" class="mb-32">
  <div id="map" class="relative h-[300px] overflow-hidden bg-cover bg-[50%] bg-no-repeat">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1398189.2274764823!2d6.905001296735703!3d46.807490358788534!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x478c64ef6f596d61%3A0x5c56b5110fcb7b15!2sSwitzerland!5e0!3m2!1sen!2sus!4v1748262301389!5m2!1sen!2sus" 
      width="100%" height="480" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
  </div>

  <div class="container px-6 md:px-12">
    <div
      class="block rounded-lg bg-[hsla(0,0%,100%,0.8)] px-6 py-12 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07),0_10px_20px_-2px_rgba(0,0,0,0.04)]  md:py-16 md:px-12 -mt-[100px] backdrop-blur-[30px] border border-gray-300">

      <div class="flex flex-wrap">

        <!-- Form Contact -->
        <div class="mb-12 w-full shrink-0 grow-0 basis-auto md:px-3 lg:mb-0 lg:w-5/12 lg:px-6">
          <form id="contactForm">
            <div class="relative mb-6" data-te-input-wrapper-init>
              <input type="text" id="name" name="name" required
                class="peer block min-h-[auto] w-full rounded border-2 bg-transparent py-[0.32rem] px-3 leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 peer-focus:text-primary motion-reduce:transition-none "
                placeholder=" " />
              <label
                class="pointer-events-none absolute top-0 left-3 mb-0 max-w-[90%] origin-[0_0] truncate pt-[0.37rem] leading-[1.6] text-neutral-500 transition-all duration-200 ease-out peer-focus:-translate-y-[0.9rem] peer-focus:scale-[0.8] peer-focus:text-primary motion-reduce:transition-none "
                for="name">Name
              </label>
            </div>

            <div class="relative mb-6" data-te-input-wrapper-init>
              <input type="email" id="email" name="email" required
                class="peer block min-h-[auto] w-full rounded border-2 bg-transparent py-[0.32rem] px-3 leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 peer-focus:text-primary motion-reduce:transition-none "
                placeholder=" " />
              <label
                class="pointer-events-none absolute top-0 left-3 mb-0 max-w-[90%] origin-[0_0] truncate pt-[0.37rem] leading-[1.6] text-neutral-500 transition-all duration-200 ease-out peer-focus:-translate-y-[0.9rem] peer-focus:scale-[0.8] peer-focus:text-primary motion-reduce:transition-none "
                for="email">Email address
              </label>
            </div>

            <div class="relative mb-6" data-te-input-wrapper-init>
              <textarea id="message" name="message" required rows="3" placeholder=" "
                class="peer block min-h-[auto] w-full rounded border-2 bg-transparent py-[0.32rem] px-3 leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 motion-reduce:transition-none "></textarea>
              <label for="message"
                class="pointer-events-none absolute top-0 left-3 mb-0 max-w-[90%] origin-[0_0] truncate pt-[0.37rem] leading-[1.6] text-neutral-500 transition-all duration-200 ease-out peer-focus:-translate-y-[0.9rem] peer-focus:scale-[0.8] peer-focus:text-primary motion-reduce:transition-none ">Message</label>
            </div>

            <button type="submit"
              class="mb-6 w-full rounded bg-sky-500 text-white px-6 pt-2.5 pb-2 text-xs font-medium uppercase leading-normal lg:mb-0">
              Send
            </button>
          </form>
        </div>

        <!-- Contact Info -->
        <div class="w-full shrink-0 grow-0 basis-auto lg:w-7/12">
          <div class="flex flex-wrap">

            <div class="mb-12 w-full shrink-0 grow-0 basis-auto md:w-6/12 md:px-3 lg:w-full lg:px-6 xl:w-6/12">
              <div class="flex items-start">
                <div class="shrink-0">
                  <div class="inline-block rounded-md bg-sky-200 p-4 text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                      stroke="currentColor" class="h-6 w-6">
                      <path stroke-linecap="round" stroke-linejoin="round"
                        d="M14.25 9.75v-4.5m0 4.5h4.5m-4.5 0l6-6m-3 18c-8.284 0-15-6.716-15-15V4.5A2.25 2.25 0 014.5 2.25h1.372c.516 0 .966.351 1.091.852l1.106 4.423c.11.44-.054.902-.417 1.173l-1.293.97a1.062 1.062 0 00-.38 1.21 12.035 12.035 0 007.143 7.143c.441.162.928-.004 1.21-.38l.97-1.293a1.125 1.125 0 011.173-.417l4.423 1.106c.5.125.852.575.852 1.091V19.5a2.25 2.25 0 01-2.25 2.25h-2.25z" />
                    </svg>
                  </div>
                </div>
                <div class="ml-6 grow">
                  <p class="mb-2 font-bold ">
                    Support
                  </p>
                  <p class="text-sm text-neutral-500">
                    leejeno@gmail.com
                  </p>
                  <p class="text-sm text-neutral-500">
                    0857-8268-8916
                  </p>
                </div>
              </div>
            </div>

            <div class="mb-12 w-full shrink-0 grow-0 basis-auto md:w-6/12 md:px-3 lg:w-full lg:px-6 xl:w-6/12">
              <div class="flex items-start">
                <div class="shrink-0">
                  <div class="inline-block rounded-md bg-sky-200 p-4 text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                      stroke="currentColor" class="w-7 h-7">
                      <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                    </svg>
                  </div>
                </div>
                <div class="ml-6 grow">
                  <p class="mb-2 font-bold ">
                   Pertanyaan
                  </p>
                  <p class="text-sm text-neutral-500">
                    universitasairlangga@gmail.com
                  </p>
                  <p class="text-sm text-neutral-500">
                   0857-8268-8916
                  </p>
                </div>
              </div>
            </div>

            <div class="mb-12 w-full shrink-0 grow-0 basis-auto md:w-6/12 md:px-3 lg:w-full lg:px-6 xl:w-6/12">
              <div class="flex items-start">
                <div class="shrink-0">
                  <div class="inline-block rounded-md bg-sky-200 p-4 text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                      stroke="currentColor" class="w-7 h-7">
                      <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6v6l4 2" />
                    </svg>
                  </div>
                </div>
                <div class="ml-6 grow">
                  <p class="mb-2 font-bold ">
                    Office hours
                  </p>
                  <p class="text-sm text-neutral-500">
                    Sen - Jum, 8:00-22:00
                  </p>
                  <p class="text-sm text-neutral-500">
                    Sab - Min, 10:00-20:00
                  </p>
                </div>
              </div>
            </div>

            <div class="mb-12 w-full shrink-0 grow-0 basis-auto md:w-6/12 md:px-3 lg:w-full lg:px-6 xl:w-6/12">
              <div class="flex items-start">
                <div class="shrink-0">
                  <div class="inline-block rounded-md bg-sky-200 p-4 text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                      stroke="currentColor" class="w-7 h-7">
                      <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                  </div>
                </div>
                <div class="ml-6 grow">
                  <p class="mb-2 font-bold ">
                    Lokasi
                  </p>
                  <p class="text-sm text-neutral-500">
                   Switzerland, Schweiz
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- footer -->
<div class="footer-section">
  <ul class="footer-ul">
    <li><a href="https://www.instagram.com/univ_airlangga/">Instagram</a></li>
    <li><a href="https://x.com/Unair_Official">Twitter</a></li>
    <li><a href="universitasairlangga@gmail.com">Email</a></li>
    <li><a href="https://www.youtube.com/channel/UCUYwloXmWyNZplsqg4MVERw">Youtube</a></li>
    <li>
      <p>👋</p>
    </li>
  </ul>
</div>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
<script>
  
const slider = document.querySelector('.slider');

function activate(e) {
  const items = document.querySelectorAll('.item');
  e.target.matches('.next') && slider.append(items[0])
  e.target.matches('.prev') && slider.prepend(items[items.length-1]);
}

document.addEventListener('click',activate,false);

document.getElementById('contactForm').addEventListener('submit', function (e) {
  e.preventDefault(); // supaya gak reload page

  const name = document.getElementById('name').value.trim();
  const email = document.getElementById('email').value.trim();
  const message = document.getElementById('message').value.trim();

  // buat teks pesan biasa dulu
  const text = `Hello,

My name is *${name}*.
Email: ${email}
Message:
${message}

Thank you!`;

  // encode seluruh pesan sekaligus
  const encodedText = encodeURIComponent(text);

  const phoneNumber = '6285885393416'; // ganti dengan nomor WhatsApp kamu

  const whatsappURL = `https://wa.me/${phoneNumber}?text=${encodedText}`;

  window.open(whatsappURL, '_blank');
});

</script>
</body>
</html>
