<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
     * Endereço onde ficam os arquivos do sistema antigo (pasta includes/),
     * usados pelos anexos já gravados como "includes/...".
     * Sem valor, usa o endereço do próprio Laravel (public/includes).
     */
    'legacy_files' => [
        'url' => env('LEGACY_FILES_URL'),
    ],

    /*
     * Senhas do sistema antigo (CodeIgniter 3, biblioteca Encrypt).
     * Copie para o .env o valor de $config['encryption_key']
     * do application/config/config.php do backend antigo.
     */
    'legacy_passwords' => [
        'key' => env('LEGACY_ENCRYPTION_KEY'),
    ],

    'fipe' => [
        'url' => env(
            'FIPE_API_URL',
            'https://fipe.parallelum.com.br/api/v2'
        ),

        'token' => env(
            'FIPE_API_TOKEN'
        ),

        'daily_update_limit' => (int) env(
            'FIPE_DAILY_UPDATE_LIMIT',
            900
        ),

        'default_vehicle_type' => env(
            'FIPE_DEFAULT_VEHICLE_TYPE',
            'cars'
        ),

        /*
        * Depois preencha conforme os IDs da sua tb_TipoVeiculo.
        *
        * Exemplo:
        *
        * 1 => 'cars',
        * 2 => 'motorcycles',
        * 3 => 'trucks',
        */
        'vehicle_type_map' => [
            // idTipoVeiculo => cars/motorcycles/trucks
        ],
    ],

    // 'api' => [
    //     'url' => env('API_URL'),
    // ],

];
