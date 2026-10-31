<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class WatchlistController
 * Obsluhuje stránku „Môj zoznam“ – osobný zoznam filmov používateľa.
 *
 * Zatiaľ pracuje so statickými ukážkovými dátami. V ďalších úlohách ich nahradí
 * model načítaný z databázy.
 *
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 *
 * @package App\Controllers
 */
class WatchlistController extends BaseController
{
    /**
     * Zobrazí zoznam filmov používateľa.
     *
     * @return Response HTML odpoveď s pohľadom Watchlist/index.view.php
     */
    public function index(Request $request): Response
    {
        // Možné stavy záznamu v zozname
        $statuses = ['Chcem vidieť', 'Pozerám', 'Videl som'];

        // Ukážkové dáta (rating: 1–5 alebo null, ak film nie je ohodnotený)
        $movies = [
            [
                'title' => 'Inception',
                'year' => 2010,
                'genres' => ['Sci-Fi', 'Triler'],
                'status' => 'Videl som',
                'rating' => 5,
                'note' => 'Skvelý koniec, treba pozrieť znova.',
            ],
            [
                'title' => 'Dune: Part Two',
                'year' => 2024,
                'genres' => ['Sci-Fi', 'Dobrodružný'],
                'status' => 'Pozerám',
                'rating' => 4,
                'note' => '',
            ],
            [
                'title' => 'The Godfather',
                'year' => 1972,
                'genres' => ['Krimi', 'Dráma'],
                'status' => 'Chcem vidieť',
                'rating' => null,
                'note' => '',
            ],
        ];

        return $this->html(compact('movies', 'statuses'));
    }
}
