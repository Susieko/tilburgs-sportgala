/* Sportgala content fields: repeaters, image picker and rich text. */
(function ($) {
    'use strict';

    const editorSettings = {
        tinymce: {
            wpautop: true,
            menubar: false,
            toolbar1: 'formatselect,bold,italic,bullist,numlist,link,unlink,undo,redo',
            block_formats: 'Alinea=p;Tussenkop=h3',
            setup(editor) {
                // Keep the textarea in sync so the block editor saves the latest text.
                editor.on('change input keyup ExecCommand', () => editor.save());
            },
        },
        quicktags: { buttons: 'strong,em,link,ul,ol,li' },
        mediaButtons: false,
    };

    let uid = 0;

    function initRich(scope) {
        if (!window.wp || !wp.editor || !wp.editor.initialize) return;
        $(scope).find('textarea.tsg-rich').each(function () {
            if (this.closest('template') || this.dataset.tsgRich) return;
            if (!this.id || document.querySelectorAll('#' + CSS.escape(this.id)).length > 1) {
                this.id = 'tsg-rich-' + Date.now() + '-' + (uid++);
            }
            this.dataset.tsgRich = '1';
            wp.editor.initialize(this.id, editorSettings);
        });
    }

    function removeRich(scope) {
        if (!window.wp || !wp.editor || !wp.editor.remove) return;
        $(scope).find('textarea.tsg-rich').each(function () {
            if (!this.dataset.tsgRich) return;
            if (window.tinymce && tinymce.get(this.id)) tinymce.get(this.id).save();
            wp.editor.remove(this.id);
            delete this.dataset.tsgRich;
        });
    }

    function syncAll() {
        if (window.tinymce) tinymce.triggerSave();
    }

    // Repeaters
    $(document).on('click', '[data-tsg-add]', function () {
        const repeater = this.closest('[data-tsg-repeater]');
        const template = repeater.querySelector(':scope > .tsg-repeater__template');
        const index = Number(repeater.dataset.nextIndex || 0) + Date.now() % 100000;
        repeater.dataset.nextIndex = String(Number(repeater.dataset.nextIndex || 0) + 1);

        const html = template.innerHTML.replace(/__i__/g, 'n' + index);
        const wrapper = document.createElement('div');
        wrapper.innerHTML = html;
        const row = wrapper.firstElementChild;
        repeater.querySelector(':scope > .tsg-repeater__rows').appendChild(row);
        initRich(row);
        row.querySelector('input, textarea, select')?.focus();
    });

    $(document).on('click', '[data-tsg-remove]', function (event) {
        event.preventDefault();
        if (!window.confirm('Dit item verwijderen?')) return;
        const row = this.closest('.tsg-repeater__row');
        removeRich(row);
        row.remove();
    });

    $(document).on('click', '[data-tsg-up], [data-tsg-down]', function (event) {
        event.preventDefault();
        const row = this.closest('.tsg-repeater__row');
        const up = this.hasAttribute('data-tsg-up');
        const sibling = up ? row.previousElementSibling : row.nextElementSibling;
        if (!sibling) return;
        removeRich(row);
        if (up) sibling.before(row); else sibling.after(row);
        initRich(row);
    });

    // Live row titles
    $(document).on('input', '.tsg-repeater__row input', function () {
        const row = this.closest('.tsg-repeater__row');
        const title = row.querySelector(':scope > details > summary .tsg-repeater__title');
        if (!title) return;
        const key = title.dataset.titleField;
        if (this.name.endsWith('[' + key + ']')) {
            title.textContent = this.value || 'Item';
        }
    });

    // Image picker
    $(document).on('click', '[data-tsg-image-pick]', function (event) {
        event.preventDefault();
        const box = this.closest('[data-tsg-image]');
        const frame = wp.media({ title: 'Kies een afbeelding', library: { type: 'image' }, multiple: false });
        frame.on('select', () => {
            const image = frame.state().get('selection').first().toJSON();
            const thumb = (image.sizes && (image.sizes.thumbnail || image.sizes.medium)) || image;
            box.querySelector('input').value = image.id;
            box.querySelector('.tsg-image__preview').innerHTML = '<img src="' + thumb.url + '" alt="">';
            box.querySelector('input').dispatchEvent(new Event('change', { bubbles: true }));
        });
        frame.open();
    });

    $(document).on('click', '[data-tsg-image-remove]', function (event) {
        event.preventDefault();
        const box = this.closest('[data-tsg-image]');
        box.querySelector('input').value = '';
        box.querySelector('.tsg-image__preview').innerHTML = '';
        box.querySelector('input').dispatchEvent(new Event('change', { bubbles: true }));
    });

    // Rich text is initialised when a section is opened, to keep the editor fast.
    $(document).on('toggle', '.tsg-fields details', function () {
        if (this.open) initRich(this);
    });
    document.addEventListener('toggle', (event) => {
        if (event.target.matches && event.target.matches('.tsg-fields details') && event.target.open) {
            initRich(event.target);
        }
    }, true);

    $(document).on('submit', 'form', syncAll);

    // Block editor: make sure TinyMCE content is in the textareas before meta boxes are saved.
    if (window.wp && wp.data && wp.data.subscribe) {
        let wasSaving = false;
        wp.data.subscribe(() => {
            const editor = wp.data.select('core/editor');
            const saving = editor && editor.isSavingPost && editor.isSavingPost();
            if (saving && !wasSaving) syncAll();
            wasSaving = saving;
        });
    }

    $(() => {
        document.querySelectorAll('.tsg-fields details[open]').forEach(initRich);
    });
})(jQuery);
