<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Titik Cuaca untuk Lokasi Tertentu
    |--------------------------------------------------------------------------
    |
    | Cuaca OpenWeatherMap berbasis koordinat. Nama provinsi dan beberapa
    | kabupaten di Sulawesi Barat tidak dikenali oleh endpoint prakiraan,
    | sehingga dipetakan ke kota terdekat yang memiliki data cuaca.
    |
    */

    'lokasi' => [
        'sulawesi barat' => ['lat' => -2.6748, 'lon' => 118.8885, 'label' => 'Mamuju, Sulawesi Barat'],
        'sulbar' => ['lat' => -2.6748, 'lon' => 118.8885, 'label' => 'Mamuju, Sulawesi Barat'],
        'mamuju' => ['lat' => -2.6748, 'lon' => 118.8885, 'label' => 'Mamuju, Sulawesi Barat'],
        'majene' => ['lat' => -3.5403, 'lon' => 118.9707, 'label' => 'Majene, Sulawesi Barat'],
        'mamasa' => ['lat' => -2.9427309, 'lon' => 119.3761919, 'label' => 'Mamasa, Sulawesi Barat'],
        'polewali' => ['lat' => -3.4332204, 'lon' => 119.3527114, 'label' => 'Polewali, Sulawesi Barat'],
        'polewali mandar' => ['lat' => -3.4332204, 'lon' => 119.3527114, 'label' => 'Polewali, Sulawesi Barat'],
        'polman' => ['lat' => -3.4332204, 'lon' => 119.3527114, 'label' => 'Polewali, Sulawesi Barat'],
        'pasangkayu' => ['lat' => -1.1754171, 'lon' => 119.3638372, 'label' => 'Pasangkayu, Sulawesi Barat'],
        'mamuju utara' => ['lat' => -1.1754171, 'lon' => 119.3638372, 'label' => 'Pasangkayu, Sulawesi Barat'],
        'mamuju tengah' => ['lat' => -2.0787788, 'lon' => 119.29712, 'label' => 'Mamuju Tengah, Sulawesi Barat'],
        'mateng' => ['lat' => -2.0787788, 'lon' => 119.29712, 'label' => 'Mamuju Tengah, Sulawesi Barat'],
        'tobadak' => ['lat' => -2.0787788, 'lon' => 119.29712, 'label' => 'Mamuju Tengah, Sulawesi Barat'],
    ],

];
