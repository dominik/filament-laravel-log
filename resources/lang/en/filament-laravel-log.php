<?php

return [
    'navigation' => [
        'label' => 'Logs',
    ],

    'page' => [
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
                'heading' => 'Clear this log file?',
                'description' => 'Everything in the selected file will be deleted. This cannot be undone.',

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

    'notifications' => [
        'unreadable' => 'The file could not be read.',
        'unwritable' => 'The file could not be cleared.',
    ],
];
