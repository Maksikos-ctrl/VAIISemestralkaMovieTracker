<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class User
 * Entita „používateľ“ (tabuľka `users`). Heslo sa neukladá v čitateľnej podobe, iba ako hash.
 *
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 *
 * @package App\Models
 */
class User extends Model
{
    public const ROLE_ADMIN = 'admin';
    public const ROLE_USER = 'user';

    public ?int $id = null;
    public ?string $username = null;
    public ?string $name = null;
    public ?string $passwordHash = null;
    public ?string $role = self::ROLE_USER;

    /**
     * Vyhľadá používateľa podľa prihlasovacieho mena (parametrizovaný dotaz, bezpečný voči SQL injection).
     */
    public static function findByUsername(string $username): ?User
    {
        $users = self::getAll('username = ?', [$username]);
        return $users[0] ?? null;
    }

    /**
     * Nastaví heslo – uloží sa iba bcrypt hash.
     */
    public function setPassword(string $password): void
    {
        $this->passwordHash = password_hash($password, PASSWORD_DEFAULT);
    }
}
