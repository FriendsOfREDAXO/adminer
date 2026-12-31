<?php

namespace FriendsOfRedaxo\Adminer;

use rex;
use rex_backend_login;
use rex_csrf_token;
use rex_fragment;
use rex_i18n;
use rex_logger;
use rex_login;
use rex_response;
use rex_url;
use rex_user;
use rex_view;
use rex_webauthn;

/**
 * Adminer opens only after the admin confirmed it again – with the password, or with the passkey if logged in with
 * one (same rule as the profile page of the core). The unlock is bound to the user and the session and ends after
 * {@see self::IDLE} seconds without an Adminer request, or with "Logout" in Adminer.
 */
final class Gate
{
    /** Seconds without an Adminer request until it locks again */
    public const IDLE = 1800;

    private const SESSION = 'adminer_unlock';
    private const MAX_FAILS = 5;
    private const FAIL_LOCK = 900;

    public static function isUnlocked(rex_user $user): bool
    {
        $unlock = rex_session(self::SESSION, 'array', []);

        return ($unlock['user'] ?? null) === $user->getId() && (int) ($unlock['until'] ?? 0) > time();
    }

    /** Extends the unlock on every Adminer request */
    public static function touch(rex_user $user): void
    {
        rex_set_session(self::SESSION, ['user' => $user->getId(), 'until' => time() + self::IDLE]);
    }

    public static function lock(): void
    {
        rex_unset_session(self::SESSION);
    }

    /**
     * Shows the confirmation (and handles it); returns after a successful unlock by redirecting to Adminer.
     */
    public static function page(rex_user $user): void
    {
        $login = rex::getProperty('login');
        $passkey = $login instanceof rex_backend_login ? $login->getPasskey() : null;
        $webauthn = new rex_webauthn();
        $csrf = rex_csrf_token::factory('adminer_unlock');
        $error = null;

        // keep the requested Adminer view (e.g. deep links of yform_adminer) through the confirmation
        $target = self::targetParams();

        $fails = rex_session('adminer_unlock_fails', 'array', ['count' => 0, 'since' => 0]);
        if ($fails['since'] < time() - self::FAIL_LOCK) {
            $fails = ['count' => 0, 'since' => time()];
        }

        if ('post' === rex_request_method() && rex_post('adminer_unlock', 'bool')) {
            if ($fails['count'] >= self::MAX_FAILS) {
                $error = rex_i18n::msg('adminer_unlock_blocked', (string) (int) ceil(self::FAIL_LOCK / 60));
            } elseif (!$csrf->isValid()) {
                $error = rex_i18n::msg('csrf_token_invalid');
            } elseif (self::verify($user, $passkey, $webauthn)) {
                rex_unset_session('adminer_unlock_fails');
                self::touch($user);
                rex_logger::factory()->log('info', 'Adminer unlocked by user "' . $user->getLogin() . '" (id ' . $user->getId() . ')');
                rex_response::sendRedirect(rex_url::backendPage('adminer', $target, false));
            } else {
                ++$fails['count'];
                rex_set_session('adminer_unlock_fails', $fails);
                rex_logger::factory()->log('warning', 'Adminer unlock failed for user "' . $user->getLogin() . '" (id ' . $user->getId() . ')');
                $error = rex_i18n::msg($passkey ? 'passkey_verify_error' : 'adminer_unlock_wrong_password');
            }
        }

        echo rex_view::title('Adminer');
        if (null !== $error) {
            echo rex_view::error($error);
        }

        $n = [];
        if ($passkey) {
            // the passkey widget of the core (see profile page), bound by webauthn.js to forms with data-auth-change-password
            $n['label'] = '<label for="adminer-unlock-passkey">' . rex_i18n::msg('passkey_current') . '</label>';
            $n['field'] = '<div data-auth-passkey-verify="' . rex_escape($webauthn->getGetArgs($passkey)) . '">
                <button type="button" class="btn btn-primary" id="adminer-unlock-passkey">' . rex_i18n::msg('passkey_current_verify') . '</button>
                <i class="fa fa-check-circle-o text-success hidden"></i>
                <input type="hidden" name="passkey_verify"/>
            </div>';
        } else {
            $n['label'] = '<label for="adminer-unlock-password">' . rex_i18n::msg('current_password') . '</label>';
            $n['field'] = '<input class="form-control" type="password" id="adminer-unlock-password" name="adminer_password" autocomplete="current-password" autocorrect="off" autocapitalize="off" required autofocus />';
        }

        $fragment = new rex_fragment();
        $fragment->setVar('flush', true);
        $fragment->setVar('group', true);
        $fragment->setVar('elements', [$n], false);
        $body = '<p>' . rex_i18n::msg('adminer_unlock_text', (string) (int) (self::IDLE / 60)) . '</p>' . $fragment->parse('core/form/form.php');

        $fragment = new rex_fragment();
        $fragment->setVar('elements', [['field' => '<button class="btn btn-save" type="submit" name="adminer_unlock" value="1">' . rex_i18n::msg('adminer_unlock_button') . '</button>']], false);
        $buttons = $fragment->parse('core/form/submit.php');

        $fragment = new rex_fragment();
        $fragment->setVar('class', 'edit', false);
        $fragment->setVar('title', rex_i18n::msg('adminer_unlock_title'), false);
        $fragment->setVar('body', $body, false);
        $fragment->setVar('buttons', $buttons, false);

        echo '<form action="' . rex_url::backendPage('adminer', $target) . '" method="post" data-auth-change-password>'
            . $csrf->getHiddenField()
            . $fragment->parse('core/page/section.php')
            . '</form>';
    }

    /**
     * The Adminer parameters of the request (without `page`); the target always stays the Adminer page.
     *
     * @return array<string, mixed>
     */
    private static function targetParams(): array
    {
        $params = [];
        foreach ($_GET as $key => $value) {
            if ('page' !== $key && is_string($key) && (is_string($value) || is_array($value))) {
                $params[$key] = $value;
            }
        }

        return $params;
    }

    private static function verify(rex_user $user, ?string $passkey, rex_webauthn $webauthn): bool
    {
        if (!$passkey) {
            $password = rex_post('adminer_password', 'string');

            return '' !== $password && rex_login::passwordVerify($password, (string) $user->getValue('password'));
        }

        $data = rex_post('passkey_verify', 'string');
        if ('' === $data) {
            return false;
        }
        $result = $webauthn->processGet($data);
        if (!$result) {
            return false;
        }
        [$id, $passkeyUser] = $result;

        return $id === $passkey && $passkeyUser->getId() === $user->getId();
    }
}
