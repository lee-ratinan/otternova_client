<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// the pages before sign-in: an under construction page instead while STATUS_LIVE is 0; see App\Filters\LiveFilter
$routes->group('', ['filter' => 'live'], static function ($routes) {
    $routes->get('/', 'Home::index');
    $routes->post('/login', 'Home::login');
    $routes->post('/verify-otp', 'Home::verifyOtp');
    $routes->post('/change-password', 'Home::changePassword');
    $routes->get('/create-account', 'Home::createAccount');
    $routes->post('/create-account', 'Home::submitCreateAccount');
    $routes->get('/activate-account', 'Home::activateAccount');
    // a business owner's invitation to someone who has an account: they join only by accepting it here
    $routes->get('/accept-invitation', 'Home::acceptInvitation');
    $routes->post('/accept-invitation', 'Home::submitAcceptInvitation');
    $routes->get('/forgot-password', 'Home::forgotPassword');
    $routes->post('/forgot-password', 'Home::submitForgotPassword');
    $routes->get('/reset-password', 'Home::resetPassword');
    $routes->post('/reset-password', 'Home::submitResetPassword');
});
$routes->get('/logout', 'Home::logout');

$routes->group('admin', ['filter' => 'auth'], static function($routes) {
    // the widgets of the client's role in the session business, each loaded on its own; see App\Controllers\Dashboard
    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');
    $routes->post('dashboard/widget/(:segment)', 'Dashboard::widget/$1');
    // the Terms of Service and Privacy Policy versions still to accept; the auth filter holds the client here until
    // they are; see App\Controllers\Legal
    $routes->get('legal/accept', 'Legal::index');
    $routes->post('legal/accept', 'Legal::accept');
    // the setup guide of the session business, each step checked on its own: its owners only; see App\Controllers\Progress
    $routes->group('progress', ['filter' => 'manager:owner'], static function ($routes) {
        $routes->get('/', 'Progress::index');
        $routes->post('check/(:segment)', 'Progress::check/$1');
    });
    $routes->get('create-business', 'Admin::createBusiness');
    $routes->post('create-business', 'Admin::createBusinessPost');
    $routes->get('profile', 'Admin::profile');
    $routes->post('profile/save', 'Admin::profileEditPost');
    $routes->post('profile/password', 'Admin::profilePasswordPost');
    // the sizes the image cropper makes (themes/client/js/image-cropper.js), from v1/client/image-sizes
    $routes->get('image-sizes', 'Admin::imageSizes');
    $routes->post('image-upload', 'Admin::imageUpload');
    $routes->post('image-delete', 'Admin::imageDelete');
    $routes->get('my-businesses', 'Admin::myBusinesses');
    $routes->post('my-businesses/data', 'Admin::myBusinessesData');
    $routes->post('my-businesses/make-default', 'Admin::myBusinessesMakeDefault');
    $routes->post('my-businesses/switch', 'Admin::myBusinessesSwitch');
    // the public profiles of the people of the session business: anyone active in it
    $routes->get('public-profiles', 'Employees::publicProfiles');
    $routes->get('public-profile/(:any)', 'Employees::publicProfile/$1');
    // the session business and its stores: its owners and managers only (see BusinessManagerFilter)
    $routes->group('business', ['filter' => 'manager'], static function ($routes) {
        $routes->get('/', 'Admin::business');
        $routes->post('save', 'Admin::businessEditPost');
        $routes->post('open', 'Admin::businessOpenPost'); // on OtterNovaMart or not: owners only, see Admin::businessOpenPost()
        $routes->get('stores', 'Admin::stores');
        $routes->post('stores/data', 'Admin::storesData');
        $routes->get('stores/create', 'Admin::storeForm');
        $routes->get('stores/edit/(:segment)', 'Admin::storeForm/$1');
        $routes->post('stores/save', 'Admin::storeSavePost');
        // a store's opening hours; see App\Controllers\StoreHours
        $routes->get('stores/hours/(:segment)', 'StoreHours::index/$1');
        $routes->post('stores/hours/save', 'StoreHours::save');
        $routes->post('stores/hours/exception-save', 'StoreHours::exceptionSave');
        $routes->post('stores/hours/exception-delete', 'StoreHours::exceptionDelete');
        // the kinds of resource the services need, and the real ones at each store; see App\Controllers\Resources
        $routes->get('resource-types', 'Resources::types');
        $routes->post('resource-types/data', 'Resources::typesData');
        $routes->get('resource-types/create', 'Resources::typeForm');
        $routes->get('resource-types/edit/(:segment)', 'Resources::typeForm/$1');
        $routes->post('resource-types/save', 'Resources::typeSave');
        $routes->get('resources', 'Resources::index');
        $routes->post('resources/data', 'Resources::data');
        $routes->get('resources/create', 'Resources::form');
        $routes->get('resources/edit/(:segment)', 'Resources::form/$1');
        $routes->post('resources/save', 'Resources::save');
        // how the business's customers can pay it, at every store or at one; see App\Controllers\PaymentMethods
        $routes->get('payment-methods', 'PaymentMethods::index');
        $routes->post('payment-methods/data', 'PaymentMethods::data');
        $routes->get('payment-methods/create', 'PaymentMethods::form');
        $routes->get('payment-methods/edit/(:segment)', 'PaymentMethods::form/$1');
        $routes->post('payment-methods/save', 'PaymentMethods::save');
        // how the business's customers can get its products and what that costs; see App\Controllers\ShippingMethods
        $routes->get('shipping-methods', 'ShippingMethods::index');
        $routes->post('shipping-methods/data', 'ShippingMethods::data');
        $routes->get('shipping-methods/create', 'ShippingMethods::form');
        $routes->get('shipping-methods/edit/(:segment)', 'ShippingMethods::form/$1');
        $routes->post('shipping-methods/save', 'ShippingMethods::save');
        // the discount codes the business's customers can use on the mart; see App\Controllers\Discounts
        $routes->get('discounts', 'Discounts::index');
        $routes->post('discounts/data', 'Discounts::data');
        $routes->get('discounts/create', 'Discounts::form');
        $routes->get('discounts/edit/(:segment)', 'Discounts::form/$1');
        $routes->post('discounts/save', 'Discounts::save');
        // how the business's web pages look; see App\Controllers\Website
        $routes->get('website', 'Website::index');
        $routes->post('website/save', 'Website::save');
        $routes->post('website/logo-upload', 'Website::logoUpload');
        $routes->post('website/logo-delete', 'Website::logoDelete');
        // the announcement (a line and/or a popup image) on the business's mart pages; see App\Controllers\Promotion
        $routes->get('announcement', 'Promotion::index');
        $routes->post('announcement/save', 'Promotion::save');
        $routes->post('announcement/image-upload', 'Promotion::imageUpload');
        $routes->post('announcement/image-delete', 'Promotion::imageDelete');
        $routes->post('announcement/delete', 'Promotion::delete');
        // the pages the business designs itself, their sections and pictures; see App\Controllers\Webpages
        $routes->get('webpages', 'Webpages::index');
        $routes->get('webpages/edit/(:segment)', 'Webpages::edit/$1');
        $routes->post('webpages/create', 'Webpages::create');
        $routes->post('webpages/save', 'Webpages::save');
        $routes->post('webpages/delete', 'Webpages::delete');
        $routes->post('webpages/reorder', 'Webpages::reorder');
        $routes->post('webpages/preview', 'Webpages::preview');
        $routes->post('webpages/section-save', 'Webpages::sectionSave');
        $routes->post('webpages/section-delete', 'Webpages::sectionDelete');
        // the AI rewrites every text of the page; see App\Controllers\Webpages::refineTexts
        $routes->post('webpages/refine-texts', 'Webpages::refineTexts');
        $routes->post('webpages/image-upload', 'Webpages::imageUpload');
        $routes->post('webpages/image-delete', 'Webpages::imageDelete');
        // how the business pays commission; see App\Controllers\Staff
        $routes->get('commission', 'Staff::commission');
        $routes->post('commission/save', 'Staff::commissionSave');
        // how the business's order numbers look; see App\Controllers\OrderNumbers
        $routes->get('order-numbers', 'OrderNumbers::index');
        $routes->post('order-numbers/save', 'OrderNumbers::save');
        // the business's social media accounts; see App\Controllers\SocialMedia
        $routes->get('social-media', 'SocialMedia::index');
        $routes->post('social-media/save', 'SocialMedia::save');
        // the tags people search the business by; see App\Controllers\Tags
        $routes->get('tags', 'Tags::index');
        $routes->post('tags/save', 'Tags::save');
        $routes->post('tags/suggest', 'Tags::suggest');
    });
    // where the people of the session business work and what they are paid: its owners and managers, as the API allows
    $routes->group('staff', ['filter' => 'manager'], static function ($routes) {
        $routes->get('/', 'Staff::index');
        $routes->post('data', 'Staff::data');
        $routes->get('edit/(:segment)', 'Staff::form/$1');
        $routes->post('stores/save', 'Staff::saveStores');
        $routes->post('services/save', 'Staff::saveServices');
        $routes->post('salary/add', 'Staff::addSalary');
        $routes->post('salary/edit', 'Staff::editSalary');
        $routes->get('hours/(:segment)', 'Staff::hours/$1');
        $routes->post('hours/save', 'Staff::hoursSave');
        $routes->post('hours/exception-save', 'Staff::hoursExceptionSave');
        $routes->post('hours/exception-delete', 'Staff::hoursExceptionDelete');
        // what the business records about its people; see App\Controllers\StaffAttributes
        $routes->get('attributes', 'StaffAttributes::index');
        $routes->post('attributes/data', 'StaffAttributes::data');
        $routes->get('attributes/create', 'StaffAttributes::form');
        $routes->get('attributes/edit/(:segment)', 'StaffAttributes::form/$1');
        $routes->post('attributes/save', 'StaffAttributes::save');
        $routes->post('attributes/delete', 'StaffAttributes::delete');
        // one person's languages, details and restrictions; see App\Controllers\StaffProfiles
        $routes->get('profile/(:segment)', 'StaffProfiles::form/$1');
        $routes->post('profile/languages-save', 'StaffProfiles::saveLanguages');
        $routes->post('profile/details-save', 'StaffProfiles::saveDetails');
        $routes->post('profile/restrictions-save', 'StaffProfiles::saveRestrictions');
        $routes->post('profile/visibility-save', 'StaffProfiles::saveVisibility');
    });
    // the session business's subscription: its owners only, as the API allows
    $routes->group('plans', ['filter' => 'manager:owner'], static function ($routes) {
        $routes->get('/', 'Plans::index');
        $routes->post('discounts', 'Plans::discounts');
        $routes->post('subscribe', 'Plans::subscribe');
        $routes->post('apply-discount', 'Plans::applyDiscount');
        $routes->post('pay', 'Plans::pay');
        $routes->post('cancel', 'Plans::cancel');
        $routes->post('resume', 'Plans::resume');
        $routes->post('change', 'Plans::change');
        $routes->post('withholding', 'Plans::withholding');
        $routes->post('withholding/withdraw', 'Plans::withdrawWithholding');
        $routes->post('certificate', 'Plans::certificate');
        $routes->get('document/(invoice|receipt)/(:segment)', 'Plans::document/$1/$2');
    });
    // the people of the session business and their accounts: its owners only, as the API allows
    $routes->group('employees', ['filter' => 'manager:owner'], static function ($routes) {
        $routes->get('/', 'Employees::index');
        $routes->post('data', 'Employees::data');
        $routes->get('create', 'Employees::create');
        $routes->get('edit/(:segment)', 'Employees::form/$1');
        $routes->post('save', 'Employees::save');
        $routes->post('terminate', 'Employees::terminate');
        $routes->post('rehire', 'Employees::rehire');
        $routes->post('find', 'Employees::find');
        $routes->post('add', 'Employees::add');
        $routes->post('invite', 'Employees::invite');
    });
    // the sessions of the session business's group services: its owners and managers only (see BusinessManagerFilter)
    $routes->group('sessions', ['filter' => 'manager'], static function ($routes) {
        $routes->get('/', 'ServiceSessions::index');
        $routes->post('data', 'ServiceSessions::data');
        $routes->get('create', 'ServiceSessions::form');
        $routes->get('edit/(:segment)', 'ServiceSessions::form/$1');
        $routes->post('save', 'ServiceSessions::save');
        $routes->post('options', 'ServiceSessions::options');
    });
    // the products and services of the session business: its owners and managers only (see BusinessManagerFilter)
    $routes->group('artifacts', ['filter' => 'manager'], static function ($routes) {
        $routes->get('/', 'Artifacts::index');
        $routes->post('data', 'Artifacts::data');
        $routes->get('create', 'Artifacts::form');
        $routes->get('edit/(:segment)', 'Artifacts::form/$1');
        $routes->post('save', 'Artifacts::save');
        $routes->post('image-upload', 'Artifacts::imageUpload');
        $routes->post('image-delete', 'Artifacts::imageDelete');
        $routes->post('image-reorder', 'Artifacts::imageReorder');
        // the AI rewrites the description in the website's languages; see App\Controllers\Artifacts::refineDescription
        $routes->post('refine-description', 'Artifacts::refineDescription');
        // the resources a service needs; see App\Controllers\Resources
        $routes->post('resources/save', 'Resources::saveNeeds');
        // what the products and services are grouped by, and what their variants differ by
        $routes->get('categories', 'ArtifactCategories::index');
        $routes->post('categories/data', 'ArtifactCategories::data');
        $routes->get('categories/create', 'ArtifactCategories::form');
        $routes->get('categories/edit/(:segment)', 'ArtifactCategories::form/$1');
        $routes->post('categories/save', 'ArtifactCategories::save');
        $routes->get('attributes', 'ArtifactAttributes::index');
        $routes->post('attributes/data', 'ArtifactAttributes::data');
        $routes->get('attributes/create', 'ArtifactAttributes::form');
        $routes->get('attributes/edit/(:segment)', 'ArtifactAttributes::form/$1');
        $routes->post('attributes/save', 'ArtifactAttributes::save');
    });
    // who visited the session business's marketplace pages, and how many ordered: its owners and managers only,
    // as the API allows; see App\Controllers\Traffic
    $routes->group('traffic', ['filter' => 'manager'], static function ($routes) {
        $routes->get('/', 'Traffic::index');
        $routes->post('data/(overview|breakdown|visits)', 'Traffic::data/$1');
    });
    // the orders of the session business, their statuses, payments and refunds: anyone working in it, as the API
    // allows (refunds its owners and managers only); see App\Controllers\Sales
    $routes->get('sales', 'Sales::index');
    $routes->post('sales/data', 'Sales::data');
    $routes->get('sales/new', 'Sales::newOrder');
    $routes->post('sales/counter/(stores|catalog|slots|sessions|quote|order)', 'Sales::counter/$1');
    $routes->get('sales/order/(:segment)', 'Sales::order/$1');
    $routes->post('sales/order/status', 'Sales::saveStatus');
    $routes->post('sales/order/payment', 'Sales::createPayment');
    $routes->post('sales/order/payment/settle', 'Sales::settlePayment');
    $routes->post('sales/order/reschedule-slots', 'Sales::rescheduleSlots');
    $routes->post('sales/order/reschedule', 'Sales::reschedule');
    $routes->post('sales/order/cancel', 'Sales::cancel');
    $routes->get('sales/payment-slip/(:segment)', 'Sales::paymentSlip/$1');
    $routes->get('sales/receipt/(:segment)', 'Sales::receipt/$1');
    $routes->post('sales/order/no-show', 'Sales::noShow');
    $routes->post('sales/order/refund-close', 'Sales::closeRefund');
    // what the session business has booked on a day, and one session of it: anyone working in it; see App\Controllers\Calendar
    $routes->get('calendar', 'Calendar::index');
    $routes->get('calendar/session/(:segment)', 'Calendar::session/$1');
    $routes->get('revenue-report', 'RevenueReport::index');
    $routes->get('revenue-report/export', 'RevenueReport::export');
    $routes->get('salary-and-commission', 'SalaryAndCommission::index');
    $routes->get('salary-and-commission/export', 'SalaryAndCommission::export');
    $routes->get('salary-and-commission/(:segment)', 'SalaryAndCommission::person/$1');
    // the customers of the session business, read only, and the notes about them: anyone working in it, as the API
    // allows (a note deleted by its writer or an owner or manager); see App\Controllers\Customers
    $routes->get('customers', 'Customers::index');
    $routes->post('customers/data', 'Customers::data');
    $routes->get('customers/view/(:segment)', 'Customers::customer/$1');
    $routes->post('customers/note/add', 'Customers::addNote');
    $routes->post('customers/note/delete', 'Customers::deleteNote');
    // the reviews of the session business's products and services: anyone working in it, as the API allows
    $routes->get('reviews', 'Reviews::index');
    $routes->post('reviews/data', 'Reviews::data');
    $routes->post('reviews/approve', 'Reviews::approve');
    $routes->post('reviews/hide', 'Reviews::hide');
    // Otternova's announcements shown now, for the line at the top of every page; see App\Controllers\Announcements
    $routes->get('announcements', 'Announcements::live');
    // the signed-in client's notifications, by public_id; see App\Controllers\Notifications
    $routes->get('notifications', 'Notifications::index');
    $routes->post('notifications/latest', 'Notifications::latest');
    $routes->post('notifications/list', 'Notifications::list');
    $routes->get('notifications/open/(:segment)', 'Notifications::open/$1');
    $routes->post('notifications/read-all', 'Notifications::readAll');
    $routes->post('notifications/delete', 'Notifications::delete');
    $routes->post('notifications/delete-read', 'Notifications::deleteRead');
    // the messages customers send the session business from its contact form on the mart: anyone working in it,
    // and the unread count of the header's and sidebar's badges; see App\Controllers\Messages
    $routes->get('messages', 'Messages::index');
    $routes->post('messages/data', 'Messages::data');
    $routes->post('messages/unread-count', 'Messages::unreadCount');
    $routes->get('messages/view/(:segment)', 'Messages::message/$1');
    $routes->post('messages/status', 'Messages::status');
    $routes->post('messages/comment/add', 'Messages::addComment');
    $routes->post('messages/comment/delete', 'Messages::deleteComment');
    // the session business's support tickets to Otternova: anyone working in it; see App\Controllers\Support
    $routes->get('support', 'Support::index');
    $routes->post('support/data', 'Support::data');
    $routes->get('support/create', 'Support::create');
    $routes->post('support/create', 'Support::store');
    $routes->get('support/view/(:segment)', 'Support::ticket/$1');
    $routes->post('support/reply', 'Support::reply');
    $routes->post('support/resolve', 'Support::resolve');

    // the search box at the top of every page: its dropdown (JSON) and the full results page; what each type shows
    // is decided by the client's role, as the API allows; see App\Controllers\Search
    $routes->get('search', 'Search::index');
    $routes->get('search/suggest', 'Search::suggest');

    // JSON lookups for the pages' scripts; see App\Controllers\ApiList
    $routes->post('api/telephone-format-e164', 'ApiList::telephoneFormatE164');
    $routes->match(['GET', 'POST'], 'api/subdivisions', 'ApiList::subdivisions');
    $routes->match(['GET', 'POST'], 'api/currencies', 'ApiList::currencies');
    $routes->match(['GET', 'POST'], 'api/generate-slug', 'ApiList::generateSlug');
});