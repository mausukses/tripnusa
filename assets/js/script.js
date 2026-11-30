function toggleMenu() {
  document.getElementById('navMenu').classList.toggle('show');
}

// Slider
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dots span');
function showSlide(i) {
  slides.forEach(s => s.classList.remove('active'));
  dots.forEach(d => d.classList.remove('active'));
  if (slides[i]) slides[i].classList.add('active');
  if (dots[i]) dots[i].classList.add('active');
  currentSlide = i;
}
function nextSlide() { showSlide((currentSlide + 1) % slides.length); }
if (slides.length) setInterval(nextSlide, 4000);

function reloadSeat() {
  const rute = document.getElementById('rute').value;
  const arm = document.getElementById('armBus').value;
  const tgl = document.getElementById('tgl').value;
  window.location.href = `booking.php?rute=${encodeURIComponent(rute)}&arm=${encodeURIComponent(arm)}&tanggal=${tgl}`;
}
