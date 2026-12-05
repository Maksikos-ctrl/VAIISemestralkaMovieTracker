<?php

namespace App\Controllers;

use App\Models\Collection;
use App\Models\Movie;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class WatchlistController
 * Obsluhuje stránku „Môj zoznam“ – CRUD nad entitou Movie.
 *
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 *
 * @package App\Controllers
 */
class WatchlistController extends BaseController
{
    /**
     * Celý zoznam filmov je dostupný iba prihlásenému používateľovi (neprihlásený je presmerovaný na prihlásenie).
     */
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
    }

    /**
     * Nájde film podľa id a overí, že patrí prihlásenému používateľovi.
     * Cudzí alebo neexistujúci film vyvolá chybu 403 / 404, aj keď niekto zadá URL ručne.
     *
     * @throws HttpException
     */
    private function findOwnMovie(mixed $id): Movie
    {
        $movie = Movie::getOne($id);
        if ($movie === null) {
            throw new HttpException(404, 'Film neexistuje.');
        }
        if ($movie->userId !== $this->user->getId()) {
            throw new HttpException(403, 'Tento film nepatrí vám.');
        }
        return $movie;
    }

    /**
     * READ – zoznam filmov z databázy, voliteľne filtrovaný podľa stavu (?status=...).
     */
    public function index(Request $request): Response
    {
        $userId = $this->user->getId();
        $filter = $request->get('status');
        if (is_string($filter) && in_array($filter, Movie::STATUSES, true)) {
            $movies = Movie::getAll('userId = ? AND status = ?', [$userId, $filter], 'id DESC');
        } else {
            $filter = null;
            $movies = Movie::getAll('userId = ?', [$userId], 'id DESC');
        }

        // Štatistiky pre hlavičku stránky
        $counts = [];
        foreach (Movie::STATUSES as $status) {
            $counts[$status] = Movie::getCount('userId = ? AND status = ?', [$userId, $status]);
        }
        $total = Movie::getCount('userId = ?', [$userId]);
        $rated = Movie::executeRawSQL(
            'SELECT AVG(rating) AS avg FROM movies WHERE rating IS NOT NULL AND userId = ?',
            [$userId]
        );
        $average = $rated[0]['avg'] ?? null;

        return $this->html(compact('movies', 'filter', 'counts', 'total', 'average'));
    }

    /**
     * CREATE – GET zobrazí prázdny formulár, POST uloží nový film.
     */
    public function create(Request $request): Response
    {
        $movie = new Movie();
        $errors = [];

        if ($request->isPost()) {
            $errors = $this->fillAndValidate($movie, $request);
            if (!$errors) {
                $movie->userId = $this->user->getId(); // vlastník je vždy prihlásený používateľ
                $movie->save();
                return $this->redirect($this->url('watchlist.index'));
            }
        }

        return $this->html(['movie' => $movie, 'errors' => $errors, 'isEdit' => false, 'collections' => Collection::getAll(null, [], 'name')], 'form');
    }

    /**
     * UPDATE – GET zobrazí formulár s údajmi filmu (?id=...), POST uloží zmeny.
     */
    public function edit(Request $request): Response
    {
        $movie = $this->findOwnMovie($request->get('id'));
        $errors = [];

        if ($request->isPost()) {
            $errors = $this->fillAndValidate($movie, $request);
            if (!$errors) {
                $movie->save();
                return $this->redirect($this->url('watchlist.index'));
            }
        }

        return $this->html(['movie' => $movie, 'errors' => $errors, 'isEdit' => true, 'collections' => Collection::getAll(null, [], 'name')], 'form');
    }

    /**
     * DELETE – odstráni film (iba POST, aby ho nešlo zmazať obyčajným odkazom).
     */
    public function delete(Request $request): Response
    {
        if ($request->isPost()) {
            $this->findOwnMovie($request->post('id'))->delete();
        }
        return $this->redirect($this->url('watchlist.index'));
    }

    /**
     * Prenesie údaje z formulára do modelu a základne ich skontroluje.
     * (Pokročilá validácia nie je súčasťou tejto úlohy.)
     *
     * @return string[] chybové hlášky (prázdne pole = všetko v poriadku)
     */
    private function fillAndValidate(Movie $movie, Request $request): array
    {
        $errors = [];

        $movie->title = trim((string)$request->post('title'));
        $movie->genres = trim((string)$request->post('genres'));
        $movie->note = trim((string)$request->post('note'));
        $movie->status = (string)$request->post('status');

        $year = $request->post('year');
        $movie->year = is_numeric($year) ? (int)$year : null;

        $rating = $request->post('rating');
        $movie->rating = ($rating === '' || $rating === null) ? null : (int)$rating;

        $collectionId = $request->post('collectionId');
        $movie->collectionId = ($collectionId === '' || $collectionId === null) ? null : (int)$collectionId;

        if ($movie->collectionId !== null && Collection::getOne($movie->collectionId) === null) {
            $errors[] = 'Vybraná kolekcia neexistuje.';
        }
        if ($movie->title === '') {
            $errors[] = 'Názov filmu je povinný.';
        }
        if ($movie->year === null || $movie->year < 1888 || $movie->year > 2100) {
            $errors[] = 'Rok musí byť číslo v rozsahu 1888 – 2100.';
        }
        if (!in_array($movie->status, Movie::STATUSES, true)) {
            $errors[] = 'Neplatný stav.';
        }
        if ($movie->rating !== null && ($movie->rating < 1 || $movie->rating > 5)) {
            $errors[] = 'Hodnotenie musí byť 1 až 5.';
        }

        return $errors;
    }
}
