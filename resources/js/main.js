import '../sass/main.scss';
import 'bootstrap';
import { Modal, Popover, Toast } from 'bootstrap';

document.addEventListener('DOMContentLoaded', () => {

  // -------------------------
  // 1. Модальные окна + стрелки
  // -------------------------
  const modals = Array.from(document.querySelectorAll('.modal'));
  const modalInstances = modals.map(m => new Modal(m));
  let currentModalIndex = -1;

  modals.forEach((modalEl, index) => {
    modalEl.addEventListener('shown.bs.modal', () => {
      currentModalIndex = index;
    });
    modalEl.addEventListener('hidden.bs.modal', () => {
      currentModalIndex = -1;
    });
  });

  document.addEventListener('keydown', e => {
    if (currentModalIndex === -1) return;

    if (e.key === 'ArrowRight') {
      e.preventDefault();
      modalInstances[currentModalIndex].hide();
      setTimeout(() => {
        const nextIndex = (currentModalIndex + 1) % modalInstances.length;
        modalInstances[nextIndex].show();
      }, 300);
    } else if (e.key === 'ArrowLeft') {
      e.preventDefault();
      modalInstances[currentModalIndex].hide();
      setTimeout(() => {
        const prevIndex = (currentModalIndex - 1 + modalInstances.length) % modalInstances.length;
        modalInstances[prevIndex].show();
      }, 300);
    } else if (e.key === 'Escape') {
      modalInstances[currentModalIndex].hide();
    }
  });

  // -------------------------
  // 2. Popover
  // -------------------------
  document.querySelectorAll('[data-bs-toggle="popover"]').forEach(el => {
    new Popover(el, { trigger: 'hover focus', html: true, container: 'body', sanitize: false });
  });

  // -------------------------
  // 3. Toast для кнопки "Загрузить"
  // -------------------------
  const downloadBtn = document.getElementById('download-btn');
  if (downloadBtn) {
    downloadBtn.addEventListener('click', e => {
      e.preventDefault();
      const toastEl = document.getElementById('download-toast');
      if (!toastEl) return;
      const toast = new Toast(toastEl, { animation: true, autohide: true, delay: 5000 });
      toast.show();
    });
  }

  // -------------------------
  // 4. Hover для карточек
  // -------------------------
  document.querySelectorAll('.movie-card').forEach(card => {
    card.addEventListener('mouseenter', () => card.classList.add('hover-state'));
    card.addEventListener('mouseleave', () => card.classList.remove('hover-state'));
  });

});
