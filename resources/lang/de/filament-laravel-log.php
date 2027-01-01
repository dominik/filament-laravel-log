<?php

return [
    'navigation' => [
        'label' => 'Logs',
    ],

    'page' => [
        'form' => [
            'placeholder' => 'Logfile auswählen oder suchen...',
        ],

        'search' => [
            'placeholder' => 'Suchen nach',
            'all' => 'Alle',
            'counter' => '$0 von $1',
            'regex' => 'Regulärer Ausdruck',
            'case_sensitive' => 'Gross-/Kleinschreibung beachten',
            'whole_word' => 'Ganze Wörter',
            'in_selection' => 'Nur im markierten Text',
        ],

        'file_not_found' => [
            'title' => 'Logdatei nicht gefunden',
            'body' => 'Die Datei ":file" existiert nicht. Vielleicht wurde sie bereits gelöscht, da alte Logdateien meist nach einigen Tagen entfernt werden.',
        ],
    ],

    'actions' => [
        'clear' => [
            'label' => 'Leeren',

            'modal' => [
                'heading' => 'Diese Logdatei leeren?',
                'description' => 'Der ganze Inhalt der ausgewählten Datei wird gelöscht. Dies kann nicht rückgängig gemacht werden.',

                'actions' => [
                    'confirm' => 'Leeren',
                ],
            ],
        ],

        'jumpToStart' => [
            'label' => 'Springe zum Anfang',
        ],

        'jumpToEnd' => [
            'label' => 'Springe zum Ende',
        ],

        'refresh' => [
            'label' => 'Neu laden',
        ],

        'search' => [
            'label' => 'Suchen',
        ],
    ],

    'notifications' => [
        'unreadable' => 'Die Datei konnte nicht gelesen werden.',
        'unwritable' => 'Die Datei konnte nicht geleert werden.',
    ],
];
