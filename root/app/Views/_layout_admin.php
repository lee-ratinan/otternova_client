<!DOCTYPE html>
<html lang="<?= $locale ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? lang('System.page.' . $slug) ?> - <?= lang('System.site-title') ?></title>
    <meta name="description" content="<?= lang('System.header.meta-description') ?>">
    <meta name="robots" content="noindex, nofollow">
    <meta property="og:title" content="<?= lang('System.site-title') ?>">
    <meta property="og:description" content="<?= lang('System.header.meta-description') ?>">
    <!-- Favicons -->
    <link href="<?= assets_url('img/logo.webp') ?>" rel="icon">
    <link href="<?= assets_url('img/logo.webp') ?>" rel="apple-touch-icon">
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
    <link href="<?= assets_url('vendor/toastr/toastr.min.css') ?>" rel="stylesheet">
    <link href="<?= assets_url('vendor/DataTables3.1.5/datatables.min.css') ?>" rel="stylesheet">
    <!-- Template Main CSS File -->
    <style>
        :root {<?php foreach (listTypefaces($locale) as $key => $values) : ?><?= $key . ': ' . $values ?>;<?php endforeach; ?>}
        /* Long business names: cut to one line and end with "..." */
        .header-left, .header-logo { min-width: 0; }
        .header-logo-text { display: block; min-width: 0; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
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
<body class="lang-<?= $locale ?>">
<header class="header">
    <div class="header-inner">
        <div class="header-left">
            <button class="sidebar-toggle" title="Toggle Sidebar">
                <i class="bi bi-layout-sidebar-inset"></i>
            </button>
            <a href="<?= base_url('admin/dashboard') ?>" class="header-logo">
                <?php if (!currentBusinessName()) : ?>
                    <span class="header-logo-mark"><img src="<?= assets_url('img/logo.webp') ?>" alt="<?= lang('System.site-title') ?>" /></span>
                <?php endif; ?>
                <span class="header-logo-text">
                    <?php if (currentBusinessName()) : ?>
                        <?php
                        $businessNameForTruncate = currentBusinessName();
                        if (26 < strlen($businessNameForTruncate)) {
                            $businessNameForTruncate = substr($businessNameForTruncate, 0, 23) . '...';
                        }
                        echo $businessNameForTruncate;
                        ?>
                    <?php else: ?>
                        <?= '<span><img class="header-text-logo" src="' . assets_url('img/otternova-text-logo-white.webp') . '" alt="' . lang('System.site-title') . '"></span>' ?>
                    <?php endif; ?>
                </span>
            </a>
        </div>
        <div class="header-search">
            <form class="search-form" action="<?= base_url('admin/search') ?>" method="GET">
                <label for="any-search" class="d-none"><?= lang('System.header.search-anything') ?></label>
                <button type="submit"><i class="bi bi-search"></i></button>
                <input type="search" id="any-search" name="q" placeholder="<?= lang('System.header.search-anything') ?>" autocomplete="off" value="<?= esc($searchQuery ?? '', 'attr') ?>">
            </form>
        </div>
        <div class="header-right">
            <div class="header-actions-desktop">
                <button class="header-action theme-toggle" title="<?= lang('System.header.toggle-theme') ?>">
                    <i class="bi bi-moon icon-dark"></i>
                    <i class="bi bi-sun icon-light"></i>
                </button>
                <button class="header-action fullscreen-toggle" onclick="toggleFullscreen()" title="<?= lang('System.header.toggle-fullscreen') ?>">
                    <i class="bi bi-arrows-angle-expand icon-enter"></i>
                    <i class="bi bi-arrows-angle-contract icon-exit"></i>
                </button>
                <!-- MESSAGES: the unread count, filled by scripts/message_badge; see App\Controllers\Messages -->
                <a class="header-action fullscreen-toggle" href="<?= base_url('admin/messages') ?>" title="<?= lang('System.page.messages') ?>">
                    <i class="bi bi-chat-left-dots"></i>
                    <span class="badge d-none" data-message-badge>0</span>
                </a>
                <!-- NOTIFICATIONS: filled by assets/js/notification-center.js; see App\Controllers\Notifications -->
                <?php
                $notificationCenter = [
                    'layout' => 'client',
                    'poll'   => 60,
                    'urls'   => [
                        'latest'     => base_url('admin/notifications/latest'),
                        'list'       => base_url('admin/notifications/list'),
                        'open'       => base_url('admin/notifications/open'),
                        'readAll'    => base_url('admin/notifications/read-all'),
                        'delete'     => base_url('admin/notifications/delete'),
                        'deleteRead' => base_url('admin/notifications/delete-read'),
                    ],
                    'text'   => [
                        'unread'        => lang('Notifications.unread'),
                        'allCaughtUp'   => lang('Notifications.all-caught-up'),
                        'empty'         => lang('Notifications.empty'),
                        'loadFailed'    => lang('Notifications.load-failed'),
                        'delete'        => lang('Notifications.delete'),
                        'deleteConfirm' => lang('Notifications.delete-confirm'),
                    ],
                ];
                ?>
                <div class="header-action dropdown notification-dropdown" data-notification-center="<?= esc(json_encode($notificationCenter, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), 'attr') ?>">
                    <button class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" title="<?= lang('System.page.notifications') ?>">
                        <i class="bi bi-bell"></i>
                        <span class="badge d-none" data-notification-badge>0</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <div class="notification-header">
                            <h6 data-notification-count><?= lang('System.page.notifications') ?></h6>
                            <a href="#" class="notification-mark-read" data-notification-action="mark-all-read"
                               title="<?= lang('System.header.mark-all-read') ?>">
                                <i class="bi bi-check2-all"></i>
                            </a>
                        </div>
                        <div class="notification-list" data-notification-list></div>
                        <div class="notification-footer">
                            <a href="<?= base_url('admin/notifications') ?>"><?= lang('System.header.notifications-view-all') ?></a>
                        </div>
                    </div>
                </div>
                <div class="header-divider"></div>
                <div class="header-action dropdown user-dropdown">
                    <button class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="<?= esc(userAvatarUrl($user['avatar_path'] ?? null), 'attr') ?>" alt="<?= esc(userDisplayName($user), 'attr') ?>" class="avatar">
                        <span class="user-name"><?= esc(userDisplayName($user)) ?></span>
                        <i class="bi bi-chevron-down user-caret"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <div class="user-menu-card">
                            <span class="user-menu-avatar">
                                <img src="<?= esc(userAvatarUrl($user['avatar_path'] ?? null), 'attr') ?>" alt="<?= esc(userDisplayName($user), 'attr') ?>">
                            </span>
                            <span class="user-menu-name"><?= esc(userDisplayName($user)) ?></span>
                            <span class="user-menu-mail"><?= esc($user['email_address'] ?? '') ?></span>
                            <span class="user-menu-role"><?= esc(currentBusinessName()) ?? '<i class="bi bi-stars"></i>' ?></span>
                        </div>
                        <div class="user-menu-body">
                            <a class="dropdown-item" href="<?= base_url('admin/profile') ?>">
                                <span class="user-menu-item-icon"><i class="bi bi-person"></i></span>
                                <?= lang('System.page.profile') ?>
                                <i class="bi bi-caret-right user-menu-item-caret"></i>
                            </a>
                        </div>
                        <div class="user-menu-body">
                            <a class="dropdown-item" href="<?= base_url('admin/my-businesses') ?>">
                                <span class="user-menu-item-icon"><i class="bi bi-shop"></i></span>
                                <?= lang('System.page.my-businesses') ?>
                                <i class="bi bi-caret-right user-menu-item-caret"></i>
                            </a>
                        </div>
                        <div class="user-menu-footer">
                            <a href="<?= base_url('logout') ?>" class="user-menu-signout">
                                <i class="bi bi-box-arrow-right"></i> <?= lang('System.page.sign-out') ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Mobile Actions (visible only on mobile) -->
            <div class="header-actions-mobile">
                <button class="header-action search-toggle" title="Search">
                    <i class="bi bi-search"></i>
                </button>
                <button class="header-action mobile-menu-toggle" title="More">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>
            </div>
        </div>
    </div>
</header>
<!-- Mobile Search -->
<div class="mobile-search">
    <form class="search-form" action="<?= base_url('admin/search') ?>" method="GET">
        <label for="any-search-mobile" class="d-none"><?= lang('System.header.search-anything') ?></label>
        <input type="search" name="q" id="any-search-mobile" placeholder="<?= lang('System.header.search-anything') ?>" autocomplete="off" value="<?= esc($searchQuery ?? '', 'attr') ?>">
        <button type="submit"><i class="bi bi-search"></i></button>
    </form>
</div>
<!-- Mobile Header Menu -->
<div class="mobile-header-menu">
    <div class="mobile-header-menu-content">
        <button class="mobile-menu-item theme-toggle" title="<?= lang('System.header.toggle-theme') ?>">
            <i class="bi bi-moon icon-dark"></i>
            <i class="bi bi-sun icon-light"></i>
            <span class="mobile-menu-label"><?= lang('System.header.theme') ?></span>
        </button>
        <button class="mobile-menu-item fullscreen-toggle" onclick="toggleFullscreen()" title="<?= lang('System.header.toggle-fullscreen') ?>">
            <i class="bi bi-arrows-angle-expand icon-enter"></i>
            <i class="bi bi-arrows-angle-contract icon-exit"></i>
            <span class="mobile-menu-label"><?= lang('System.header.fullscreen') ?></span>
        </button>
        <a href="<?= base_url('admin/messages') ?>" class="mobile-menu-item">
            <i class="bi bi-chat-left-dots"></i>
            <span class="badge d-none" data-message-badge>0</span>
            <span class="mobile-menu-label"><?= lang('System.page.messages') ?></span>
        </a>
        <a href="<?= base_url('admin/notifications') ?>" class="mobile-menu-item">
            <i class="bi bi-bell"></i>
            <span class="badge">##</span>
            <span class="mobile-menu-label"><?= lang('System.page.notifications') ?></span>
        </a>
        <a href="<?= base_url('admin/profile') ?>" class="mobile-menu-item">
            <i class="bi bi-person"></i>
            <span class="mobile-menu-label"><?= lang('System.page.profile') ?></span>
        </a>
        <a href="<?= base_url('logout') ?>" class="mobile-menu-item mobile-menu-item-danger">
            <i class="bi bi-box-arrow-right"></i>
            <span class="mobile-menu-label"><?= lang('System.page.sign-out') ?></span>
        </a>
    </div>
</div>
<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-header">
        <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-logo">
            <?php if (!currentBusinessName()) : ?>
                <span class="sidebar-logo-mark"><img src="<?= assets_url('img/logo.webp') ?>" alt="<?= lang('System.site-title') ?>" /></span>
            <?php endif; ?>
            <span class="sidebar-logo-text">
                <?= $businessNameForTruncate ?? '<span><img class="header-text-logo" src="' . assets_url('img/otternova-text-logo-white.webp') . '" alt="' . lang('System.site-title') . '"></span>' ?>
            </span>
        </a>
        <button class="sidebar-close">
            <i class="bi bi-x"></i>
        </button>
    </div>
    <!-- Sidebar Navigation -->
    <nav class="sidebar-nav">
        <ul class="nav-menu">
            <!-- SHOW NAV MENU IF THERE IS BUSINESS -->
            <li class="nav-item">
                <a class="nav-link<?= ('dashboard' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/dashboard') ?>">
                    <span class="nav-icon"><i class="bi bi-speedometer2"></i></span>
                    <span class="nav-text"><?= lang('System.page.dashboard') ?></span>
                </a>
            </li>
            <?php if (isBusinessOwner()): ?>
                <li class="nav-item">
                    <a class="nav-link<?= ('progress' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/progress') ?>">
                        <span class="nav-icon"><i class="bi bi-list-check"></i></span>
                        <span class="nav-text"><?= lang('System.page.progress') ?></span>
                    </a>
                </li>
            <?php endif; ?>
            <!-- ALL STAFF CAN SEE -->
            <li class="nav-heading"><span><?= lang('System.page.sales') ?></span></li>
            <li class="nav-item">
                <a class="nav-link<?= ('sales' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/sales') ?>">
                    <span class="nav-icon"><i class="bi bi-receipt-cutoff"></i></span>
                    <span class="nav-text"><?= lang('System.page.sales') ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link<?= ('calendar' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/calendar') ?>">
                    <span class="nav-icon"><i class="bi bi-calendar-check"></i></span>
                    <span class="nav-text"><?= lang('System.page.calendar') ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link<?= ('customers' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/customers') ?>">
                    <span class="nav-icon"><i class="bi bi-person-lines-fill"></i></span>
                    <span class="nav-text"><?= lang('System.page.customers') ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link<?= ('messages' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/messages') ?>">
                    <span class="nav-icon"><i class="bi bi-chat-left-dots"></i></span>
                    <span class="nav-text"><?= lang('System.page.messages') ?></span>
                    <span class="nav-badge d-none" data-message-badge>0</span>
                </a>
            </li>
            <?php if (isBusinessOwner()): ?>
                <li class="nav-heading"><span><?= lang('System.page.finance') ?></span></li>
                <li class="nav-item">
                    <a class="nav-link<?= ('revenue-report' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/revenue-report') ?>">
                        <span class="nav-icon"><i class="bi bi-graph-up-arrow"></i></span>
                        <span class="nav-text"><?= lang('System.page.revenue-report') ?></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= ('salary-and-commission' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/salary-and-commission') ?>">
                        <span class="nav-icon"><i class="bi bi-cash-coin"></i></span>
                        <span class="nav-text"><?= lang('System.page.salary-and-commission') ?></span>
                    </a>
                </li>
            <?php endif; ?>
            <!-- ONLY BUSINESS OWNER and MANAGER -->
            <?php if (canManageBusiness()): ?>
                <li class="nav-heading"><span><?= lang('System.page.business') ?></span></li>
                <li class="nav-item has-submenu">
                    <a class="nav-link" href="#" aria-expanded="false">
                        <span class="nav-icon"><i class="bi bi-shop"></i></span>
                        <span class="nav-text"><?= lang('System.page.business') ?></span>
                        <i class="bi bi-chevron-right nav-arrow"></i>
                    </a>
                    <ul class="nav-submenu">
                        <li><a class="nav-link<?= ('business' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/business') ?>"><?= lang('System.page.business') ?></a></li>
                        <li><a class="nav-link<?= ('stores' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/business/stores') ?>"><?= lang('System.page.stores') ?></a></li>
                        <li><a class="nav-link<?= ('resource-types' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/business/resource-types') ?>"><?= lang('System.page.resource-types') ?></a></li>
                        <li><a class="nav-link<?= ('resources' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/business/resources') ?>"><?= lang('System.page.resources') ?></a></li>
                        <li><a class="nav-link<?= ('payment-methods' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/business/payment-methods') ?>"><?= lang('System.page.payment-methods') ?></a></li>
                        <li><a class="nav-link<?= ('shipping-methods' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/business/shipping-methods') ?>"><?= lang('System.page.shipping-methods') ?></a></li>
                        <li><a class="nav-link<?= ('discounts' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/business/discounts') ?>"><?= lang('System.page.discounts') ?></a></li>
                        <li><a class="nav-link<?= ('order-numbers' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/business/order-numbers') ?>"><?= lang('System.page.order-numbers') ?></a></li>
                        <li><a class="nav-link<?= ('commission' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/business/commission') ?>"><?= lang('System.page.commission') ?></a></li>
                        <li><a class="nav-link<?= ('social-media' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/business/social-media') ?>"><?= lang('System.page.social-media') ?></a></li>
                        <li><a class="nav-link<?= ('tags' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/business/tags') ?>"><?= lang('System.page.tags') ?></a></li>
                        <?php if (isBusinessOwner()): ?>
                            <li><a class="nav-link<?= ('plans' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/plans') ?>"><?= lang('System.page.plans') ?></a></li>
                        <?php endif ?>
                    </ul>
                </li>
                <li class="nav-item has-submenu">
                    <a class="nav-link" href="#" aria-expanded="false">
                        <span class="nav-icon"><i class="bi bi-globe"></i></span>
                        <span class="nav-text"><?= lang('System.page.website') ?></span>
                        <i class="bi bi-chevron-right nav-arrow"></i>
                    </a>
                    <ul class="nav-submenu">
                        <li><a class="nav-link<?= ('website' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/business/website') ?>"><?= lang('System.page.website') ?></a></li>
                        <li><a class="nav-link<?= ('webpages' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/business/webpages') ?>"><?= lang('System.page.webpages') ?></a></li>
                        <li><a class="nav-link<?= ('announcement' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/business/announcement') ?>"><?= lang('System.page.announcement') ?></a></li>
                    </ul>
                </li>
                <li class="nav-item has-submenu">
                    <a class="nav-link" href="#" aria-expanded="false">
                        <span class="nav-icon"><i class="bi bi-people"></i></span>
                        <span class="nav-text"><?= lang('System.page.employees') ?></span>
                        <i class="bi bi-chevron-right nav-arrow"></i>
                    </a>
                    <ul class="nav-submenu">
                        <?php if (isBusinessOwner()): ?>
                            <li><a class="nav-link<?= ('employees' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/employees') ?>"><?= lang('System.page.employees') ?></a></li>
                        <?php endif ?>
                        <li><a class="nav-link<?= ('staff' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/staff') ?>"><?= lang('System.page.staff') ?></a></li>
                        <li><a class="nav-link<?= ('staff-attributes' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/staff/attributes') ?>"><?= lang('System.page.staff-attributes') ?></a></li>
                        <li><a class="nav-link<?= ('public-profiles' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/public-profiles') ?>"><?= lang('System.page.public-profiles') ?></a></li>
                    </ul>
                </li>
                <li class="nav-item has-submenu ">
                    <a class="nav-link" href="#" aria-expanded="false">
                        <span class="nav-icon"><i class="bi bi-box"></i></span>
                        <span class="nav-text"><?= lang('System.page.products-and-services') ?></span>
                        <i class="bi bi-chevron-right nav-arrow"></i>
                    </a>
                    <ul class="nav-submenu ">
                        <li><a class="nav-link<?= ('artifacts' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/artifacts') ?>"><?= lang('System.page.artifacts') ?></a></li>
                        <li><a class="nav-link<?= ('sessions' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/sessions') ?>"><?= lang('System.page.sessions') ?></a></li>
                        <li><a class="nav-link<?= ('artifact-categories' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/artifacts/categories') ?>"><?= lang('System.page.artifact-categories') ?></a></li>
                        <li><a class="nav-link<?= ('artifact-attributes' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/artifacts/attributes') ?>"><?= lang('System.page.artifact-attributes') ?></a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= ('traffic' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/traffic') ?>">
                        <span class="nav-icon"><i class="bi bi-graph-up-arrow"></i></span>
                        <span class="nav-text"><?= lang('System.page.traffic') ?></span>
                    </a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link<?= ('public-profiles' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/public-profiles') ?>">
                        <span class="nav-icon"><i class="bi bi-people"></i></span>
                        <span class="nav-text"><?= lang('System.page.public-profiles') ?></span>
                    </a>
                </li>
            <?php endif ?>
            <li class="nav-item">
                <a class="nav-link<?= ('reviews' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/reviews') ?>">
                    <span class="nav-icon"><i class="bi bi-star"></i></span>
                    <span class="nav-text"><?= lang('System.page.reviews') ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link<?= ('support' == $slug ? ' active' : '') ?>" href="<?= base_url('admin/support') ?>">
                    <span class="nav-icon"><i class="bi bi-life-preserver"></i></span>
                    <span class="nav-text"><?= lang('System.page.support') ?></span>
                </a>
            </li>
        </ul>
    </nav>
    <!-- Sidebar Footer - User Card -->
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <a href="<?= base_url('admin/profile') ?>" class="sidebar-user-link">
                <span class="sidebar-user-avatar">
                    <img src="<?= esc(userAvatarUrl($user['avatar_path'] ?? null), 'attr') ?>" alt="<?= esc(userDisplayName($user), 'attr') ?>" />
                    <span class="sidebar-user-status"></span>
                </span>
                <span class="sidebar-user-info">
                    <span class="sidebar-user-name"><?= esc(userDisplayName($user)) ?></span>
                    <span class="sidebar-user-role"><?= esc(currentBusinessName() ?? '') ?></span>
                </span>
            </a>
            <div class="sidebar-user-actions">
                <a href="<?= base_url('logout') ?>" class="sidebar-user-action sidebar-user-logout" title="<?= lang('System.page.sign-out') ?>">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</aside>
<!-- Sidebar Overlay (Mobile) -->
<div class="sidebar-overlay"></div>
<!-- Main Content -->
<main class="main">
    <div class="main-content page-blank">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title"><?= $page_title ?? lang('System.page.' . $slug) ?></h1>
            <nav class="breadcrumb">
                <a href="<?= base_url('admin/dashboard') ?>" class="breadcrumb-item"><?= lang('System.page.dashboard') ?></a>
                <?php if ('dashboard' != $slug): ?>
                    <!-- if there are other pages in between, add them here: -->
                    <!-- the $breadcrumbs structure must be the URL => page title -->
                    <?php if (isset($breadcrumbs)) : ?>
                        <?php foreach ($breadcrumbs as $u => $t) : ?>
                            <span class="breadcrumb-item"><a class="ms-2" href="<?= $u ?>"><?= esc($t) ?></a></span>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <!-- if not dashboard, at least it needs its own page here: -->
                    <span class="breadcrumb-item active"><span class="ms-2"><?= $page_title ?? lang('System.page.' . $slug) ?></span></span>
                <?php endif; ?>
            </nav>
        </div>
        <?php // Otternova's announcements to the businesses, filled after the page loads ?>
        <?= view('partials/announcement_line') ?>
        <?php // Otternova's review and moderation of the session business, to its owners and managers (the business page shows it in full) ?>
        <?php if ('business' !== ($slug ?? '')): ?>
            <?= view('partials/moderation_strip') ?>
        <?php endif ?>
        <!-- PAGE CONTENTS GO HERE -->
        <?= $this->renderSection('content') ?>
    </div>
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-brand">
                <span class="footer-copyright">&copy; 2025-<?= date('Y') ?> <?= lang('System.site-title') ?></span>
            </div>
        </div>
    </footer>
</main>
<!-- Back to Top -->
<a href="#" class="back-to-top">
    <i class="bi bi-arrow-up"></i>
</a>
<!-- Ribbon -->
<?php $env = getenv('CI_ENVIRONMENT'); ?>
<?php if (in_array($env, ['beta', 'development'])): ?>
    <?php if ('development' == $env) { $env = 'dev'; } ?>
    <div class="corner-ribbon">
        <span><?= esc($env) ?></span>
    </div>
<?php endif; ?>
<!-- Vendor JS Files -->
<script src="<?= assets_url('vendor/jquery4.0.0/jquery-4.0.0.min.js') ?>"></script>
<script src="<?= assets_url('vendor/bootstrap5.3.8/js/bootstrap.bundle.min.js') ?>"></script>
<!-- DataTables (jQuery), for the Table Builder of generic_list.php -->
<script src="<?= assets_url('vendor/DataTables3.1.5/datatables.min.js') ?>"></script>
<script src="<?= assets_url('vendor/apexcharts/apexcharts.min.js') ?>"></script>
<script src="<?= assets_url('vendor/chart.js/chart.umd.js') ?>"></script>
<script src="<?= assets_url('vendor/echarts/echarts.min.js') ?>"></script>
<script src="<?= assets_url('vendor/tinymce/tinymce.min.js') ?>"></script>
<script src="<?= assets_url('vendor/toastr/toastr.min.js') ?>"></script>
<script src="<?= assets_url('vendor/sweetalert/sweetalert2.min.js') ?>"></script>
<!-- Template Main JS Files -->
<script src="<?= assets_url('themes/client/js/theme.js') ?>"></script>
<script src="<?= assets_url('themes/client/js/main.js') ?>"></script>
<script src="<?= assets_url('themes/client/js/local-time.js') ?>"></script>
<?= $this->include('partials/image_cropper') ?>
<!-- App Sidebar Toggle (for app pages with sidebars) -->
<script src="<?= assets_url('themes/client/js/apps-sidebar-toggle.js') ?>"></script>
<script src="<?= assets_url('themes/client/js/notification-center.js') ?>"></script>
<?php if (null !== currentBusinessSlug()): ?>
    <!-- The header search box's dropdown; see App\Controllers\Search -->
    <?= view('partials/search_suggest') ?>
    <!-- Unread messages: the badges of the Messages button and menu items -->
    <script><?= view('scripts/message_badge', ['url' => base_url('admin/messages/unread-count')]) ?></script>
<?php endif; ?>
<!-- Session expiry: sign out and go to the login page when the session runs out -->
<script><?= view('scripts/session_expiry') ?></script>
<script><?= view('scripts/announcement_line', ['url' => base_url('admin/announcements')]) ?></script>
</body>
</html>