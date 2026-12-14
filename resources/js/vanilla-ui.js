/**
 * NyamCenter Vanilla UI Controller
 * Menggantikan Bootstrap Modal, Offcanvas, Alert, & Collapse tanpa framework
 */

function resolveTarget(target) {
  if (!target) return null;
  if (typeof target === 'string') {
    const selector = target.startsWith('#') || target.startsWith('.') ? target : `#${target}`;
    return document.querySelector(selector);
  }
  return target;
}

function lockBodyScroll() {
  if (document.querySelector('.modal.show, .offcanvas.show')) {
    document.body.style.overflow = 'hidden';
  } else {
    document.body.style.overflow = '';
  }
}

function removeOffcanvasBackdrop() {
  const existing = document.getElementById('nc-offcanvas-backdrop');
  if (existing) existing.remove();
}

export const VanillaUI = {
  openModal(target) {
    const el = resolveTarget(target);
    if (!el) return;
    el.classList.add('show');
    el.setAttribute('aria-hidden', 'false');
    lockBodyScroll();
  },

  closeModal(target) {
    const el = resolveTarget(target);
    if (!el) return;
    el.classList.remove('show');
    el.setAttribute('aria-hidden', 'true');
    lockBodyScroll();
  },

  openOffcanvas(target) {
    const el = resolveTarget(target);
    if (!el) return;
    removeOffcanvasBackdrop();
    const backdrop = document.createElement('div');
    backdrop.id = 'nc-offcanvas-backdrop';
    backdrop.className = 'offcanvas-backdrop';
    backdrop.addEventListener('click', () => VanillaUI.closeOffcanvas(el));
    document.body.appendChild(backdrop);

    el.classList.add('show');
    el.setAttribute('aria-hidden', 'false');
    lockBodyScroll();
  },

  closeOffcanvas(target) {
    const el = resolveTarget(target);
    if (!el) return;
    el.classList.remove('show');
    el.setAttribute('aria-hidden', 'true');
    removeOffcanvasBackdrop();
    lockBodyScroll();
  },

  dismissAlert(el) {
    const alertEl = el?.closest('.alert');
    if (alertEl) alertEl.remove();
  },

  toggleCollapse(target) {
    const el = resolveTarget(target);
    if (!el) return;
    el.classList.toggle('show');
  }
};

window.VanillaUI = VanillaUI;

document.addEventListener('click', (e) => {
  // Toggle triggers (modal, offcanvas, collapse)
  const toggleBtn = e.target.closest('[data-ui-toggle], [data-bs-toggle]');
  if (toggleBtn) {
    const type = toggleBtn.getAttribute('data-ui-toggle') || toggleBtn.getAttribute('data-bs-toggle');
    const target = toggleBtn.getAttribute('data-ui-target') || toggleBtn.getAttribute('data-bs-target');
    if (type === 'modal') {
      e.preventDefault();
      VanillaUI.openModal(target);
      return;
    }
    if (type === 'offcanvas') {
      e.preventDefault();
      VanillaUI.openOffcanvas(target);
      return;
    }
    if (type === 'collapse') {
      e.preventDefault();
      VanillaUI.toggleCollapse(target);
      return;
    }
  }

  // Dismiss triggers (modal, offcanvas, alert, toast)
  const dismissBtn = e.target.closest('[data-ui-dismiss], [data-bs-dismiss]');
  if (dismissBtn) {
    const type = dismissBtn.getAttribute('data-ui-dismiss') || dismissBtn.getAttribute('data-bs-dismiss');
    if (type === 'modal') {
      const modal = dismissBtn.closest('.modal');
      if (modal) VanillaUI.closeModal(modal);
      return;
    }
    if (type === 'offcanvas') {
      const offcanvas = dismissBtn.closest('.offcanvas');
      if (offcanvas) VanillaUI.closeOffcanvas(offcanvas);
      return;
    }
    if (type === 'alert') {
      VanillaUI.dismissAlert(dismissBtn);
      return;
    }
    if (type === 'toast') {
      const toast = dismissBtn.closest('.toast');
      if (toast) toast.remove();
      return;
    }
  }

  // Click on modal backdrop closes modal
  if (e.target.classList.contains('modal') && e.target.classList.contains('show')) {
    VanillaUI.closeModal(e.target);
  }
});

document.addEventListener('keydown', (e) => {
  if (e.key !== 'Escape') return;
  document.querySelectorAll('.modal.show').forEach((m) => VanillaUI.closeModal(m));
  document.querySelectorAll('.offcanvas.show').forEach((o) => VanillaUI.closeOffcanvas(o));
});
