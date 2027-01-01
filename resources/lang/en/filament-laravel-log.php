<?php

return [
    'navigation' => [
        'group' => 'System',
        'label' => 'Logs',
    ],

    'page' => [
        'title' => 'Logs',

        'form' => [
            'placeholder' => 'Select or search a log file...',
        ],

        'search' => [
            'placeholder' => 'Search for',
            'all' => 'All',
            'counter' => '$0 of $1',
            'regex' => 'Regular expression',
            'case_sensitive' => 'Match case',
            'whole_word' => 'Whole words',
            'in_selection' => 'Only in the selected text',
        ],

        'file_not_found' => [
            'title' => 'Log file not found',
            'body' => 'The file ":file" does not exist. It may have been deleted already, because old log files are usually removed after some days.',
        ],
    ],

    'actions' => [
        'clear' => [
            'label' => 'Clear',

            'modal' => [
                'heading' => 'Clear Site Logs?',
                'description' => 'Are you sure you want to clear all site logs?',

                'actions' => [
                    'confirm' => 'Clear',
                ],
            ],
        ],

        'jumpToStart' => [
            'label' => 'Jump to Start',
        ],

        'jumpToEnd' => [
            'label' => 'Jump to End',
        ],

        'refresh' => [
            'label' => 'Refresh',
        ],

        'search' => [
            'label' => 'Search',
        ],
    ],
];
