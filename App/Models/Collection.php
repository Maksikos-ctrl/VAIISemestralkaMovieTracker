<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Collection
 * Entita „kolekcia filmov“ (tabuľka `collections`). Jedna kolekcia obsahuje viac filmov (1:N s Movie).
 *
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 *
 * @package App\Models
 */
class Collection extends Model
{
    public ?int $id = null;
    public ?string $name = null;
    public ?string $description = '';

    /**
     * Filmy patriace do tejto kolekcie (cudzí kľúč movies.collectionId), voliteľne iba filmy jedného používateľa.
     *
     * @return Movie[]
     */
    public function getMovies(?int $userId = null): array
    {
        if ($userId === null) {
            return $this->getAllRelated(Movie::class);
        }
        return $this->getAllRelated(Movie::class, null, 'userId = ?', [$userId]);
    }
}
