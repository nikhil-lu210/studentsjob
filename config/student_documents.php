<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Student identity documents by status
    |--------------------------------------------------------------------------
    |
    | Confirm document labels with NUP Career Services / Civil Registry before
    | production copy is finalised. student_status also drives the future
    | compliance engine (work-hour rules).
    |
    */

    'identity_document' => [
        'label' => 'Passport or national ID',
        'number_attribute' => 'passport_no',
        'upload_attribute' => 'passport_document_path',
    ],

    'student_id' => [
        'label' => 'Student ID',
        'attribute' => 'student_id',
    ],

    'house_address' => [
        'label' => 'House address',
        'attribute' => 'house_address',
    ],

    'statuses' => [
        'cypriot' => [
            'residence_document' => null,
        ],
        'eu' => [
            'residence_document' => [
                'type' => 'eu_registration',
                'label' => 'EU / EEA registration certificate',
                'number_attribute' => 'residence_doc_no',
                'upload_attribute' => 'residence_document_path',
            ],
        ],
        'third_country' => [
            'residence_document' => [
                'type' => 'arc',
                'label' => 'Alien Registration Card (ARC)',
                'number_attribute' => 'residence_doc_no',
                'upload_attribute' => 'residence_document_path',
            ],
        ],
    ],

];
