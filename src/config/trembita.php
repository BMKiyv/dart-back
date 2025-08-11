<?php

return [
    'host' => env('TREMBITA_HOST', 'http://45.94.158.132:80/'),
    'subsystem' => [
        'xroad_instance' => env('TREMBITA_SUBSYSTEM_XROAD_INSTANCE'),
        'member_class' => env('TREMBITA_SUBSYSTEM_MEMBER_CLASS'),
        'member_code' => env('TREMBITA_SUBSYSTEM_MEMBER_CODE'),
        'subsystem_code' => env('TREMBITA_SUBSYSTEM_SUBSYSTEM_CODE'),
    ],
    'services' => [
        'edr' => [
            'authorization_token' => env('TREMBITA_SERVICE_EDR_AUTHORIZATION_TOKEN'),
            'xroad_instance' => env('TREMBITA_SERVICE_EDR_XROAD_INSTANCE'),
            'member_class' => env('TREMBITA_SERVICE_EDR_MEMBER_CLASS'),
            'member_code' => env('TREMBITA_SERVICE_EDR_MEMBER_CODE'),
            'subsystem_code' => env('TREMBITA_SERVICE_EDR_SUBSYSTEM_CODE'),
            'service_code' => env('TREMBITA_SERVICE_EDR_SERVICE_CODE'),
            'xro_id' => env('TREMBITA_SERVICE_EDR_XRO_ID'),
            'protocol_version' => env('TREMBITA_SERVICE_EDR_PROTOCOL_VERSION'),
        ],
    ],
];
