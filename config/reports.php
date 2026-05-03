<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Reports — Browsershot / Chrome configuration
    |--------------------------------------------------------------------------
    |
    | These values are passed through to Spatie\Browsershot\Browsershot when
    | rendering report-card PDFs. Typically NOT required when Puppeteer is
    | installed locally with its bundled Chromium, but very useful on Hetzner
    | VPSes where you may install chromium-browser separately.
    |
    | If null, Browsershot uses its own defaults.
    */

    'chrome_path' => env('CHROME_PATH'),
    'node_binary' => env('NODE_BINARY'),
];
