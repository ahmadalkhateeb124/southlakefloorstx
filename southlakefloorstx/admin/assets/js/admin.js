// Minimal admin UX helpers
(function () {
    // ---- Custom confirm modal ----
    // adminConfirm({ title, message, confirmText, cancelText, variant }) -> Promise<boolean>
    var _confirmEl = null;
    function adminConfirm(opts) {
        opts = opts || {};
        var title   = opts.title       || 'Are you sure?';
        var message = opts.message     || '';
        var okText  = opts.confirmText || 'Delete';
        var noText  = opts.cancelText  || 'Cancel';
        var variant = opts.variant     || 'danger'; // danger | primary
        var icon    = variant === 'danger' ? 'fa-triangle-exclamation' : 'fa-circle-question';

        return new Promise(function (resolve) {
            // Only one modal at a time
            if (_confirmEl) { _confirmEl.remove(); _confirmEl = null; }

            var wrap = document.createElement('div');
            wrap.className = 'admin-modal-backdrop';
            wrap.innerHTML =
                '<div class="admin-modal admin-modal--' + variant + '" role="dialog" aria-modal="true" aria-labelledby="admin-modal-title">' +
                    '<div class="admin-modal__icon"><i class="fa-solid ' + icon + '"></i></div>' +
                    '<h3 class="admin-modal__title" id="admin-modal-title"></h3>' +
                    '<p class="admin-modal__msg"></p>' +
                    '<div class="admin-modal__actions">' +
                        '<button type="button" class="admin-modal__btn admin-modal__btn--cancel"></button>' +
                        '<button type="button" class="admin-modal__btn admin-modal__btn--confirm"></button>' +
                    '</div>' +
                '</div>';
            wrap.querySelector('.admin-modal__title').textContent = title;
            wrap.querySelector('.admin-modal__msg').textContent = message;
            wrap.querySelector('.admin-modal__btn--cancel').textContent = noText;
            wrap.querySelector('.admin-modal__btn--confirm').textContent = okText;

            document.body.appendChild(wrap);
            _confirmEl = wrap;

            // Lock scroll while modal is up
            var prevOverflow = document.body.style.overflow;
            document.body.style.overflow = 'hidden';

            var confirmBtn = wrap.querySelector('.admin-modal__btn--confirm');
            var cancelBtn  = wrap.querySelector('.admin-modal__btn--cancel');

            // Animate in next frame so transitions run
            requestAnimationFrame(function () { wrap.classList.add('is-open'); });
            // Focus the cancel button by default (safer for destructive prompts)
            setTimeout(function () { cancelBtn.focus(); }, 0);

            function close(result) {
                if (!_confirmEl) return;
                wrap.classList.remove('is-open');
                wrap.classList.add('is-closing');
                document.body.style.overflow = prevOverflow;
                document.removeEventListener('keydown', onKey);
                setTimeout(function () {
                    if (wrap.parentNode) wrap.parentNode.removeChild(wrap);
                    if (_confirmEl === wrap) _confirmEl = null;
                    resolve(result);
                }, 160);
            }
            function onKey(e) {
                if (e.key === 'Escape') { e.preventDefault(); close(false); }
                else if (e.key === 'Enter') { e.preventDefault(); close(true); }
            }

            confirmBtn.addEventListener('click', function () { close(true); });
            cancelBtn .addEventListener('click', function () { close(false); });
            wrap.addEventListener('click', function (e) { if (e.target === wrap) close(false); });
            document.addEventListener('keydown', onKey);
        });
    }
    window.adminConfirm = adminConfirm;

    // ---- Delete confirmation guard (forms & inline buttons) ----
    // A WeakSet marks elements whose confirmation has already resolved so the
    // programmatic re-trigger isn't intercepted a second time.
    var bypass = new WeakSet();

    document.addEventListener('submit', function (e) {
        var f = e.target;
        if (!f.matches || !f.matches('form[data-confirm]')) return;
        if (bypass.has(f)) return; // already confirmed, let it through
        e.preventDefault();
        var msg = f.getAttribute('data-confirm') || 'Are you sure?';
        var submitter = e.submitter;
        adminConfirm({ title: 'Confirm deletion', message: msg, confirmText: 'Delete', variant: 'danger' })
            .then(function (ok) {
                if (!ok) return;
                bypass.add(f);
                if (typeof f.requestSubmit === 'function') f.requestSubmit(submitter || undefined);
                else f.submit();
            });
    });

    // Inline button-level confirm (for forms referenced via button[form=]).
    // Buttons can carry `data-confirm-title` / `data-confirm-message` for custom copy.
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-row-delete], [data-cat-delete]');
        if (!btn) return;
        if (bypass.has(btn)) return;
        e.preventDefault();
        e.stopPropagation();
        var title   = btn.getAttribute('data-confirm-title')   || 'Delete item';
        var message = btn.getAttribute('data-confirm-message') || 'Delete this item? This cannot be undone.';
        adminConfirm({ title: title, message: message, confirmText: 'Delete', variant: 'danger' })
            .then(function (ok) {
                if (!ok) return;
                bypass.add(btn);
                btn.click();
            });
    });

    // ---- Toast notifications ----
    function dismissToast(toast) {
        if (!toast || toast.classList.contains('hiding')) return;
        toast.classList.add('hiding');
        toast.addEventListener('animationend', function () { toast.remove(); }, { once: true });
    }

    // Close button on each toast
    document.querySelectorAll('.toast').forEach(function (t) {
        var btn = t.querySelector('.t-close');
        if (btn) btn.addEventListener('click', function () { dismissToast(t); });
        // Auto-dismiss after 5s (matches progress bar animation)
        setTimeout(function () { dismissToast(t); }, 5000);
    });

    // Expose a small API so other code can push toasts dynamically.
    window.adminToast = function (type, msg, title) {
        var stack = document.getElementById('toast-stack');
        if (!stack) {
            stack = document.createElement('div');
            stack.id = 'toast-stack';
            stack.className = 'toast-stack';
            document.body.appendChild(stack);
        }
        var icons = { success: 'fa-circle-check', error: 'fa-circle-exclamation', warning: 'fa-triangle-exclamation', info: 'fa-circle-info' };
        var titles = { success: 'Success', error: 'Error', warning: 'Warning', info: 'Info' };
        var ico = icons[type] || icons.info;
        var tit = title || titles[type] || 'Notice';
        var el = document.createElement('div');
        el.className = 'toast ' + type;
        el.setAttribute('role', 'status');
        el.innerHTML =
            '<span class="t-icon"><i class="fa-solid ' + ico + '"></i></span>' +
            '<div class="t-body"><div class="t-title">' + tit + '</div><div class="t-msg"></div></div>' +
            '<button type="button" class="t-close" aria-label="Dismiss">&times;</button>' +
            '<span class="t-progress"></span>';
        el.querySelector('.t-msg').textContent = msg;
        el.querySelector('.t-close').addEventListener('click', function () { dismissToast(el); });
        stack.appendChild(el);
        setTimeout(function () { dismissToast(el); }, 5000);
    };

    // ---- Sidebar rail: switch the panel to the clicked section ----
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.ap-rail__btn');
        if (!btn) return;
        var group = btn.getAttribute('data-group');
        document.querySelectorAll('.ap-rail__btn').forEach(function (b) {
            b.classList.toggle('active', b === btn);
        });
        document.querySelectorAll('.ap-panel__group').forEach(function (g) {
            g.hidden = g.getAttribute('data-group') !== group;
        });
    });

    // ---- User menu (top right) ----
    document.addEventListener('click', function (e) {
        var user = document.getElementById('ap-user');
        if (!user) return;
        var btn = user.querySelector('.ap-user__btn');
        if (e.target.closest('.ap-user__btn')) {
            var open = !user.classList.contains('open');
            user.classList.toggle('open', open);
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        } else if (!e.target.closest('.ap-user__menu')) {
            user.classList.remove('open');
            btn.setAttribute('aria-expanded', 'false');
        }
    });

    // ---- Quick search: jump to any admin page ----
    (function () {
        var input = document.getElementById('ap-search');
        var box   = document.getElementById('ap-search-results');
        if (!input || !box) return;
        var links = Array.prototype.slice.call(box.querySelectorAll('a'));

        function filter() {
            var q = input.value.trim().toLowerCase();
            var any = false;
            links.forEach(function (a) {
                var hit = q !== '' && a.getAttribute('data-label').indexOf(q) !== -1;
                a.hidden = !hit;
                if (hit) any = true;
            });
            box.hidden = !any;
        }
        input.addEventListener('input', filter);
        input.addEventListener('focus', filter);
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                var first = links.filter(function (a) { return !a.hidden; })[0];
                if (first) { e.preventDefault(); window.location = first.href; }
            } else if (e.key === 'Escape') {
                input.value = ''; filter(); input.blur();
            }
        });
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.ap-search')) box.hidden = true;
        });
        // "/" focuses search, like most admin tools.
        document.addEventListener('keydown', function (e) {
            if (e.key === '/' && !/input|textarea|select/i.test((document.activeElement || {}).tagName || '') &&
                !(document.activeElement && document.activeElement.isContentEditable)) {
                e.preventDefault(); input.focus();
            }
        });
    })();

    // ---- Mobile sidebar toggle (event delegation for robustness) ----
    function getSidebar()  { return document.getElementById('admin-sidebar');    }
    function getBackdrop() { return document.getElementById('sidebar-backdrop'); }
    function getToggle()   { return document.getElementById('sidebar-toggle');   }

    function openSidebar() {
        var s = getSidebar(), b = getBackdrop(), t = getToggle();
        if (s) s.classList.add('open');
        if (b) b.classList.add('open');
        if (t) t.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        var s = getSidebar(), b = getBackdrop(), t = getToggle();
        if (s) s.classList.remove('open');
        if (b) b.classList.remove('open');
        if (t) t.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
    }

    // Delegate clicks so handlers survive any DOM quirks (e.g. clicking the
    // inner <i> icon, late-loaded elements, browser-cached old scripts).
    document.addEventListener('click', function (e) {
        if (e.target.closest('#sidebar-toggle')) {
            e.preventDefault();
            var s = getSidebar();
            if (s && s.classList.contains('open')) closeSidebar();
            else openSidebar();
            return;
        }
        if (e.target.closest('#sidebar-backdrop')) {
            closeSidebar();
            return;
        }
        // Close when tapping a nav link on mobile
        var link = e.target.closest('#admin-sidebar .ap-panel a');
        if (link && window.innerWidth <= 992) {
            closeSidebar();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeSidebar();
    });
    window.addEventListener('resize', function () {
        if (window.innerWidth > 992) closeSidebar();
    });

    // ---- Image file preview with remove (supports multiple) ----
    function formatBytes(bytes) {
        if (!bytes && bytes !== 0) return '';
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function isImageInput(input) {
        if (!input || !input.matches || !input.matches('input[type="file"]')) return false;
        var accept = (input.getAttribute('accept') || '').toLowerCase();
        return accept.indexOf('image') !== -1 || accept === '';
    }

    function ensurePreviewShell(input) {
        if (input._previewShell && document.body.contains(input._previewShell)) return input._previewShell;
        var shell = document.createElement('div');
        shell.className = 'file-preview';
        shell.hidden = true;
        input.parentNode.insertBefore(shell, input.nextSibling);
        input._previewShell = shell;
        return shell;
    }

    // Rebuild the input's FileList minus a single file, using DataTransfer.
    function removeFileAt(input, index) {
        try {
            var dt = new DataTransfer();
            var files = input.files;
            for (var i = 0; i < files.length; i++) {
                if (i !== index) dt.items.add(files[i]);
            }
            input.files = dt.files;
            input.dispatchEvent(new Event('change', { bubbles: true }));
        } catch (err) {
            // Fallback: clear everything if DataTransfer isn't supported
            input.value = '';
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }

    function revokeShellUrls(shell) {
        shell.querySelectorAll('img.file-preview__img').forEach(function (img) {
            if (img.src && img.src.indexOf('blob:') === 0) URL.revokeObjectURL(img.src);
        });
    }

    function buildTile(input, file, index) {
        var tile = document.createElement('div');
        tile.className = 'file-preview__tile';
        tile.innerHTML =
            '<img class="file-preview__img" alt="Selected image preview">' +
            '<div class="file-preview__meta">' +
                '<div class="file-preview__name"></div>' +
                '<div class="file-preview__size"></div>' +
            '</div>' +
            '<button type="button" class="file-preview__remove" aria-label="Remove image" title="Remove">' +
                '<i class="fa-solid fa-xmark"></i>' +
            '</button>';
        var img = tile.querySelector('.file-preview__img');
        img.src = URL.createObjectURL(file);
        tile.querySelector('.file-preview__name').textContent = file.name;
        tile.querySelector('.file-preview__size').textContent = formatBytes(file.size);
        tile.querySelector('.file-preview__remove').addEventListener('click', function () {
            removeFileAt(input, index);
        });
        return tile;
    }

    function updatePreview(input) {
        if (!isImageInput(input)) return;
        var shell = ensurePreviewShell(input);

        // Revoke old blob URLs before tearing the shell down
        revokeShellUrls(shell);
        shell.innerHTML = '';

        var files = input.files || [];
        var imageFiles = [];
        for (var i = 0; i < files.length; i++) {
            if (files[i].type && files[i].type.indexOf('image/') === 0) {
                imageFiles.push({ file: files[i], index: i });
            }
        }

        if (imageFiles.length === 0) {
            shell.hidden = true;
            return;
        }

        shell.classList.toggle('file-preview--multi', imageFiles.length > 1);
        imageFiles.forEach(function (entry) {
            shell.appendChild(buildTile(input, entry.file, entry.index));
        });
        shell.hidden = false;
    }

    document.addEventListener('change', function (e) {
        if (e.target && e.target.matches && e.target.matches('input[type="file"]')) {
            updatePreview(e.target);
        }
    });

    // ---- Auto-slug from title ----
    document.querySelectorAll('[data-slug-source]').forEach(function (titleEl) {
        var slugEl = document.querySelector(titleEl.getAttribute('data-slug-source'));
        if (!slugEl) return;
        var userTouched = slugEl.value.trim().length > 0;
        slugEl.addEventListener('input', function () { userTouched = true; });
        titleEl.addEventListener('input', function () {
            if (userTouched) return;
            slugEl.value = titleEl.value
                .toLowerCase()
                .replace(/[^\w\s-]/g, '')
                .trim()
                .replace(/\s+/g, '-');
        });
    });
})();
