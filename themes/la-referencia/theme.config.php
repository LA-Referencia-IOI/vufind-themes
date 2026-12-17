<?php
return [
    'extends' => 'bootstrap5',
    'favicon' => 'https://cdn.jsdelivr.net/gh/LA-Referencia-IOI/vufind-themes@main/themes/la-referencia/images/favicon.ico',
    'css' => [
        ['file' => 'compiled.css', 'disabled' => true],
        ['file' => 'https://cdn.jsdelivr.net/gh/LA-Referencia-IOI/vufind-themes@main/themes/la-referencia/css/compiled.css'],
        ['file' => 'print.css', 'disabled' => true],
        ['file' => 'https://cdn.jsdelivr.net/gh/LA-Referencia-IOI/vufind@la-referencia-prd/themes/bootstrap5/css/print.css', 'media' => 'print'],
    ],
    'icons' => [
        'sets' => [
            'FontAwesome' => [
                'src' => 'https://cdn.jsdelivr.net/gh/LA-Referencia-IOI/vufind-themes@main/themes/la-referencia/css/compiled.css',
            ],
        ],
    ],
    'js' => [
        ['file' => 'https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js', 'priority' => 130],
        ['file' => 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js', 'priority' => 140],
        ['file' => 'https://cdn.jsdelivr.net/gh/LA-Referencia-IOI/vufind@la-referencia-prd/themes/bootstrap5/js/common.js', 'priority' => 310],
        ['file' => 'https://cdn.jsdelivr.net/gh/LA-Referencia-IOI/vufind@la-referencia-prd/themes/bootstrap5/js/lightbox.js', 'priority' => 330],
        ['file' => 'https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js', 'priority' => 110],
        ['file' => 'vendor/popper.min.js', 'disabled' => true],
        ['file' => 'vendor/bootstrap.min.js', 'disabled' => true],
        ['file' => 'common.js', 'disabled' => true],
        ['file' => 'lightbox.js', 'disabled' => true],
        ['file' => 'vendor/jquery.min.js', 'disabled' => true],
    ],

    /**
     * The following is all custom attributes for this theme
     * in order to demonstrate the themeConfig view helper.
     */
    'home-content' => [
        'links' => [
            'Setup' => 'install-home',
            'Dev Tools' => 'devtools-home',
        ],
    ],
    'header-nav' => parse_ini_file('header-nav.ini', true),
];
