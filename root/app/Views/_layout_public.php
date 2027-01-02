<?php
// the language dropdown: only on the pages before sign-in, and not on the answer to a form post, which cannot be reloaded
$showLanguages = in_array($slug, ['login', 'create-account', 'accept-invitation', 'forgot-password', 'reset-password'], true)
    && service('request')->is('get') && ! hasActiveSession();
?>
<!DOCTYPE html>
<html lang="<?= $locale ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= lang('System.page.' . $slug) ?> - <?= lang('System.site-title') ?></title>
    <meta name="description" content="<?= lang('System.header.meta-description') ?>">
    <meta name="robots" content="noindex, nofollow">
    <meta property="og:title" content="<?= lang('System.site-title') ?>">
    <meta property="og:description" content="<?= lang('System.header.meta-description') ?>">
    <!-- Favicons -->
    <link href="<?= assets_url('img/logo/logo.webp') ?>" rel="icon">
    <link href="<?= assets_url('img/logo/logo.webp') ?>" rel="apple-touch-icon">
    <!-- Google Fonts - Plus Jakarta Sans (body) + Outfit (headings) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php if ('th' == $locale): ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wdth,wght@87.5,400..700&family=Sarabun:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <?php elseif ('ja' == $locale): ?>
        <link href="https://fonts.googleapis.com/css2?family=M+PLUS+Rounded+1c:wght@400;700&family=Noto+Serif+JP:wght@400..700&display=swap" rel="stylesheet">
    <?php elseif ('ko' == $locale): ?>
        <link href="https://fonts.googleapis.com/css2?family=Chiron+GoRound+TC:wght@400..700&family=Noto+Serif+KR:wght@400..700&display=swap" rel="stylesheet">
    <?php elseif ('zh-TW' == $locale): ?>
        <link href="https://fonts.googleapis.com/css2?family=Chiron+GoRound+TC:wght@400..700&family=Noto+Serif+TC:wght@400..700&display=swap" rel="stylesheet">
    <?php elseif ('zh-SG' == $locale): ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+SC:wght@400..700&family=Noto+Serif+SC:wght@400..700&display=swap" rel="stylesheet">
    <?php else: ?>
        <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400..700&family=Raleway:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <?php endif; ?>
    <!-- Vendor CSS Files -->
    <link href="<?= assets_url('vendor/bootstrap5.3.8/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= assets_url('vendor/bootstrap-icons1.13.1/bootstrap-icons.css') ?>" rel="stylesheet">
    <!-- Template Main CSS File -->
    <style>
        :root {<?php foreach (listTypefaces($locale) as $key => $values) : ?><?= $key . ': ' . $values ?>;<?php endforeach; ?>}
    </style>
    <link href="<?= assets_url('themes/client/css/main.css') ?>" rel="stylesheet">
    <!-- =======================================================
      * Template Name: TrendyAdmin - Bootstrap Admin Template
      * Template URL: https://bootstrapmade.com/trendy-admin-bootstrap-dashboard-template/
      * Updated: Jul 29 2026 with Bootstrap v5.3.8
      * Author: BootstrapMade.com
      * License: https://bootstrapmade.com/license/
      ======================================================== -->
</head>
<body class="index-page lang-<?= $locale ?>">
<div class="auth-layout auth-split">
    <!-- Brand Panel (desktop only) -->
    <aside class="auth-panel">
        <span class="auth-panel-logo">
            <span class="auth-logo-mark">
                <img src="<?= assets_url('img/logo/?locale=' . rawurlencode($locale)) ?>" alt="<?= lang('System.site-title') ?>">
            </span>
            <span><img class="text-logo" src="<?= assets_url('img/otternova-text-logo-white.webp') ?>" alt="<?= lang('System.site-title') ?>"></span>
        </span>
        <div class="auth-panel-body">
            <h2 class="auth-panel-title"><?= lang('Login.auth-panel.title') ?></h2>
            <p class="auth-panel-text"><?= lang('Login.auth-panel.paragraph') ?></p>
            <ul class="auth-panel-list">
                <li><i class="bi bi-check-circle"></i> <?= lang('Login.auth-panel.item-1') ?></li>
                <li><i class="bi bi-check-circle"></i> <?= lang('Login.auth-panel.item-2') ?></li>
                <li><i class="bi bi-check-circle"></i> <?= lang('Login.auth-panel.item-3') ?></li>
            </ul>
        </div>
        <div class="auth-panel-footer">&nbsp;</div>
    </aside>
    <!-- Content Side -->
    <div class="auth-content">
        <?php if ($showLanguages): ?>
            <div class="d-flex align-items-center gap-2 align-self-end">
                <i class="bi bi-translate" aria-hidden="true"></i>
                <?php // autocomplete off: a reload must show the page's language, not the browser's memory of the field ?>
                <select class="form-select form-select-sm w-auto" id="public-language" autocomplete="off"
                        aria-label="<?= esc(lang('ClientMaster.fields.preferred_language'), 'attr') ?>">
                    <?php foreach (listSupportedLanguages() as $code => $name): ?>
                        <option value="<?= esc($code, 'attr') ?>" lang="<?= esc($code, 'attr') ?>"<?= $code === $locale ? ' selected' : '' ?>><?= esc($name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
        <a href="<?= base_url() ?>" class="auth-logo">
            <span class="auth-logo-mark">
                <img src="<?= assets_url('img/logo/?locale=' . rawurlencode($locale)) ?>" alt="<?= lang('System.site-title') ?>">
            </span>
            <span><img class="text-logo" src="<?= assets_url('img/otternova-text-logo-black.webp') ?>" alt="<?= lang('System.site-title') ?>"></span>
        </a>
        <div class="auth-content-inner">
            <?= $this->renderSection('content') ?>
        </div>
        <!-- Footer -->
        <footer class="auth-footer">
            <div class="footer-copyright">
                &copy; 2025-<?= date('Y') ?> <a href="<?= getenv('LINK_WWW') ?>"><?= lang('System.site-title') ?></a> <?= lang('System.footer.copyright') ?>
            </div>
            <div class="footer-links">
                <a href="<?= getenv('LINK_WWW') ?>/privacy-policy"><?= lang('System.footer.privacy-policy') ?></a>
                <a href="<?= getenv('LINK_WWW') ?>/terms-of-service"><?= lang('System.footer.terms') ?></a>
                <a href="<?= getenv('LINK_WWW') ?>/contact"><?= lang('System.footer.help') ?></a>
            </div>
        </footer>
    </div>
</div>
<!-- Ribbon -->
<?php $env = getenv('CI_ENVIRONMENT'); ?>
<?php if (in_array($env, ['beta', 'development'])): ?>
    <?php if ('development' == $env) { $env = 'dev'; } ?>
    <div class="corner-ribbon">
        <span><?= esc($env) ?></span>
    </div>
<?php endif; ?>
<!-- Vendor JS Files -->
<script src="<?= assets_url('vendor/bootstrap5.3.8/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= assets_url('themes/client/js/main.js') ?>"></script>
<script src="<?= assets_url('themes/client/js/local-time.js') ?>"></script>
<?php if ($showLanguages): ?>
<script>
// kept for a year in the cookie read by BaseController::applyPreferredLanguage(); the reload keeps the link's token
document.getElementById('public-language').addEventListener('change', function () {
  document.cookie = 'client_language=' + encodeURIComponent(this.value) + '; path=/; max-age=31536000; samesite=lax'
    + (window.location.protocol === 'https:' ? '; secure' : '');
  window.location.reload();
});
</script>
<?php endif; ?>
<?= $this->renderSection('script') ?>
</body>
</html>