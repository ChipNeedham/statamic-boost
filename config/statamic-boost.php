<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Docs Path
    |--------------------------------------------------------------------------
    |
    | The local path where the Statamic documentation repository will be
    | cloned. By default this is stored within your application's
    | storage directory.
    |
    */

    'docs_path' => env('STATAMIC_BOOST_DOCS_PATH', storage_path('statamic-boost/docs')),

    /*
    |--------------------------------------------------------------------------
    | Docs Repository
    |--------------------------------------------------------------------------
    |
    | The git repository URL for the Statamic documentation.
    |
    */

    'docs_repo' => env('STATAMIC_BOOST_DOCS_REPO', 'https://github.com/statamic/docs.git'),

    /*
    |--------------------------------------------------------------------------
    | Docs Branch
    |--------------------------------------------------------------------------
    |
    | The branch to clone from the documentation repository.
    |
    */

    'docs_branch' => env('STATAMIC_BOOST_DOCS_BRANCH', 'main'),

    /*
    |--------------------------------------------------------------------------
    | Collections
    |--------------------------------------------------------------------------
    |
    | Restrict the search to specific collections (subdirectories within
    | content/collections/). Set to null to search all collections.
    |
    */

    'collections' => null,

    /*
    |--------------------------------------------------------------------------
    | Token Limits
    |--------------------------------------------------------------------------
    |
    | Control the maximum size of search results returned to the LLM.
    | Tokens are approximated as characters / 4.
    |
    */

    'default_token_limit' => 4000,

    'max_token_limit' => 16000,

];
