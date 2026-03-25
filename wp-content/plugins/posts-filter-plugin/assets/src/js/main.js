import '../scss/styles.scss';

document.addEventListener('DOMContentLoaded', function () {

  const modal = document.getElementById('post-modal');
  const closeBtn = document.querySelector('.modal-close');

  const modalImage = document.querySelector('.modal-image');
  const modalTitle = document.querySelector('.modal-title');
  const modalExcerpt = document.querySelector('.modal-excerpt');
  const modalLink = document.querySelector('.modal-link');

  function openModal(card) {
    modalImage.src = card.dataset.image;
    modalTitle.textContent = card.dataset.title;
    modalExcerpt.textContent = card.dataset.excerpt;
    modalLink.href = card.dataset.link;

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    modal.classList.add('hidden');
    document.body.style.overflow = '';
  }

  document.querySelectorAll('.post-card').forEach(card => {
    card.addEventListener('click', function () {
      openModal(this);
    });
  });

  closeBtn.addEventListener('click', closeModal);

  window.addEventListener('click', (e) => {
    if (e.target === modal) {
      closeModal();
    }
  });

  // ESC закрытие
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeModal();
    }
  });

});