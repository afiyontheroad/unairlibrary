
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
