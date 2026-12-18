<?php $this->extend('_layout_public') ?>
<?= $this->section('content') ?>
    <div class="auth-card overflow-hidden p-0" style="max-width: 480px;">
        <img src="<?= assets_url('img/website/not-found.webp') ?>" alt="<?= esc(lang('Login.not-found.image-alt'), 'attr') ?>"
             class="d-block w-100 h-auto" width="800" height="800">
        <div class="p-4 p-sm-5 text-center">
            <p class="text-muted fw-bold mb-1">404</p>
            <h1 class="auth-title mb-3"><?= lang('Login.not-found.title') ?></h1>
            <p class="mb-4"><?= lang('Login.not-found.paragraph') ?></p>
            <?php if (!empty($message)): ?>
                <p class="small text-muted mb-4"><code><?= nl2br(esc($message)) ?></code></p>
            <?php endif; ?>
            <a href="<?= esc(base_url(), 'attr') ?>" class="auth-submit text-decoration-none"><i class="bi bi-arrow-left"></i> <?= lang('Login.not-found.home') ?></a>
        </div>
    </div>
<?php $this->endSection() ?>
