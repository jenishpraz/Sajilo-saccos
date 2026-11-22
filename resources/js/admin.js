import '../css/app.css';

const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

/* Sidebar (mobile) */
const side = $('[data-sidebar]');
$$('[data-sidebar-toggle]').forEach((b) => b.addEventListener('click', () => {
    side.classList.toggle('-translate-x-full');
    $('[data-sidebar-backdrop]').classList.toggle('hidden');
}));

/* Confirmation dialog for destructive actions: <form data-confirm="Delete this?"> */
const dialog = $('[data-confirm-dialog]');
let pending = null;
document.addEventListener('submit', (e) => {
    const form = e.target.closest('form[data-confirm]');
    if (!form || form.dataset.confirmed === '1') return;
    e.preventDefault();
    pending = form;
    $('[data-confirm-text]', dialog).textContent = form.dataset.confirm;
    dialog.classList.remove('hidden');
    dialog.classList.add('flex');
    $('[data-confirm-yes]', dialog).focus();
});
const closeDialog = () => { dialog.classList.add('hidden'); dialog.classList.remove('flex'); pending = null; };
$('[data-confirm-yes]', dialog)?.addEventListener('click', () => { if (pending) { pending.dataset.confirmed = '1'; pending.submit(); } closeDialog(); });
$('[data-confirm-no]', dialog)?.addEventListener('click', closeDialog);
document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && pending) closeDialog(); });

/* Live preview of a chosen upload */
$$('input[type=file][data-preview]').forEach((input) => {
    input.addEventListener('change', () => {
        const img = document.getElementById(input.dataset.preview);
        const f = input.files[0];
        if (img && f && f.type.startsWith('image/')) { img.src = URL.createObjectURL(f); img.classList.remove('hidden'); }
    });
});

/* Live preview of the fixed public notice design */
(function noticeEditor() {
    const editor = $('[data-notice-editor]');
    if (!editor) return;

    const bindText = (fieldName, outputSelector, fallback = null, optional = false) => {
        const field = $(`[name="${fieldName}"]`, editor);
        const output = $(outputSelector, editor);
        if (!field || !output) return;

        const defaultText = fallback ?? output.dataset.noticeFallback ?? '';
        const update = () => {
            output.textContent = field.value.trim() || defaultText;
            if (optional) output.classList.toggle('hidden', !(field.value.trim() || defaultText));
        };
        field.addEventListener('input', update);
        update();
    };

    bindText('title_en', '[data-notice-title]', 'सूचना शीर्षक');
    bindText('body_en', '[data-notice-body]', 'यहाँ सूचना विवरण देखिनेछ।');
    bindText('signature_name', '[data-notice-signature-name]', 'हस्ताक्षर');
    bindText('signature_designation', '[data-notice-signature-designation]', 'व्यवस्थापक');
    bindText('cooperative_name', '[data-notice-cooperative-name]');
    bindText('cooperative_tagline', '[data-notice-tagline]', null, true);
    bindText('header_text', '[data-notice-header-text]', 'सूचना');
    bindText('footer_text', '[data-notice-footer-text]', null, true);
    bindText('contact_address', '[data-notice-address]', null, true);
    bindText('contact_phone', '[data-notice-phone]', null, true);
    bindText('contact_email', '[data-notice-email]', null, true);
    bindText('contact_website', '[data-notice-website]', null, true);

    const publishField = $('input[type="checkbox"][name="is_published"]', editor);
    const submitButton = $('[data-notice-submit]', editor);
    if (publishField && submitButton) {
        const updateSubmitLabel = () => {
            submitButton.textContent = publishField.checked
                ? (editor.dataset.noticeEditing === 'true' ? 'Save and publish' : 'Publish notice')
                : 'Save as draft';
        };
        publishField.addEventListener('change', updateSubmitLabel);
        updateSubmitLabel();
    }

    const imageInput = $('input[name="image"]', editor);
    const previewImage = $('[data-notice-image]', editor);
    const imageWrap = $('[data-notice-image-wrap]', editor);
    const removeImage = $('input[name="remove_image"]', editor);
    let objectUrl = null;

    imageInput?.addEventListener('change', () => {
        const file = imageInput.files[0];
        if (!file || !file.type.startsWith('image/')) return;

        if (objectUrl) URL.revokeObjectURL(objectUrl);
        objectUrl = URL.createObjectURL(file);
        previewImage.src = objectUrl;
        imageWrap.classList.remove('hidden');
        if (removeImage) removeImage.checked = false;
    });

    removeImage?.addEventListener('change', () => {
        if (removeImage.checked) {
            previewImage.removeAttribute('src');
            imageWrap.classList.add('hidden');
            return;
        }

        const defaultImage = previewImage.dataset.defaultSrc;
        if (defaultImage) {
            previewImage.src = defaultImage;
            imageWrap.classList.remove('hidden');
        }
    });

    const logoInput = $('input[name="notice_logo"]', editor);
    const logoPreview = $('[data-notice-logo]', editor);
    const removeLogo = $('input[name="remove_notice_logo"]', editor);
    let logoObjectUrl = null;

    logoInput?.addEventListener('change', () => {
        const file = logoInput.files[0];
        if (!file || !file.type.startsWith('image/')) return;

        if (logoObjectUrl) URL.revokeObjectURL(logoObjectUrl);
        logoObjectUrl = URL.createObjectURL(file);
        logoPreview.src = logoObjectUrl;
        if (removeLogo) removeLogo.checked = false;
    });

    removeLogo?.addEventListener('change', () => {
        if (removeLogo.checked) {
            logoPreview.src = logoPreview.dataset.defaultSrc;
            return;
        }

        const defaultLogo = logoPreview.dataset.defaultSrc;
        if (defaultLogo) logoPreview.src = defaultLogo;
    });
})();

/* Supplied-portrait picker: choose from library, or clear */
$$('[data-library]').forEach((wrap) => {
    const hidden = $('input[type=hidden]', wrap);
    const preview = document.getElementById(wrap.dataset.library);
    $$('[data-pick]', wrap).forEach((btn) => btn.addEventListener('click', () => {
        const on = btn.getAttribute('aria-pressed') === 'true';
        $$('[data-pick]', wrap).forEach((b) => { b.setAttribute('aria-pressed', 'false'); b.classList.remove('ring-4', 'ring-brand-600'); });
        if (on) { hidden.value = ''; return; }
        btn.setAttribute('aria-pressed', 'true');
        btn.classList.add('ring-4', 'ring-brand-600');
        hidden.value = btn.dataset.pick;
        if (preview) { preview.src = btn.dataset.url; preview.classList.remove('hidden'); }
    }));
});

/* Filter selects submit on change */
$$('select[data-autosubmit]').forEach((s) => s.addEventListener('change', () => s.form.submit()));

/* Auto-dismiss toasts */
$$('[data-toast]').forEach((t) => setTimeout(() => t.remove(), 6000));
