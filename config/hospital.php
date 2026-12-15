<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Caching & list performance (priority order)
    |--------------------------------------------------------------------------
    |
    | 1. Master / CMS reads (MFS questionnaire, education videos, Surgicare guide)
    | 2. Integration MDP active patient API (server pagination)
    | 3. Module patient list pages (Surgicare, ANSafe, Angsmart)
    |
    */

    'active_patient_list_per_page' => (int) env('HOSPITAL_ACTIVE_PATIENT_LIST_PER_PAGE', 8),

    'master_data_cache' => [
        'fresh_seconds' => (int) env('HOSPITAL_MASTER_CACHE_FRESH', 300),
        'stale_seconds' => (int) env('HOSPITAL_MASTER_CACHE_STALE', 900),
        'guide_content_fresh_seconds' => (int) env('HOSPITAL_GUIDE_CONTENT_CACHE_FRESH', 3600),
        'guide_content_stale_seconds' => (int) env('HOSPITAL_GUIDE_CONTENT_CACHE_STALE', 7200),
    ],

];
