<?php
/** @var rex_addon $this */
if (true === rex::getProperty('live_mode',false))
    {
    exit;
    }

use FriendsOfRedaxo\Adminer\Gate;

$user = rex::requireUser();

// "Logout" in Adminer locks it again (Adminer itself has no login here)
if (isset($_POST['logout'])) {
    Gate::lock();
    rex_response::sendRedirect(rex_url::backendController([], false));
}

// Adminer opens only after confirming with password or passkey
if (!Gate::isUnlocked($user)) {
    Gate::page($user);

    return;
}
Gate::touch($user);

require_once __DIR__.'/../functions/function_adminer.php';

$databases = [];

foreach (rex::getProperty('db') as $id => $db) {
    if (empty($db['host']) || empty($db['name'])) {
        continue;
    }

    // multiple databases with same name are not supported
    if (isset($databases[$db['name']])) {
        continue;
    }

    $db['id'] = $id;
    $databases[$db['name']] = $db;
}

$database = rex_get('db', 'string');
$database = isset($databases[$database]) ? $databases[$database] : reset($databases);

$this->setProperty('databases', $databases);
$this->setProperty('database', $database);

// auto login and db selection
$_GET['username'] = '';
$_GET['db'] = $database['name'];

// adminer uses `page` parameter for pagination (int), but redaxo initially sets `page=adminer`
// so we remove the page parameter if it is not a numeric string
if (isset($_GET['page']) && $_GET['page'] !== (string) (int) $_GET['page']) {
    if ($_GET['page'] !== 'last') {
        unset($_GET['page']);
    }
}

// workaround against https://github.com/vrana/adminer/commit/15900301eeef0cf22e51f57ed0b7d55b3e822feb
$_SESSION['pwds']['server'][''][$_GET["username"]] = '';

// Adminer 6 configures session INI settings and therefore needs an inactive session on startup.
// Reuse REDAXO's session ID so Adminer's CSRF token remains stable across requests.
if (PHP_SESSION_ACTIVE === session_status()) {
    $adminerSessionId = session_id();
    session_write_close();
    session_name('adminer_sid');
    session_id($adminerSessionId);
}

// deactive `throw_always_exception` debug option, because adminer is throwing some notices
if (method_exists(rex::class, 'getDebugFlags')) {
    $debug = rex::getDebugFlags();
    $debug['throw_always_exception'] = false;
    rex::setProperty('debug', $debug);
}

// CSP für die Adminer-Seite anpassen, um inline-scripts zu erlauben
if (method_exists('rex_response', 'setHeader')) {
    rex_response::setHeader('Content-Security-Policy', "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline';");
}

rex_response::cleanOutputBuffers();

// add page param to all adminer urls: html attributes (&amp;) as well as js strings (&), e.g. ajaxSetHtml('index.php?username=&db=…&script=db')
ob_start(function ($output) {
    $output = preg_replace_callback(
        '#(?<=["\'])index\.php\?(?=username=(&amp;|&|["\'])|file=[^&"\']*(&amp;|&)version=)#',
        static fn (array $m) => 'index.php?page=adminer' . ('&' === ($m[1] ?? '') || '&' === ($m[2] ?? '') ? '&' : '&amp;'),
        $output,
    );

    return preg_replace('#(?<=href=["\'])index\.php(?=["\'])#', 'index.php?page=adminer', $output);
});

include __DIR__ .'/../vendor/adminer.php';

// make sure the output buffer callback is called
while (ob_get_level()) {
    ob_end_flush();
}
exit;
