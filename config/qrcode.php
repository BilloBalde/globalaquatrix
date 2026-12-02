<?php

return [
    /*
    |--------------------------------------------------------------------------
    | QR Code Format
    |--------------------------------------------------------------------------
    |
    | This option defines the format of the QR code image. Supported formats
    | include "png", "svg", "eps", "pdf", and "txt".
    |
    */
    'format' => 'png',

    /*
    |--------------------------------------------------------------------------
    | QR Code Size
    |--------------------------------------------------------------------------
    |
    | This option defines the pixel size of the QR code. The default is 200.
    | You can adjust this value to make the QR code larger or smaller.
    |
    */
    'size' => 200,

    /*
    |--------------------------------------------------------------------------
    | QR Code Margin
    |--------------------------------------------------------------------------
    |
    | This option defines the margin (in pixels) around the QR code.
    | The default margin is 1.
    |
    */
    'margin' => 1,

    /*
    |--------------------------------------------------------------------------
    | Error Correction Level
    |--------------------------------------------------------------------------
    |
    | This option defines the error correction level of the QR code.
    | Available options: 'L' (low), 'M' (medium), 'Q' (quartile), 'H' (high)
    |
    */
    'error_correction' => 'H',

    /*
    |--------------------------------------------------------------------------
    | QR Code Foreground Color
    |--------------------------------------------------------------------------
    |
    | This option defines the foreground color of the QR code.
    | You can specify RGB values as an array [R, G, B].
    |
    */
    'foreground_color' => [0, 0, 0],

    /*
    |--------------------------------------------------------------------------
    | QR Code Background Color
    |--------------------------------------------------------------------------
    |
    | This option defines the background color of the QR code.
    | You can specify RGB values as an array [R, G, B].
    |
    */
    'background_color' => [255, 255, 255],

    /*
    |--------------------------------------------------------------------------
    | QR Code Writer
    |--------------------------------------------------------------------------
    |
    | This option defines the writer used to generate the QR code.
    | The default uses the GD library which is commonly available.
    |
    */
    'writer' => 'png',

    /*
    |--------------------------------------------------------------------------
    | QR Code Encoding
    |--------------------------------------------------------------------------
    |
    | This option defines the encoding of the QR code data.
    |
    */
    'encoding' => 'UTF-8',

    /*
    |--------------------------------------------------------------------------
    | QR Code Version
    |--------------------------------------------------------------------------
    |
    | This option defines the version of the QR code (1 to 40).
    | If set to null, the library will automatically determine the version.
    |
    */
    'version' => null,

    /*
    |--------------------------------------------------------------------------
    | Connect (Logo)
    |--------------------------------------------------------------------------
    |
    | This option allows you to add a logo/image to the center of the QR code.
    |
    */
    'connect' => [
        'path' => null,
        'size' => 50,
    ],

    /*
    |--------------------------------------------------------------------------
    | Laravel Cache
    |--------------------------------------------------------------------------
    |
    | This option allows you to cache generated QR codes for better performance.
    |
    */
    'cache' => [
        'enabled' => false,
        'ttl' => 60,
    ],
];