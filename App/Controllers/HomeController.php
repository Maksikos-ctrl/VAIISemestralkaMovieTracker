<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class HomeController
 * Obsluhuje verejnú úvodnú stránku aplikácie MovieTracker (katalóg filmov).
 *
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 *
 * @package App\Controllers
 */
class HomeController extends BaseController
{
    /**
     * Všetky akcie tohto kontroléra sú dostupné každému návštevníkovi.
     */
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    /**
     * Zobrazí katalóg filmov (zatiaľ len základné rozloženie s placeholderom).
     *
     * @return Response HTML odpoveď s pohľadom Home/index.view.php
     */
    public function index(Request $request): Response
    {
        return $this->html();
    }
}
