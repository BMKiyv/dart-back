<?php

return [
    'maximum_number_of_days_to_end_voting' => 14,
    'link_to_result_of_voting' => env('LINK_TO_RESULT_OF_VOTING', 'https://etr.devbazu.com/view-vote-result-categorisation/{uuid}'),
    'link_to_hotel_categorization_application' => env('LINK_TO_HOTEL_CATEGORIZATION_APPLICATION', 'https://etr.devbazu.com/view-vote-start-categorisation/{uuid}'),
];
