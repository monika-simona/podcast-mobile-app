<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Paths
    |--------------------------------------------------------------------------
    |
    | Ovde definišeš koje rute podržavaju CORS. Obično API rute i CSRF cookie.
    |
    */
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    /*
    |--------------------------------------------------------------------------
    | Allowed Methods
    |--------------------------------------------------------------------------
    |
    | Dozvoljeni HTTP metod za CORS zahteve.
    | '*' znači da su svi metodovi dozvoljeni.
    |
    */
    'allowed_methods' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Allowed Origins
    |--------------------------------------------------------------------------
    |
    | Ovde se definišu frontend origin-i kojima je dozvoljen pristup.
    | Za Ionic lokalno je: http://localhost:8100
    |
    */
    'allowed_origins' => ['http://localhost:8100'],

    /*
    |--------------------------------------------------------------------------
    | Allowed Origins Patterns
    |--------------------------------------------------------------------------
    |
    | Možeš koristiti regex pattern-e za origin. Ako ne koristiš, ostavi prazno.
    |
    */
    'allowed_origins_patterns' => [],

    /*
    |--------------------------------------------------------------------------
    | Allowed Headers
    |--------------------------------------------------------------------------
    |
    | Koja zaglavlja su dozvoljena. '*' znači sva zaglavlja.
    |
    */
    'allowed_headers' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Exposed Headers
    |--------------------------------------------------------------------------
    |
    | Zaglavlja koja browser može da pročita iz odgovora.
    |
    */
    'exposed_headers' => [],

    /*
    |--------------------------------------------------------------------------
    | Max Age
    |--------------------------------------------------------------------------
    |
    | Koliko dugo browser može da kešira preflight OPTIONS zahtev.
    |
    */
    'max_age' => 0,

    /*
    |--------------------------------------------------------------------------
    | Supports Credentials
    |--------------------------------------------------------------------------
    |
    | Ovo mora biti true ako koristiš cookies ili Authorization headers.
    |
    */
    'supports_credentials' => true,

];
