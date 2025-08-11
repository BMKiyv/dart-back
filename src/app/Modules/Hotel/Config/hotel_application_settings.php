<?php

return [
    'path_to_template_of_certificate' => env('HOTEL_PATH_TO_TEMPLATE_CERTIFICATE', storage_path('app/initial_data/template/hotel_certificate.docx')),
    'name_of_file_the_categorization_application_pdf' => env('HOTEL_NAME_OF_FILE_THE_CATEGORIZATION_APPLICATION_PDF', 'Заявка на категоризацію.pdf'),
    'criteria_forbidden_for_deletion' => [
        'c6a38e47-ccb9-4b40-a9c7-743c93706ff4',
        '235ce2d2-9b39-4e9a-b346-e7064140cbf4',
        'dc4c4bcd-3ab6-4b1b-a865-5c9a660b8ae2',
        'cf90e330-f45e-40b0-8904-855a17797452',
        '53d91749-d519-477e-84c9-9866502f9f93',
        '6518ff41-554b-4478-9b2f-8407187c589c',
        'c3248534-347a-4262-8b6a-ff8827558302',
        '716e8706-2fc7-40a1-98d5-90b5737ff812',
        'cde24534-24e4-453a-a6a8-b88a2cde3e32',
        'b2e0b50a-12fd-4bc3-bc13-4b8e686bee4d',
    ],
];
