<?php

use App\Modules\DeputyPresidingCommissioner\Models\DeputyPresidingCommissioner;
use App\Modules\SecretaryOfTheCommission\Models\SecretaryOfTheCommission;
use App\Modules\PresidingCommissioner\Models\PresidingCommissioner;
use App\Modules\ContentAdministrator\Models\ContentAdministrator;
use App\Modules\AccessAdministrator\Models\AccessAdministrator;
use App\Modules\Commissioner\Models\Commissioner;
use App\Modules\TourOperator\Models\TourOperator;
use App\Modules\Hotel\Models\Hotel;
use App\Modules\Dart\Models\Dart;

return [
    Dart::class => [
        [
            'user' => [
                'email' => 'dart@fake.com',
                'password' => '123123123',
                'role' => 'dart',
                'is_activate_authorization_by_ecp' => true,
            ],
            'role' => [
                'full_name' => 'Новіков Дмитро Володимирович',
                'department' => 'Відділ регулювання платформи ДАРТ',
                'position' => 'Голова ДАРТУ',
                'working_phone_number' => '101',
                'working_email' => 'dart@fake.com',
            ],
            'ecp' => [
                'key' => '123123123',
            ],
        ],
    ],
    AccessAdministrator::class => [
        [
            'user' => [
                'email' => 'accessadministrator@fake.com',
                'password' => '123123123',
                'role' => 'access_administrator',
                'is_activate_authorization_by_ecp' => true,
            ],
            'role' => [
                'full_name' => 'Новіков Дмитро Володимирович',
                'position' => 'Адміністратор доступу',
                'working_phone_number' => '101',
                'working_email' => 'accessadministrator@fake.com',
            ],
            'ecp' => [
                'key' => '123123124',
            ],
        ],
    ],
    ContentAdministrator::class => [
        [
            'user' => [
                'email' => 'contentadministrator@fake.com',
                'password' => '123123123',
                'role' => 'content_administrator',
                'is_activate_authorization_by_ecp' => true,
            ],
            'role' => [
                'full_name' => 'Новіков Дмитро Володимирович',
                'department' => 'Відділ регулювання платформи ДАРТ',
                'position' => 'Адміністратор контенту',
                'working_phone_number' => '101',
                'working_email' => 'contentadministrator@fake.com',
            ],
            'ecp' => [
                'key' => '123123125',
            ],
        ],
    ],
    DeputyPresidingCommissioner::class => [
        [
            'user' => [
                'email' => 'deputypresidingcommissioner@fake.com',
                'password' => '123123123',
                'role' => 'deputy_presiding_commissioner',
                'is_activate_authorization_by_ecp' => true,
            ],
            'role' => [
                'full_name' => 'Новіков Дмитро Володимирович',
                'department' => 'Відділ регулювання платформи ДАРТ',
                'position' => 'Заступник Голови Членів Комісії',
                'working_phone_number' => '101',
                'working_email' => 'deputypresidingcommissioner@fake.com',
            ],
        ],
    ],
    PresidingCommissioner::class => [
        [
            'user' => [
                'email' => 'presidingcommissioner@fake.com',
                'password' => '123123123',
                'role' => 'presiding_commissioner',
                'is_activate_authorization_by_ecp' => true,
            ],
            'role' => [
                'full_name' => 'Новіков Дмитро Володимирович',
                'department' => 'Відділ регулювання платформи ДАРТ',
                'position' => 'Голова Членів Комісії',
                'working_phone_number' => '101',
                'working_email' => 'presidingcommissioner@fake.com',
            ],
        ],
    ],
    SecretaryOfTheCommission::class => [
        [
            'user' => [
                'email' => 'secretarycommission@fake.com',
                'password' => '123123123',
                'role' => 'secretary_of_the_commission',
                'is_activate_authorization_by_ecp' => true,
            ],
            'role' => [
                'full_name' => 'Новіков Дмитро Володимирович',
                'department' => 'Відділ регулювання платформи ДАРТ',
                'position' => 'Секретар',
                'working_phone_number' => '101',
                'working_email' => 'secretarycommission@fake.com',
            ],
        ],
    ],
    Commissioner::class => [
        [
            'user' => [
                'email' => 'commissioner@fake.com',
                'password' => '123123123',
                'role' => 'commissioner',
                'is_activate_authorization_by_ecp' => true,
            ],
            'role' => [
                'full_name' => 'Оліферчук Іван Степанович',
                'department' => 'Відділ регулювання платформи ДАРТ',
                'position' => 'Член Комісії',
                'working_phone_number' => '101',
                'working_email' => 'commissioner@fake.com',
                'identification_number' => '111111111',
                'date_of_birth' => '1970-12-28 00:00:00',
                'term_of_office_start' => '1995-12-28 00:00:00',
                'term_of_office_end' => '2023-12-28 00:00:00',
                'work_place' => 'Дарт',
            ],
        ],
        [
            'user' => [
                'email' => 'commissioner1@fake.com',
                'password' => '123123123',
                'role' => 'commissioner',
                'is_activate_authorization_by_ecp' => true,
            ],
            'role' => [
                'full_name' => 'Тетера Андрій Олександрович',
                'department' => 'Відділ регулювання платформи ДАРТ',
                'position' => 'Член Комісії',
                'working_phone_number' => '101',
                'working_email' => 'commissioner@fake.com',
                'identification_number' => '111111111',
                'date_of_birth' => '1970-12-28 00:00:00',
                'term_of_office_start' => '1995-12-28 00:00:00',
                'term_of_office_end' => '2023-12-28 00:00:00',
                'work_place' => 'Дарт',
            ],
        ],
        [
            'user' => [
                'email' => 'commissioner2@fake.com',
                'password' => '123123123',
                'role' => 'commissioner',
                'is_activate_authorization_by_ecp' => true,
            ],
            'role' => [
                'full_name' => 'Богданова Яна Володимирівна',
                'department' => 'Відділ регулювання платформи ДАРТ',
                'position' => 'Член Комісії',
                'working_phone_number' => '101',
                'working_email' => 'commissioner@fake.com',
                'identification_number' => '111111111',
                'date_of_birth' => '1970-12-28 00:00:00',
                'term_of_office_start' => '1995-12-28 00:00:00',
                'term_of_office_end' => '2023-12-28 00:00:00',
                'work_place' => 'Дарт',
            ],
        ],
        [
            'user' => [
                'email' => 'commissioner3@fake.com',
                'password' => '123123123',
                'role' => 'commissioner',
                'is_activate_authorization_by_ecp' => true,
            ],
            'role' => [
                'full_name' => 'Чернишук Євген Вікторович',
                'department' => 'Відділ регулювання платформи ДАРТ',
                'position' => 'Член Комісії',
                'working_phone_number' => '101',
                'working_email' => 'commissioner@fake.com',
                'identification_number' => '111111111',
                'date_of_birth' => '1970-12-28 00:00:00',
                'term_of_office_start' => '1995-12-28 00:00:00',
                'term_of_office_end' => '2023-12-28 00:00:00',
                'work_place' => 'Дарт',
            ],
        ],
        [
            'user' => [
                'email' => 'commissioner4@fake.com',
                'password' => '123123123',
                'role' => 'commissioner',
                'is_activate_authorization_by_ecp' => true,
            ],
            'role' => [
                'full_name' => 'Вігерт Ванда Болеславівна',
                'department' => 'Відділ регулювання платформи ДАРТ',
                'position' => 'Член Комісії',
                'working_phone_number' => '101',
                'working_email' => 'commissioner@fake.com',
                'identification_number' => '111111111',
                'date_of_birth' => '1970-12-28 00:00:00',
                'term_of_office_start' => '1995-12-28 00:00:00',
                'term_of_office_end' => '2023-12-28 00:00:00',
                'work_place' => 'Дарт',
            ],
        ],
        [
            'user' => [
                'email' => 'barismerion@gmail.com',
                'password' => '123123123',
                'role' => 'commissioner',
                'is_activate_authorization_by_ecp' => true,
            ],
            'role' => [
                'full_name' => 'Пінчук Олександр Олександрович',
                'department' => 'Відділ регулювання платформи ДАРТ',
                'position' => 'Член Комісії',
                'working_phone_number' => '101',
                'working_email' => 'commissioner@fake.com',
                'identification_number' => '111111111',
                'date_of_birth' => '1970-12-28 00:00:00',
                'term_of_office_start' => '1995-12-28 00:00:00',
                'term_of_office_end' => '2023-12-28 00:00:00',
                'work_place' => 'Дарт',
            ],
        ],
        [
            'user' => [
                'email' => 'korolenkoj@gmail.com',
                'password' => '123123123',
                'role' => 'commissioner',
                'is_activate_authorization_by_ecp' => true,
            ],
            'role' => [
                'full_name' => 'Махорін Вячеслав Вячеславович',
                'department' => 'Відділ регулювання платформи ДАРТ',
                'position' => 'Член Комісії',
                'working_phone_number' => '101',
                'working_email' => 'commissioner@fake.com',
                'identification_number' => '111111111',
                'date_of_birth' => '1970-12-28 00:00:00',
                'term_of_office_start' => '1995-12-28 00:00:00',
                'term_of_office_end' => '2023-12-28 00:00:00',
                'work_place' => 'Дарт',
            ],
        ],
    ],
//    Hotel::class => [
//        [
//            'user' => [
//                'email' => 'hotel@fake.com',
//                'password' => '123123123',
//                'role' => 'hotel',
//                'is_activate_authorization_by_ecp' => true,
//            ],
//            'role' => [
//                'head_full_name' => 'Дмитро Новіков Володимирович',
//                'name_of_legal_entity' => 'ТОВ “Чумацький Шлях Василя”',
//                'state_id' => 11,
//                'settlement_id' => 31647,
//            ],
//        ],
//        [
//            'user' => [
//                'email' => 'hotel1@fake.com',
//                'password' => '123123123',
//                'role' => 'hotel',
//                'is_activate_authorization_by_ecp' => true,
//            ],
//            'role' => [
//                'head_full_name' => 'Дмитро Новіков Володимирович',
//                'name_of_legal_entity' => 'ТОВ “Чумацький Шлях Василя1”',
//                'state_id' => 11,
//                'settlement_id' => 31647,
//            ],
//        ],
//        [
//            'user' => [
//                'email' => 'hotel2@fake.com',
//                'password' => '123123123',
//                'role' => 'hotel',
//                'is_activate_authorization_by_ecp' => true,
//            ],
//            'role' => [
//                'head_full_name' => 'Дмитро Новіков Володимирович',
//                'name_of_legal_entity' => 'ТОВ “Чумацький Шлях Василя2”',
//                'state_id' => 11,
//                'settlement_id' => 31647,
//            ],
//        ],
//        [
//            'user' => [
//                'email' => 'hotel3@fake.com',
//                'password' => '123123123',
//                'role' => 'hotel',
//                'is_activate_authorization_by_ecp' => true,
//            ],
//            'role' => [
//                'head_full_name' => 'Дмитро Новіков Володимирович',
//                'name_of_legal_entity' => 'ТОВ “Чумацький Шлях Василя3”',
//                'state_id' => 11,
//                'settlement_id' => 31647,
//            ],
//        ],
//        [
//            'user' => [
//                'email' => 'hotel4@fake.com',
//                'password' => '123123123',
//                'role' => 'hotel',
//                'is_activate_authorization_by_ecp' => true,
//            ],
//            'role' => [
//                'head_full_name' => 'Дмитро Новіков Володимирович',
//                'name_of_legal_entity' => 'ТОВ “Чумацький Шлях Василя4”',
//                'state_id' => 11,
//                'settlement_id' => 31647,
//            ],
//        ],
//    ],
//    TourOperator::class => [
//        [
//            'user' => [
//                'email' => 'touroperator@fake.com',
//                'password' => '123123123',
//                'role' => 'tour_operator',
//                'is_activate_authorization_by_ecp' => true,
//            ],
//            'role' => [
//                'head_full_name' => 'Дмитро Новіков Володимирович',
//                'state_id' => 14,
//                'district_id' => 104,
//                'settlement_id' => 16222,
//            ],
//        ],
//    ],
 ];
