<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../views');

Flight::route('GET /', function (): void {
    $baseUrl = 'https://webdev.cs.torontomu.ca/~pkhine';
    $tasks = [
        [
            'id' => 'lab09a',
            'problem' => 'Problem 1',
            'title' => 'Populate Database',
            'topic' => 'CREATE TABLE & INSERT',
            'description' => 'Creates the pictures table and seeds 12 travel photo records using procedural mysqli_ prepared statements, plus an interactive record insertion form.',
            'image' => 'assets/niagara_falls.jpg',
            'alt' => 'Horseshoe Falls in Niagara Falls, Ontario',
            'url' => $baseUrl . '/lab09a',
        ],
        [
            'id' => 'lab09b',
            'problem' => 'Problem 2',
            'title' => 'Chronological Directory',
            'topic' => 'ORDER BY date DESC',
            'description' => 'Displays all 5 database columns (picture_id, description, location, date, and file) alongside thumbnail previews sorted from newest to oldest.',
            'image' => 'assets/toronto_skyline.jpg',
            'alt' => 'Toronto skyline and CN Tower at dusk',
            'url' => $baseUrl . '/lab09b',
        ],
        [
            'id' => 'lab09c',
            'problem' => 'Problem 3',
            'title' => 'Ontario Featured Gallery',
            'topic' => "WHERE location LIKE '%Ontario%'",
            'description' => 'Filters database records for Ontario photographs and renders captioned photo cards with a clean empty-state fallback.',
            'image' => 'assets/algonquin_park.jpg',
            'alt' => 'Autumn maple foliage reflected in Algonquin Park',
            'url' => $baseUrl . '/lab09c',
        ],
        [
            'id' => 'lab09d',
            'problem' => 'Problem 4',
            'title' => 'Dynamic Search & Filter',
            'topic' => 'DISTINCT Locations & Years',
            'description' => 'Builds location dropdown and year radio options directly from live MySQL values and runs parameterized multi-criteria queries.',
            'image' => 'assets/kyoto_fushimi.jpg',
            'alt' => 'Vermilion torii gates at Fushimi Inari Taisha in Kyoto',
            'url' => $baseUrl . '/lab09d',
        ],
        [
            'id' => 'lab09e',
            'problem' => 'Problem 5',
            'title' => 'Image Gallery & Counter',
            'topic' => 'COUNT(*) Aggregation',
            'description' => 'Displays the live database image total in large numerals above a responsive, zero-horizontal-scroll image-only gallery.',
            'image' => 'assets/banff_moraine.jpg',
            'alt' => 'Turquoise water at Moraine Lake in Banff',
            'url' => $baseUrl . '/lab09e',
        ],
    ];

    Flight::render('landing', [
        'baseUrl' => $baseUrl,
        'tasks' => $tasks,
    ]);
});

Flight::route('GET /health', function (): void {
    Flight::json([
        'status' => 'ok',
        'framework' => 'FlightPHP',
    ]);
});

Flight::map('notFound', function (): void {
    Flight::redirect('/', 302);
});

Flight::start();
