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

    'storage_disk' => 'private',

    'residence_upload_label' => 'Residence document',

    'required_for_all' => [
        [
            'attribute' => 'passport_no',
            'label' => 'Passport or national ID number',
            'review_label' => 'Passport or national ID',
            'rules' => ['string', 'max:64'],
            'mask_in_review' => true,
        ],
        [
            'attribute' => 'passport_document_path',
            'label' => 'Passport document',
            'rules' => ['string', 'max:500'],
            'upload' => true,
            'include_in_review' => false,
        ],
        [
            'attribute' => 'student_id',
            'label' => 'Student ID',
            'rules' => ['string', 'max:64'],
        ],
        [
            'attribute' => 'house_address',
            'label' => 'House address',
            'rules' => ['string', 'max:500'],
        ],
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
