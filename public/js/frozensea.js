document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Admin Sidebar Toggle
    const sidebar = document.getElementById('adminSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const toggleBtn = document.getElementById('sidebarToggle');

    if (sidebar && backdrop && toggleBtn) {
        const closeSidebar = () => {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
        };
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');
        });
        backdrop.addEventListener('click', closeSidebar);
    }

    // 2. Quantity Steppers (Product Detail & Cart)
    document.querySelectorAll('[data-qty-stepper]').forEach((stepper) => {
        const input = stepper.querySelector('input[type="number"]');
        const decBtn = stepper.querySelector('[data-qty-dec]');
        const incBtn = stepper.querySelector('[data-qty-inc]');
        if (!input) return;

        const min = parseInt(input.min || '1', 10);
        const max = parseInt(input.max || '9999', 10);

        decBtn?.addEventListener('click', () => {
            const val = parseInt(input.value || String(min), 10);
            if (val > min) {
                input.value = val - 1;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });

        incBtn?.addEventListener('click', () => {
            const val = parseInt(input.value || String(min), 10);
            if (val < max) {
                input.value = val + 1;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });

    // 3. Live Image Upload Preview (Product Image & Payment Proof)
    document.querySelectorAll('[data-preview-target]').forEach((fileInput) => {
        fileInput.addEventListener('change', (e) => {
            const targetId = fileInput.getAttribute('data-preview-target');
            const previewEl = document.getElementById(targetId);
            const errorEl = document.getElementById(targetId + 'Error');
            const file = e.target.files?.[0];

            if (errorEl) errorEl.textContent = '';
            if (!file || !previewEl) return;

            const validTypes = ['image/jpeg', 'image/png'];
            if (!validTypes.includes(file.type)) {
                if (errorEl) errorEl.textContent = 'Format file harus JPG atau PNG.';
                fileInput.value = '';
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                if (errorEl) errorEl.textContent = 'Ukuran file maksimal 2 MB.';
                fileInput.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = (ev) => {
                previewEl.src = ev.target.result;
                previewEl.classList.remove('d-none');
                const placeholder = document.getElementById(targetId + 'Placeholder');
                if (placeholder) placeholder.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        });
    });

    // 4. Copy Bank Account Number Helper
    document.querySelectorAll('[data-copy-text]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const text = btn.getAttribute('data-copy-text') || '';
            try {
                await navigator.clipboard.writeText(text);
                const original = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Disalin';
                setTimeout(() => { btn.innerHTML = original; }, 1600);
            } catch {
                // Fallback
                const ta = document.createElement('textarea');
                ta.value = text;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
            }
        });
    });

    // 5. Confirmation Prompts
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            const message = form.getAttribute('data-confirm');
            if (message && !window.confirm(message)) {
                e.preventDefault();
            }
        });
    });
});
