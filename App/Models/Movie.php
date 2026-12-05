<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Movie
 * Entita „film v zozname používateľa“. Tabuľka `movies` (názov odvodený z názvu triedy).
 * Názvy vlastností zodpovedajú názvom stĺpcov, preto netreba žiadne mapovanie.
 *
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 *
 * @package App\Models
 */
class Movie extends Model
{
    /** Povolené stavy záznamu. */
    public const STATUSES = ['Chcem vidieť', 'Pozerám', 'Videl som'];

    public ?int $id = null;
    public ?string $title = null;
    public ?int $year = null;
    public ?string $genres = '';
    public ?string $status = self::STATUSES[0];
    public ?int $rating = null;
    public ?string $note = '';
    /** Cudzí kľúč na kolekciu (1:N), null = film nie je v žiadnej kolekcii. */
    public ?int $collectionId = null;
    /** Cudzí kľúč na vlastníka filmu (1:N), každý film patrí jednému používateľovi. */
    public ?int $userId = null;

    /**
     * Kolekcia, do ktorej film patrí (alebo null).
     */
    public function getCollection(): ?Collection
    {
        return $this->collectionId === null ? null : $this->getOneRelated(Collection::class);
    }

    /**
     * Žánre ako pole (v databáze sú uložené ako text oddelený čiarkou).
     *
     * @return string[]
     */
    public function getGenreList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string)$this->genres))));
    }
}
