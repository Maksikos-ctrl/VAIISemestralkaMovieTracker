<?php

namespace App\Auth;

use App\Models\User;
use Framework\Core\IIdentity;

/**
 * Class UserIdentity
 * Identita prihláseného používateľa uložená v session (id, meno, rola). Heslo v nej nie je.
 * Metódy sú dostupné cez $user v kontroléroch a pohľadoch (napr. $user->isAdmin()).
 *
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 *
 * @package App\Auth
 */
class UserIdentity implements IIdentity
{
    public function __construct(
        private int $id,
        private string $name,
        private string $role
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function isAdmin(): bool
    {
        return $this->role === User::ROLE_ADMIN;
    }
}
