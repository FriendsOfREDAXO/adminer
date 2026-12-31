<?php
if (true === rex::getProperty('live_mode',false))
    {
    return; 
    }
// Handle adminer calls with missing page parameter
if (rex::isBackend() && rex::getUser() && rex::getUser()->isAdmin() && isset($_GET['username']) && isset($_GET['db'])) {
    $page = rex_be_controller::getCurrentPage();
    if (!$page || $page === (string) (int) $page || $page === 'last') {
        rex_be_controller::setCurrentPage('adminer');
    }
}

// the confirmation before Adminer is a normal backend page with layout, Adminer itself has none
if (rex::isBackend() && rex::getUser()) {
    rex_extension::register('PAGES_PREPARED', static function () {
        $user = rex::getUser();
        $page = rex_be_controller::getPageObject('adminer');
        if ($user && $page && !FriendsOfRedaxo\Adminer\Gate::isUnlocked($user)) {
            $page->setHasLayout(true);
            if ('adminer' === rex_be_controller::getCurrentPagePart(1)) {
                // passkey confirmation of the core, loaded before the layout is rendered
                rex_view::addJsFile(rex_url::coreAssets('webauthn.js'), [rex_view::JS_IMMUTABLE => true]);
            }
        }
    });
}
