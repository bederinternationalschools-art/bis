// Theme toggle
const themeToggle = document.getElementById('theme-toggle');

if (themeToggle) {
  themeToggle.addEventListener('click', () => {
    document.body.classList.toggle('light-mode');

    // Update button icon
    if (document.body.classList.contains('light-mode')) {
      themeToggle.textContent = '☀️';
    } else {
      themeToggle.textContent = '🌙';
    }
  });
}


// Fullscreen + Zoom buttons
const fsInBtn = document.getElementById('fullscreen-in');
const fsOutBtn = document.getElementById('fullscreen-out');

if (fsInBtn && fsOutBtn) {
  fsInBtn.addEventListener('click', () => {
    // Request fullscreen
    if (!document.fullscreenElement) {
      document.documentElement.requestFullscreen().catch(err => {
        console.error(`Error attempting fullscreen: ${err.message}`);
      });
    }
    // Apply zoom-in
    document.body.classList.add('zoomed-in');
    document.body.classList.remove('zoomed-out');
  });

  fsOutBtn.addEventListener('click', () => {
    // Exit fullscreen
    if (document.fullscreenElement) {
      document.exitFullscreen();
    }
    // Reset zoom
    document.body.classList.remove('zoomed-in');
    document.body.classList.add('zoomed-out');
  });
}





// Mobile navigation
const navToggle = document.querySelector('.nav-toggle');
const nav = document.getElementById('primary-nav');

if (navToggle && nav) {
  navToggle.addEventListener('click', () => {
    const expanded = navToggle.getAttribute('aria-expanded') === 'true';
    navToggle.setAttribute('aria-expanded', String(!expanded));
    nav.classList.toggle('open');
  });
}

// Year in footer
const yearEl = document.getElementById('year');
if (yearEl) {
  yearEl.textContent = new Date().getFullYear();
}

// Admissions form handler (demo only)
const admissionsForm = document.getElementById('admissions-form');
const formStatus = document.getElementById('form-status');

if (admissionsForm) {
  admissionsForm.addEventListener('submit', (e) => {
    e.preventDefault();
    formStatus.textContent = 'Thanks! Our admissions team will contact you shortly.';
    formStatus.style.color = '#10b981';
    admissionsForm.reset();
  });
}

// Newsletter signup (demo only)
const newsletterForm = document.getElementById('newsletter-form');
const newsletterStatus = document.getElementById('newsletter-status');

if (newsletterForm) {
  newsletterForm.addEventListener('submit', (e) => {
    e.preventDefault();
    newsletterStatus.textContent = 'Subscribed. Please check your inbox for a confirmation email.';
    newsletterStatus.style.color = '#10b981';
    newsletterForm.reset();
  });
}
