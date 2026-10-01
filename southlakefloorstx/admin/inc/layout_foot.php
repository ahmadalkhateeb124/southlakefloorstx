        </div>
        <footer class="ap-footer">
            <span>&copy; <?= date('Y') ?> Southlake Floors TX &middot; <b>Texas Flooring CMS</b></span>
            <a href="<?= e($base_url) ?>" target="_blank" rel="noopener">southlakefloors.com</a>
        </footer>
    </main>
</div>
<?php $__jsV = @filemtime(__DIR__ . '/../assets/js/admin.js') ?: time(); ?>
<script src="<?= e($admin_url) ?>assets/js/admin.js?v=<?= (int)$__jsV ?>"></script>
<?php if (is_logged_in()): ?>
<script>
/* Admin PWA: register service worker + show "Install App" button when available. */
(function () {
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker
                .register('<?= e($admin_url) ?>sw.js', { scope: '<?= e(parse_url($admin_url, PHP_URL_PATH)) ?>' })
                .catch(function () { /* silent — SW is a nice-to-have */ });
        });
    }

    var deferred = null;
    var btn = document.getElementById('admin-install-btn');

    window.addEventListener('beforeinstallprompt', function (e) {
        e.preventDefault();
        deferred = e;
        if (btn) btn.hidden = false;
    });

    if (btn) {
        btn.addEventListener('click', function () {
            if (!deferred) return;
            deferred.prompt();
            deferred.userChoice.finally(function () {
                deferred = null;
                btn.hidden = true;
            });
        });
    }

    window.addEventListener('appinstalled', function () {
        if (btn) btn.hidden = true;
        deferred = null;
    });

    /* Hide button once running as an installed PWA */
    if (window.matchMedia('(display-mode: standalone)').matches && btn) {
        btn.hidden = true;
    }
})();
</script>
<?php endif; ?>
<?php if (!empty($include_tinymce)): ?>
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
    selector: 'textarea.rich',
    license_key: 'gpl',
    height: 420,
    menubar: false,
    plugins: 'link lists image code table autolink wordcount',
    toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link image | table | alignleft aligncenter alignright | code',
    content_style: "body{font-family:Inter,sans-serif;font-size:14px;}",
    branding: false,
});
</script>
<?php endif; ?>
</body>
</html>
