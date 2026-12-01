const navLinks = document.getElementById('navLinks');

if (navLinks) {
  document.querySelectorAll('.nav-links a').forEach(function (link) {
    link.addEventListener('click', function () {
      navLinks.classList.remove('active');
    });
  });
}

const year = document.getElementById('year');

if (year) {
  year.textContent = dayjs().format('YYYY');
}