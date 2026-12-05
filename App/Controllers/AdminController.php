<?php

namespace App\Controllers;

use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class AdminController
 * Správa aplikácie – dostupná iba používateľom s rolou admin.
 *
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 *
 * @package App\Controllers
 */
class AdminController extends BaseController
{
    /**
     * Neprihlásený používateľ je presmerovaný na prihlásenie, prihlásený bez roly admin dostane chybu 403.
     */
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn() && $this->user->isAdmin();
    }

    /**
     * Zobrazí zoznam používateľov aplikácie.
     */
    public function index(Request $request): Response
    {
        $users = User::getAll(null, [], 'id');
        return $this->html(compact('users'));
    }
}
