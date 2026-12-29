<?php $this->extend('_layout_public') ?>
<?= $this->section('content') ?>
    <div class="auth-card overflow-hidden p-0" style="max-width: 640px;">
        <img src="<?= assets_url('img/website/coming-soon.webp') ?>" alt="<?= esc(lang('Login.coming-soon.image-alt'), 'attr') ?>"
             class="d-block w-100 h-auto" width="1200" height="800">
        <div class="p-4 p-sm-5 text-center">
            <h1 class="auth-title mb-3"><?= lang('Login.coming-soon.title') ?></h1>
            <p><?= lang('Login.coming-soon.paragraph') ?></p>
            <p class="mb-4"><?= lang('Login.coming-soon.thank-you') ?></p>
            <a href="<?= esc(getenv('LINK_WWW'), 'attr') ?>" class="auth-submit text-decoration-none"><?= lang('Login.coming-soon.website') ?> <i class="bi bi-arrow-right"></i></a>
            <a href="<?= esc(rtrim((string) getenv('LINK_WWW'), '/') . '/notify-me', 'attr') ?>" class="auth-submit text-decoration-none mt-3"><?= lang('Login.coming-soon.notify-me') ?> <i class="bi bi-bell"></i></a>
        </div>
    </div>
<?php $this->endSection() ?>
