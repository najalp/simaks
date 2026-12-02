/**
 * resources/js/global-delete-confirm.js
 * GLOBAL SWEETALERT2 DELETE CONFIRMATION (robust, with delegation + fallback)
 *
 * Requirements:
 * - SweetAlert2 (Swal) must be loaded before this script.
 * - Put this file after SweetAlert include in layouts/partials/admin/scripts.blade.php
 *
 * Usage in Blade:
 * <form action="..." method="POST" data-confirm-delete data-item-name="Nama Item">
 *   @csrf @method('DELETE')
 *   <button type="submit" class="btn btn-danger btn-sm">
 *     <i class="fa fa-trash"></i>
 *   </button>
 * </form>
 *
 * Notes:
 * - Remove any inline onsubmit="return confirm(...)" from your forms to avoid native confirm.
 * - This script will catch clicks on submit buttons inside forms that have `data-confirm-delete`
 *   and will also listen to submit events as fallback.
 */

(function () {
  // Guard: require Swal
  if (typeof window === 'undefined') return;
  if (typeof Swal === 'undefined') {
    console.error('❌ SweetAlert2 not found. Please include SweetAlert2 before global-delete-confirm.js');
    return;
  }

  // Helper: show confirmation modal and return a Promise<boolean>
  function askDeleteConfirmation(itemName) {
    const nameHtml = itemName ? `<strong>${escapeHtml(itemName)}</strong>` : '<strong>data ini</strong>';
    return Swal.fire({
      title: 'Peringatan!',
      html: `
        <p class="mb-1">Data ${nameHtml} akan dihapus secara permanen.</p>
        <p class="text-danger fw-bold mb-0">Data tidak dapat dipulihkan setelah dihapus.</p>
      `,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: '<i class="fa fa-trash"></i> Hapus',
      cancelButtonText: '<i class="fa fa-times"></i> Batal',
      confirmButtonColor: '#d33',
      cancelButtonColor: '#6c757d',
      reverseButtons: true,
      focusCancel: true,
      customClass: {
        popup: 'rounded-3 shadow-lg',
        confirmButton: 'btn btn-danger px-4 py-2 fw-semibold',
        cancelButton: 'btn btn-secondary px-4 py-2 fw-semibold'
      }
    }).then(result => result.isConfirmed === true);
  }

  // simple escape to avoid injection in inserted HTML (we still use safe interpolation for names)
  function escapeHtml(unsafe) {
    return String(unsafe)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  // Prevent double submission helper
  const submittedForms = new WeakSet();

  // DELEGATION: catch clicks on submit buttons inside forms[data-confirm-delete]
  document.addEventListener('click', function (e) {
    const btn = e.target.closest('button[type="submit"], input[type="submit"]');
    if (!btn) return;

    // find parent form
    const form = btn.closest('form[data-confirm-delete]');
    if (!form) return;

    // Prevent native confirm or immediate submit
    e.preventDefault();
    e.stopPropagation();

    // If already in the process of submitting, ignore
    if (submittedForms.has(form)) return;

    const itemName = form.getAttribute('data-item-name') || form.querySelector('[data-item-name]')?.getAttribute('data-item-name') || form.getAttribute('data-item-name') || '';

    askDeleteConfirmation(itemName).then(confirmed => {
      if (confirmed) {
        // mark to avoid double prompts
        submittedForms.add(form);

        // Optional: show small loading modal while submitting
        Swal.fire({
          title: 'Menghapus...',
          html: 'Sedang memproses penghapusan, harap tunggu.',
          allowOutsideClick: false,
          allowEscapeKey: false,
          didOpen: () => Swal.showLoading(),
          showConfirmButton: false,
        });

        // Submit after a short delay so the modal is visible
        setTimeout(() => {
          // If form has a submit() method, call it
          try {
            form.submit();
          } catch (err) {
            // fallback: create a hidden form submit via dispatchEvent
            const evt = new Event('submit', { bubbles: true, cancelable: true });
            form.dispatchEvent(evt);
          }
        }, 300);
      } else {
        // show cancelled toast
        Swal.fire({
          title: 'Dibatalkan',
          text: `Penghapusan ${itemName || 'data'} dibatalkan.`,
          icon: 'info',
          timer: 1600,
          showConfirmButton: false,
          toast: true,
          position: 'top-end'
        });
      }
    });
  }, { capture: false, passive: false });

  // FALLBACK: listen to submit events directly in case some submissions bypass click (enter key, JS submit)
  document.addEventListener('submit', function (e) {
    const form = e.target;
    if (!(form instanceof HTMLFormElement)) return;
    if (!form.hasAttribute('data-confirm-delete')) return;

    // If we've already marked as submitted (confirmed), allow
    if (submittedForms.has(form)) return;

    // Prevent the submit and show confirmation
    e.preventDefault();
    e.stopPropagation();

    const itemName = form.getAttribute('data-item-name') || '';
    askDeleteConfirmation(itemName).then(confirmed => {
      if (confirmed) {
        submittedForms.add(form);
        Swal.fire({
          title: 'Menghapus...',
          allowOutsideClick: false,
          allowEscapeKey: false,
          didOpen: () => Swal.showLoading(),
          showConfirmButton: false,
        });
        setTimeout(() => form.submit(), 300);
      } else {
        Swal.fire({
          title: 'Dibatalkan',
          text: `Penghapusan ${itemName || 'data'} dibatalkan.`,
          icon: 'info',
          timer: 1600,
          showConfirmButton: false,
          toast: true,
          position: 'top-end'
        });
      }
    });
  }, { capture: true, passive: false });

})();
