<?php $this->extend('_layout_public') ?>
<?= $this->section('content') ?>
    <div class="auth-card">
        <div class="auth-card-header">
            <h1 class="auth-title"><?= lang('Login.accept-invitation.title') ?></h1>
        </div>
        <?php if (isset($accepted)): ?>
            <div class="alert alert-success" role="status"><?= esc($accepted) ?></div>
            <a href="<?= base_url() ?>" class="auth-submit"><?= lang('Login.create-account.sign-in') ?> <i class="bi bi-arrow-right"></i></a>
        <?php elseif (isset($error)): ?>
            <div class="alert alert-warning" role="alert"><?= esc($error) ?></div>
            <?php if (! empty($signUp)): ?>
                <a href="<?= base_url('create-account?invitation=' . rawurlencode($token)) ?>" class="auth-submit"><?= lang('Login.create-account.submit-btn') ?> <i class="bi bi-arrow-right"></i></a>
            <?php endif ?>
        <?php else: ?>
            <p class="auth-subtitle">
                <?= esc(lang('Login.accept-invitation.invited', [$invitation['business_name'] ?? '', lang('BusinessClientLink.enum.client_role.' . ($invitation['client_role'] ?? 'E')), $invitation['email_address'] ?? ''])) ?>
            </p>
            <p class="auth-subtitle"><?= esc(lang('Login.accept-invitation.privacy', [$invitation['business_name'] ?? ''])) ?></p>
            <form class="auth-form" action="<?= base_url('accept-invitation') ?>" method="post">
                <input type="hidden" name="invitation" value="<?= esc($token, 'attr') ?>">
                <button type="submit" class="auth-submit"><?= lang('Login.accept-invitation.submit-btn') ?> <i class="bi bi-check-lg"></i></button>
            </form>
            <p class="auth-footer-text"><?= lang('Login.accept-invitation.ignore') ?></p>
        <?php endif ?>
    </div>
<?php $this->endSection() ?>
