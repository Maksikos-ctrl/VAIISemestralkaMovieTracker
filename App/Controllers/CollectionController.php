<?php

namespace App\Controllers;

use App\Models\Collection;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class CollectionController
 * CRUD nad entitou Collection. Kolekcia obsahuje viac filmov (vzťah 1:N, filmy sa k nej priraďujú vo formulári filmu).
 *
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 *
 * @package App\Controllers
 */
class CollectionController extends BaseController
{
    /**
     * Zoznam kolekcií vidí každý prihlásený používateľ. Vytvárať, upravovať a mazať môže iba admin.
     * Server kontroluje rolu vždy – skrytie tlačidiel v pohľade by samo nestačilo.
     */
    public function authorize(Request $request, string $action): bool
    {
        if ($action === 'index') {
            return $this->user->isLoggedIn();
        }
        return $this->user->isLoggedIn() && $this->user->isAdmin();
    }

    /**
     * READ – zoznam kolekcií aj s filmami, ktoré do nich patria.
     */
    public function index(Request $request): Response
    {
        $collections = Collection::getAll(null, [], 'name');
        $userId = $this->user->getId();
        return $this->html(compact('collections', 'userId'));
    }

    /**
     * CREATE – GET zobrazí formulár, POST uloží novú kolekciu.
     */
    public function create(Request $request): Response
    {
        $collection = new Collection();
        $errors = [];

        if ($request->isPost()) {
            $errors = $this->fillAndValidate($collection, $request);
            if (!$errors) {
                $collection->save();
                return $this->redirect($this->url('collection.index'));
            }
        }

        return $this->html(['collection' => $collection, 'errors' => $errors, 'isEdit' => false], 'form');
    }

    /**
     * UPDATE – GET zobrazí formulár (?id=...), POST uloží zmeny.
     */
    public function edit(Request $request): Response
    {
        $collection = Collection::getOne($request->get('id'));
        if ($collection === null) {
            return $this->redirect($this->url('collection.index'));
        }
        $errors = [];

        if ($request->isPost()) {
            $errors = $this->fillAndValidate($collection, $request);
            if (!$errors) {
                $collection->save();
                return $this->redirect($this->url('collection.index'));
            }
        }

        return $this->html(['collection' => $collection, 'errors' => $errors, 'isEdit' => true], 'form');
    }

    /**
     * DELETE – odstráni kolekciu (iba POST). Filmy ostanú, cudzí kľúč sa vďaka ON DELETE SET NULL vynuluje.
     */
    public function delete(Request $request): Response
    {
        if ($request->isPost()) {
            $collection = Collection::getOne($request->post('id'));
            $collection?->delete();
        }
        return $this->redirect($this->url('collection.index'));
    }

    /**
     * Prenesie údaje z formulára do modelu a základne ich skontroluje.
     *
     * @return string[]
     */
    private function fillAndValidate(Collection $collection, Request $request): array
    {
        $collection->name = trim((string)$request->post('name'));
        $collection->description = trim((string)$request->post('description'));

        $errors = [];
        if ($collection->name === '') {
            $errors[] = 'Názov kolekcie je povinný.';
        }
        return $errors;
    }
}
