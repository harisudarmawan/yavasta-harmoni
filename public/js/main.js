/**
 * PT Yavasta Tiga Harmoni — Main JavaScript
 * Native JS, no dependencies required
 * Covers: Navbar, Mobile Menu, Dropdown, Scroll Effects, Animations, Ripple
 */

'use strict';

// ============================================================
// UTILITY FUNCTIONS
// ============================================================

const $ = (selector) => document.querySelector(selector);
const $$ = (selector) => document.querySelectorAll(selector);

/**
 * Add ripple effect to any element with class 'btn-gold' or 'btn-gold-outline'
 */
function createRipple(event) {
  const button = event.currentTarget;
  const existingRipple = button.querySelector('.ripple');
  if (existingRipple) existingRipple.remove();

  const circle = document.createElement('span');
  const diameter = Math.max(button.clientWidth, button.clientHeight);
  const radius = diameter / 2;

  const rect = button.getBoundingClientRect();
  circle.style.width = circle.style.height = `${diameter}px`;
  circle.style.left = `${event.clientX - rect.left - radius}px`;
  circle.style.top  = `${event.clientY - rect.top - radius}px`;
  circle.classList.add('ripple');

  button.appendChild(circle);
  setTimeout(() => circle.remove(), 700);
}

// ============================================================
// 1. NAVBAR SCROLL EFFECT
// ============================================================

function initNavbarScroll() {
  const header = $('#main-header');
  if (!header) return;

  let lastScrollY = window.scrollY;

  function onScroll() {
    const currentScrollY = window.scrollY;
    const navInner = $('#navbar-inner');

    if (currentScrollY > 80) {
      // Scrolled down — darken navbar
      if (navInner) {
        navInner.style.background = 'rgba(26,26,26,0.98)';
        navInner.style.boxShadow = '0 4px 24px rgba(0,0,0,0.6)';
      }
    } else {
      // At top — translucent
      if (navInner) {
        navInner.style.background = 'rgba(26,26,26,0.85)';
        navInner.style.boxShadow = 'none';
      }
    }

    // Auto-hide on scroll down, show on scroll up
    if (currentScrollY > lastScrollY && currentScrollY > 200) {
      header.style.transform = 'translateY(-100%)';
    } else {
      header.style.transform = 'translateY(0)';
    }

    lastScrollY = currentScrollY;
  }

  header.style.transition = 'transform 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
  window.addEventListener('scroll', onScroll, { passive: true });
}

// ============================================================
// 2. DESKTOP DROPDOWN — Executive Services
// ============================================================

function initDesktopDropdown() {
  const dropdownBtn    = $('#dropdown-btn');
  const dropdownMenu   = $('#dropdown-executive');
  const dropdownArrow  = $('#dropdown-arrow');
  const dropdownParent = $('#dropdown-parent');

  if (!dropdownBtn || !dropdownMenu) return;

  let isOpen = false;

  function openDropdown() {
    isOpen = true;
    dropdownMenu.classList.add('active');
    dropdownArrow.style.transform = 'rotate(180deg)';
    dropdownBtn.setAttribute('aria-expanded', 'true');
  }

  function closeDropdown() {
    isOpen = false;
    dropdownMenu.classList.remove('active');
    dropdownArrow.style.transform = 'rotate(0deg)';
    dropdownBtn.setAttribute('aria-expanded', 'false');
  }

  // Toggle on button click
  dropdownBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    isOpen ? closeDropdown() : openDropdown();
  });

  // Also open on hover (desk UX)
  dropdownParent.addEventListener('mouseenter', openDropdown);
  dropdownParent.addEventListener('mouseleave', closeDropdown);

  // Close on outside click
  document.addEventListener('click', (e) => {
    if (!dropdownParent.contains(e.target)) closeDropdown();
  });

  // Keyboard navigation
  dropdownBtn.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      isOpen ? closeDropdown() : openDropdown();
    }
    if (e.key === 'Escape') closeDropdown();
  });
}

// ============================================================
// 3. MOBILE MENU
// ============================================================

function initMobileMenu() {
  const hamburgerBtn = $('#hamburger-btn');
  const mobileMenu   = $('#mobile-menu');
  const closeBtn     = $('#mobile-close-btn');
  const ham1 = $('#ham-1');
  const ham2 = $('#ham-2');
  const ham3 = $('#ham-3');

  if (!hamburgerBtn || !mobileMenu) return;

  function openMenu() {
    mobileMenu.classList.remove('opacity-0', 'invisible');
    mobileMenu.classList.add('opacity-100', 'visible');
    mobileMenu.setAttribute('aria-hidden', 'false');
    hamburgerBtn.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';

    // Animate hamburger to X
    if (ham1) ham1.style.transform = 'rotate(45deg) translateY(6px)';
    if (ham2) ham2.style.opacity   = '0';
    if (ham3) ham3.style.transform = 'rotate(-45deg) translateY(-6px)';
    if (ham1) ham1.style.transition = 'transform 0.3s ease';
    if (ham3) ham3.style.transition = 'transform 0.3s ease';
  }

  function closeMenu() {
    mobileMenu.classList.add('opacity-0', 'invisible');
    mobileMenu.classList.remove('opacity-100', 'visible');
    mobileMenu.setAttribute('aria-hidden', 'true');
    hamburgerBtn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';

    // Restore hamburger
    if (ham1) ham1.style.transform = '';
    if (ham2) ham2.style.opacity   = '1';
    if (ham3) ham3.style.transform = '';
  }

  hamburgerBtn.addEventListener('click', openMenu);
  if (closeBtn) closeBtn.addEventListener('click', closeMenu);

  // Close on backdrop click
  const backdrop = $('#mobile-backdrop');
  if (backdrop) backdrop.addEventListener('click', closeMenu);

  // Close on Escape
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeMenu();
  });

  // Close when any nav link is clicked
  $$('.mobile-nav-link').forEach(link => {
    link.addEventListener('click', closeMenu);
  });

  // Mobile sub-dropdown
  const mobileDropBtn   = $('#mobile-dd-btn');
  const mobileDdMenu    = $('#mobile-dd-menu');
  const mobileDdArrow   = $('#mobile-dd-arrow');

  if (mobileDropBtn && mobileDdMenu) {
    mobileDropBtn.addEventListener('click', () => {
      const isExpanded = mobileDropBtn.getAttribute('aria-expanded') === 'true';
      if (isExpanded) {
        mobileDdMenu.classList.add('hidden');
        mobileDdArrow.style.transform = '';
        mobileDropBtn.setAttribute('aria-expanded', 'false');
      } else {
        mobileDdMenu.classList.remove('hidden');
        mobileDdMenu.classList.add('flex', 'flex-col');
        mobileDdArrow.style.transform = 'rotate(180deg)';
        mobileDropBtn.setAttribute('aria-expanded', 'true');
      }
    });
  }
}

// ============================================================
// 4. SCROLL-TRIGGERED ANIMATIONS (Intersection Observer)
// ============================================================

function initScrollAnimations() {
  const animatables = $$('[data-animate], .service-card, .section-title, .section-subtitle');

  if (!('IntersectionObserver' in window) || animatables.length === 0) return;

  // Initial state
  animatables.forEach(el => {
    if (!el.style.opacity) {
      el.style.opacity   = '0';
      el.style.transform = 'translateY(28px)';
      el.style.transition = 'opacity 0.7s cubic-bezier(0.4,0,0.2,1), transform 0.7s cubic-bezier(0.4,0,0.2,1)';
    }
  });

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry, index) => {
      if (entry.isIntersecting) {
        // Stagger cards in a grid
        const delay = entry.target.closest('#service-grid, .grid')
          ? (Array.from(entry.target.parentElement?.children || []).indexOf(entry.target) * 100) + 'ms'
          : '0ms';

        entry.target.style.transitionDelay = delay;
        entry.target.style.opacity   = '1';
        entry.target.style.transform = 'translateY(0)';
        observer.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.12,
    rootMargin: '0px 0px -50px 0px',
  });

  animatables.forEach(el => observer.observe(el));
}

// ============================================================
// 5. SERVICE CARD HOVER — Gold Glow Effect
// ============================================================

function initCardEffects() {
  const cards = $$('.service-card');

  cards.forEach(card => {
    card.addEventListener('mouseenter', () => {
      card.style.boxShadow = '0 8px 40px rgba(197,160,89,0.2), 0 2px 8px rgba(0,0,0,0.4)';
    });
    card.addEventListener('mouseleave', () => {
      card.style.boxShadow = '';
    });
  });
}

// ============================================================
// 6. RIPPLE BUTTON EFFECTS
// ============================================================

function initRippleEffects() {
  $$('.btn-gold, .btn-gold-outline').forEach(btn => {
    btn.style.position   = 'relative';
    btn.style.overflow   = 'hidden';
    btn.addEventListener('click', createRipple);
  });
}

// ============================================================
// 7. ACTIVE NAV LINK HIGHLIGHT
// ============================================================

function initActiveNavLink() {
  const currentPath = window.location.pathname;
  const navLinks = $$('.nav-link');

  navLinks.forEach(link => {
    const href = link.getAttribute('href') || '';
    if (href === currentPath || (currentPath !== '/' && href.startsWith(currentPath) && href !== '/')) {
      link.classList.add('text-gold');
    }
  });
}

// ============================================================
// 8. SMOOTH SCROLL FOR ANCHOR LINKS
// ============================================================

function initSmoothScroll() {
  $$('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', (e) => {
      const target = $(anchor.getAttribute('href'));
      if (target) {
        e.preventDefault();
        const offset = 80; // header height
        const top = target.getBoundingClientRect().top + window.scrollY - offset;
        window.scrollTo({ top, behavior: 'smooth' });
      }
    });
  });
}

// ============================================================
// 9. FORM VALIDATION FEEDBACK
// ============================================================

function initFormFeedback() {
  const forms = $$('form[id]');

  forms.forEach(form => {
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');

    inputs.forEach(input => {
      input.addEventListener('blur', () => {
        if (!input.value.trim()) {
          input.style.borderBottomColor = 'rgba(239,68,68,0.6)';
        } else {
          input.style.borderBottomColor = '#C5A059';
          setTimeout(() => { input.style.borderBottomColor = ''; }, 1500);
        }
      });

      input.addEventListener('focus', () => {
        input.style.borderBottomColor = '#C5A059';
      });
    });

    // Submit loading state
    const submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) {
      form.addEventListener('submit', (e) => {
        if (form.checkValidity()) {
          const originalText = submitBtn.innerHTML;
          submitBtn.innerHTML = `
            <svg class="w-5 h-5 mr-2 animate-spin" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
            Memproses...
          `;
          submitBtn.disabled = true;

          // Re-enable after 10s as fallback
          setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
          }, 10000);
        }
      });
    }
  });
}

// ============================================================
// 10. HERO PARALLAX (subtle)
// ============================================================

function initHeroParallax() {
  const heroBg = $('#hero');
  if (!heroBg) return;

  const heroImg = heroBg.querySelector('img');
  if (!heroImg) return;

  window.addEventListener('scroll', () => {
    const scrolled = window.scrollY;
    if (scrolled < window.innerHeight) {
      heroImg.style.transform = `translateY(${scrolled * 0.3}px)`;
    }
  }, { passive: true });
}

// ============================================================
// 11. AUTO-DISMISS SUCCESS MESSAGES
// ============================================================

function initAlerts() {
  const alerts = $$('[role="alert"]');
  alerts.forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.5s ease';
      alert.style.opacity    = '0';
      setTimeout(() => alert.remove(), 600);
    }, 5000);
  });
}

// ============================================================
// 12. COUNTER ANIMATION (Stats in Hero)
// ============================================================

function initCounters() {
  const counters = $$('.font-cormorant.text-gold');

  counters.forEach(counter => {
    const text = counter.textContent.trim();
    if (!/^\d/.test(text)) return; // Only numbers

    const num = parseInt(text.replace(/\D/g, ''));
    if (!num) return;

    const suffix = text.replace(/[\d]/g, '');
    let start = 0;
    const duration = 1500;
    const step = (timestamp) => {
      if (!start) start = timestamp;
      const progress = Math.min((timestamp - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3); // ease-out-cubic
      counter.textContent = Math.floor(eased * num) + suffix;
      if (progress < 1) requestAnimationFrame(step);
    };

    const observer = new IntersectionObserver((entries) => {
      if (entries[0].isIntersecting) {
        requestAnimationFrame(step);
        observer.unobserve(counter);
      }
    }, { threshold: 0.5 });

    observer.observe(counter);
  });
}

// ============================================================
// 13. THEME TOGGLE — Dark / Light / System (cycling)
// ============================================================

function initThemeToggle() {
  const btn       = $('#theme-toggle-btn');
  const label     = $('#theme-label-text');
  const html      = document.documentElement;
  const navInner  = $('#navbar-inner');

  if (!btn) return;

  // Cycle order: dark → light → system → dark
  const MODES = ['dark', 'light', 'system'];
  const LABELS = { dark: 'Dark', light: 'Light', system: 'System' };

  // Read current theme from html attribute (already set by inline script)
  let currentStorage = localStorage.getItem('yavasta-theme') || 'dark';
  let current = currentStorage; // 'dark' | 'light' | 'system'

  /** Resolve 'system' to the actual applied theme */
  function resolveTheme(mode) {
    if (mode === 'system') {
      return window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
    }
    return mode;
  }

  /** Update <html> data-theme and navbar inline style */
  function applyTheme(mode) {
    const resolved = resolveTheme(mode);
    html.setAttribute('data-theme', resolved);

    // Update navbar bg inline style to match theme
    if (navInner) {
      if (resolved === 'light') {
        const scrolled = window.scrollY > 80;
        navInner.style.background = scrolled
          ? 'rgba(240,235,224,0.99)'
          : 'rgba(240,235,224,0.92)';
        navInner.style.boxShadow = '0 2px 20px rgba(0,0,0,0.08)';
      } else {
        const scrolled = window.scrollY > 80;
        navInner.style.background = scrolled
          ? 'rgba(26,26,26,0.98)'
          : 'rgba(26,26,26,0.85)';
        navInner.style.boxShadow = scrolled
          ? '0 4px 24px rgba(0,0,0,0.6)'
          : 'none';
      }
    }
  }

  /** Switch which icon is visible with spin animation */
  function switchIcon(toMode) {
    const allIcons = btn.querySelectorAll('.theme-icon');
    const nextIcon = btn.querySelector(`.theme-icon[data-icon="${toMode === 'system' ? 'system' : toMode}"]`);

    // Spin out all active icons
    allIcons.forEach(ic => {
      if (ic.classList.contains('active')) {
        ic.classList.remove('active');
        ic.classList.add('spinning-out');
        setTimeout(() => ic.classList.remove('spinning-out'), 380);
      }
    });

    // Spin in the new icon after a brief delay
    setTimeout(() => {
      if (nextIcon) nextIcon.classList.add('active');
    }, 80);

    // Update label
    if (label) {
      label.style.opacity = '0';
      setTimeout(() => {
        label.textContent = LABELS[toMode];
        label.style.opacity = '1';
      }, 180);
    }

    // Update aria title
    const nextIdx = (MODES.indexOf(toMode) + 1) % MODES.length;
    btn.setAttribute('title', LABELS[MODES[nextIdx]] + ' Mode');
    btn.setAttribute('aria-label', 'Ganti ke mode ' + LABELS[MODES[nextIdx]]);
  }

  /** Initial icon setup (no animation) */
  function setInitialIcon(mode) {
    const iconKey = mode; // 'dark' | 'light' | 'system'
    const icon = btn.querySelector(`.theme-icon[data-icon="${iconKey}"]`);
    if (icon) {
      icon.classList.add('active');
      icon.style.transition = 'none';
      // Re-enable transitions after paint
      requestAnimationFrame(() => {
        requestAnimationFrame(() => { icon.style.transition = ''; });
      });
    }
    if (label) label.textContent = LABELS[mode];
    const nextIdx = (MODES.indexOf(mode) + 1) % MODES.length;
    btn.setAttribute('title', LABELS[MODES[nextIdx]] + ' Mode');
  }

  // Apply initial state
  setInitialIcon(current);
  applyTheme(current);

  // Click handler — cycle to next mode
  btn.addEventListener('click', () => {
    const nextIdx = (MODES.indexOf(current) + 1) % MODES.length;
    const next = MODES[nextIdx];
    current = next;

    // Save to localStorage
    localStorage.setItem('yavasta-theme', next);

    // Apply theme
    applyTheme(next);
    switchIcon(next);
  });

  // Listen to system preference changes when in 'system' mode
  window.matchMedia('(prefers-color-scheme: light)').addEventListener('change', () => {
    if (current === 'system') applyTheme('system');
  });
}

// ============================================================
// INIT — Run everything on DOMContentLoaded
// ============================================================

document.addEventListener('DOMContentLoaded', () => {
  initThemeToggle();      // <-- first: apply theme before other init
  initNavbarScroll();
  initDesktopDropdown();
  initMobileMenu();
  initScrollAnimations();
  initCardEffects();
  initRippleEffects();
  initActiveNavLink();
  initSmoothScroll();
  initFormFeedback();
  initHeroParallax();
  initAlerts();
  initCounters();

  // Log for debugging
  console.log('%c PT Yavasta Tiga Harmoni ', 'background:#1A1A1A;color:#C5A059;font-size:14px;font-weight:bold;padding:4px 12px;');
});
