import { Modal } from 'bootstrap';
import '../css/confirm-dialog.css';

/**
 * Pengganti window.confirm() dengan modal Bootstrap bertema.
 *
 * Cara pakai di Blade (untuk kode baru):
 *   <form method="POST" action="..." data-confirm="Hapus pengumuman ini?">
 *   <button type="submit" data-confirm="Tolak pengajuan ini?">Tolak</button>
 *   <a href="..." data-confirm="Keluar dari aplikasi?">Keluar</a>
 *
 * Atribut opsional:
 *   data-confirm-title="Judul"        data-confirm-ok="Teks tombol"
 *   data-confirm-variant="danger|success|primary"
 *
 * Kode lama berbentuk onsubmit/onclick="return confirm('...')"
 * diubah otomatis menjadi data-confirm saat halaman dimuat.
 */

const ICONS = {
    danger: 'bi-exclamation-triangle-fill',
    success: 'bi-check-circle-fill',
    primary: 'bi-question-circle-fill',
};

// Jenis dialog ditentukan dari kata pada pesan (urutan penting)
const RULES = [
    { test: /hapus|delete|buang/i, variant: 'danger', title: 'Konfirmasi Penghapusan', ok: 'Ya, Hapus' },
    { test: /tolak|reject/i, variant: 'danger', title: 'Konfirmasi Penolakan', ok: 'Ya, Tolak' },
    { test: /keluar|logout/i, variant: 'danger', title: 'Konfirmasi Keluar', ok: 'Ya, Keluar' },
    { test: /setuju|approve|terima/i, variant: 'success', title: 'Konfirmasi Persetujuan', ok: 'Ya, Setujui' },
];

const DEFAULT_RULE = { variant: 'primary', title: 'Konfirmasi', ok: 'Ya, Lanjutkan' };

let modalEl = null;
let modal = null;
let ui = {};
let current = null; // fungsi penyelesai promise yang sedang menunggu
let busy = false;

function buildModal() {
    if (modalEl) {
        return;
    }

    modalEl = document.createElement('div');
    modalEl.className = 'modal fade confirm-modal';
    modalEl.tabIndex = -1;
    modalEl.setAttribute('aria-labelledby', 'confirmModalTitle');
    modalEl.setAttribute('aria-hidden', 'true');
    modalEl.innerHTML = `
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4 p-sm-5">
                    <div class="confirm-icon"><i class="bi" data-role="icon"></i></div>
                    <h5 class="confirm-title mb-2" id="confirmModalTitle" data-role="title"></h5>
                    <p class="confirm-message mb-4" data-role="message"></p>
                    <div class="d-flex flex-column-reverse flex-sm-row justify-content-center gap-2">
                        <button type="button" class="btn confirm-btn-cancel" data-role="cancel">Batal</button>
                        <button type="button" class="btn confirm-btn-ok" data-role="ok"></button>
                    </div>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(modalEl);

    ui = {
        icon: modalEl.querySelector('[data-role="icon"]'),
        title: modalEl.querySelector('[data-role="title"]'),
        message: modalEl.querySelector('[data-role="message"]'),
        ok: modalEl.querySelector('[data-role="ok"]'),
        cancel: modalEl.querySelector('[data-role="cancel"]'),
    };

    modal = new Modal(modalEl);

    ui.ok.addEventListener('click', () => {
        current?.(true);
        modal.hide();
    });

    ui.cancel.addEventListener('click', () => modal.hide());

    // Ditutup lewat Esc, klik latar, atau tombol Batal = dibatalkan
    modalEl.addEventListener('hidden.bs.modal', () => {
        current?.(false);
        busy = false;
    });

    // Fokus ke tombol yang aman: Batal untuk aksi berbahaya
    modalEl.addEventListener('shown.bs.modal', () => {
        (modalEl.dataset.variant === 'danger' ? ui.cancel : ui.ok).focus();
    });
}

function askConfirm({ message, title, okText, variant }) {
    buildModal();

    if (busy) {
        return Promise.resolve(false);
    }
    busy = true;

    const rule = RULES.find((r) => r.test.test(message)) ?? DEFAULT_RULE;
    const finalVariant = ICONS[variant] ? variant : rule.variant;

    modalEl.dataset.variant = finalVariant;
    ui.icon.className = `bi ${ICONS[finalVariant]}`;
    ui.title.textContent = title || rule.title;
    ui.message.textContent = message; // textContent: aman dari XSS
    ui.ok.textContent = okText || rule.ok;

    return new Promise((resolve) => {
        current = (value) => {
            current = null;
            resolve(value);
        };
        modal.show();
    });
}

function optionsFrom(el) {
    return {
        message: el.dataset.confirm,
        title: el.dataset.confirmTitle,
        okText: el.dataset.confirmOk,
        variant: el.dataset.confirmVariant,
    };
}

/* ---------- Mengubah confirm() inline lama menjadi data-confirm ---------- */

function extractMessage(code) {
    const match = code.match(/confirm\(\s*(['"])((?:\\.|(?!\1)[\s\S])*)\1\s*\)/);

    if (!match) {
        return null;
    }

    return match[2].replace(/\\(['"\\])/g, '$1').replace(/\\n/g, ' ');
}

function convertLegacyHandlers() {
    document.querySelectorAll('[onsubmit*="confirm("], [onclick*="confirm("]').forEach((el) => {
        ['onsubmit', 'onclick'].forEach((attr) => {
            const code = el.getAttribute(attr);

            if (!code || !code.includes('confirm(')) {
                return;
            }

            const message = extractMessage(code);

            if (message === null) {
                return; // pola tidak dikenali, biarkan seperti semula
            }

            el.removeAttribute(attr);
            el.dataset.confirm = message;
        });
    });
}

/* ---------- Penangkap event ---------- */

const bypass = new WeakSet();

// Tombol atau tautan dengan data-confirm
document.addEventListener('click', async (event) => {
    const el = event.target.closest('button[data-confirm], a[data-confirm], input[data-confirm]');

    if (!el) {
        return;
    }

    if (bypass.has(el)) {
        bypass.delete(el);
        return;
    }

    event.preventDefault();

    const ok = await askConfirm(optionsFrom(el));

    if (!ok) {
        return;
    }

    if (el.form && (el.type === 'submit' || el.tagName === 'BUTTON')) {
        bypass.add(el.form);
        el.form.requestSubmit(el);
        bypass.delete(el.form);
    } else if (el.tagName === 'A' && el.href) {
        window.location.href = el.href;
    } else {
        bypass.add(el);
        el.click();
    }
});

// Form dengan data-confirm
document.addEventListener('submit', async (event) => {
    const form = event.target;

    if (bypass.has(form)) {
        bypass.delete(form);
        return;
    }

    if (!form.matches('[data-confirm]')) {
        return;
    }

    event.preventDefault();

    const submitter = event.submitter ?? undefined;
    const ok = await askConfirm(optionsFrom(form));

    if (!ok) {
        return;
    }

    bypass.add(form);
    form.requestSubmit(submitter);
    bypass.delete(form);
});

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', convertLegacyHandlers);
} else {
    convertLegacyHandlers();
}
