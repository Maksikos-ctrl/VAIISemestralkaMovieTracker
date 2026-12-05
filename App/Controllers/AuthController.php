<?php

namespace App\Controllers;

use App\Configuration;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class AuthController
 * Prihlásenie, odhlásenie a registrácia používateľov.
 *
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    /**
     * Presmeruje na prihlasovaciu stránku.
     */
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * Prihlásenie: GET zobrazí formulár, POST overí meno a heslo (hash) proti databáze.
     */
    public function login(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('watchlist.index'));
        }

        $logged = null;
        if ($request->isPost()) {
            $logged = $this->app->getAuthenticator()->login(
                trim((string)$request->post('username')),
                (string)$request->post('password')
            );
            if ($logged) {
                return $this->redirect($this->url('watchlist.index'));
            }
        }
        $message = $logged === false ? 'Nesprávne meno alebo heslo.' : null;
        return $this->html(compact('message'));
    }

    /**
     * Odhlásenie: zničí session a vráti používateľa na úvodnú stránku.
     */
    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()->logout();
        return $this->redirect($this->url('home.index'));
    }

    /**
     * Registrácia nového používateľa (vždy s rolou user). Heslo sa ukladá iba ako hash.
     */
    public function register(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('watchlist.index'));
        }

        $errors = [];
        $username = '';
        $name = '';

        if ($request->isPost()) {
            $username = trim((string)$request->post('username'));
            $name = trim((string)$request->post('name'));
            $password = (string)$request->post('password');
            $confirm = (string)$request->post('password2');

            if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
                $errors[] = 'Používateľské meno musí mať 3 až 30 znakov (písmená, čísla, podčiarkovník).';
            } elseif (User::findByUsername($username) !== null) {
                $errors[] = 'Toto používateľské meno je už obsadené.';
            }
            if ($name === '' || mb_strlen($name) > 60) {
                $errors[] = 'Zobrazované meno je povinné (max. 60 znakov).';
            }
            if (mb_strlen($password) < 6) {
                $errors[] = 'Heslo musí mať aspoň 6 znakov.';
            }
            if ($password !== $confirm) {
                $errors[] = 'Heslá sa nezhodujú.';
            }

            if (!$errors) {
                $user = new User();
                $user->username = $username;
                $user->name = $name;
                $user->role = User::ROLE_USER; // rolu nikdy nebereme z formulára
                $user->setPassword($password);
                $user->save();

                $this->app->getAuthenticator()->login($username, $password);
                return $this->redirect($this->url('watchlist.index'));
            }
        }

        return $this->html(compact('errors', 'username', 'name'));
    }
}
