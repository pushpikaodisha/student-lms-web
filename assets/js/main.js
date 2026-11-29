document.addEventListener('DOMContentLoaded', () => {
  const searchInput = document.getElementById('live-search');
  const rows = document.querySelectorAll('#students-table tbody tr[data-search]');

  if (searchInput && rows.length) {
    searchInput.addEventListener('input', () => {
      const term = searchInput.value.trim().toLowerCase();
      rows.forEach((row) => {
        const hay = row.getAttribute('data-search') || '';
        row.style.display = hay.includes(term) ? '' : 'none';
      });
    });
  }

  const modal = document.getElementById('student-modal');
  const modalBody = document.getElementById('student-modal-body');
  const closeBtn = document.getElementById('close-student-modal');

  if (modal && modalBody) {
    document.querySelectorAll('.js-quick-view').forEach((btn) => {
      btn.addEventListener('click', () => {
        const fields = [
          ['NIC', btn.dataset.nic],
          ['Name', btn.dataset.name],
          ['Course', btn.dataset.course],
          ['Telephone', btn.dataset.tel],
          ['Address', btn.dataset.address],
        ];
        modalBody.textContent = '';
        fields.forEach(([label, value]) => {
          const p = document.createElement('p');
          p.className = 'modal-row';
          const strong = document.createElement('strong');
          strong.textContent = label + ': ';
          p.append(strong, document.createTextNode(value || '-'));
          modalBody.appendChild(p);
        });
        modal.classList.add('open');
      });
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', () => modal.classList.remove('open'));
    }
    modal.addEventListener('click', (e) => {
      if (e.target === modal) modal.classList.remove('open');
    });
  }
});
