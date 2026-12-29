<?php
// Tarife sözlüğü (ilişkisel dizi). null = o süre kiralanmıyor.
$TARIFE = [
    '1' => ['ad' => 'Kayak takımı', 's' => 150,  'g' => 600, 'h' => 3000],
    '2' => ['ad' => 'Snowboard',    's' => 180,  'g' => 700, 'h' => 3500],
    '3' => ['ad' => 'Kask',         's' => null, 'g' => 50,  'h' => null],
];
$SURELER = ['s' => 'saat', 'g' => 'gün', 'h' => 'hafta'];
const COCUK_INDIRIMI = 0.30;
