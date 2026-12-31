<?php

declare(strict_types=1);

$lang = &$GLOBALS['TL_LANG']['tl_content'];

$lang['grid_legend'] = 'Grid';
$lang['add_grid'] = ['Grid aktivieren', 'Das Element als Spalte im 12-spaltigen Grid ausgeben.'];
$lang['grid_mobile'] = ['Breite Mobil', 'Gilt ab 600 Pixel. Auf schmaleren Bildschirmen nimmt jedes Element die volle Breite ein.'];
$lang['grid_tablet'] = ['Breite Tablet', 'Gilt ab 900 Pixel. Leer lassen, um die Breite für Mobil zu übernehmen.'];
$lang['grid_desktop'] = ['Breite Desktop', 'Gilt ab 1200 Pixel. Leer lassen, um die Breite für Tablet zu übernehmen.'];
$lang['grid_offset_left_mobile'] = ['Abstand links Mobil', 'Leere Spalten links neben dem Element ab 600 Pixel.'];
$lang['grid_offset_left_tablet'] = ['Abstand links Tablet', 'Leere Spalten links neben dem Element ab 900 Pixel.'];
$lang['grid_offset_left_desktop'] = ['Abstand links Desktop', 'Leere Spalten links neben dem Element ab 1200 Pixel.'];
$lang['grid_offset_right_mobile'] = ['Abstand rechts Mobil', 'Leere Spalten rechts neben dem Element ab 600 Pixel.'];
$lang['grid_offset_right_tablet'] = ['Abstand rechts Tablet', 'Leere Spalten rechts neben dem Element ab 900 Pixel.'];
$lang['grid_offset_right_desktop'] = ['Abstand rechts Desktop', 'Leere Spalten rechts neben dem Element ab 1200 Pixel.'];
$lang['grid_fullwidth'] = ['Volle Bildschirmbreite', 'Das Element über den Inhaltsbereich hinaus verbreitern. Nur sinnvoll bei einer Breite von 12/12.'];
$lang['grid_backgroundcolor'] = ['Hintergrundfarbe', 'Die Hintergrundfarbe des Elements.'];
$lang['grid_bottomspace'] = ['Abstand unten', 'Der Abstand zum nächsten Element.'];
$lang['grid_content_align'] = ['Ausrichtung des Inhalts', 'Standard ist linksbündig.'];
$lang['grid_vertical_align'] = ['Vertikal zentrieren', 'Die Elemente der Gruppe in jeder Zeile vertikal zentrieren.'];
$lang['grid_paddingless'] = ['Ohne Innenabstand', 'Den Abstand zwischen Rand und Inhalt entfernen.'];

$lang['grid_fullwidth_options'] = [
    'fullwidth' => 'Inhalt ohne Seitenabstand',
    'fullwidthpadding' => 'Inhalt mit Seitenabstand',
    'fullwidthbg' => 'Nur die Hintergrundfarbe',
];

$lang['grid_backgroundcolor_options'] = [
    'bgcolor1' => 'Hellgrau',
    'bgcolor2' => 'Akzentfarbe',
    'bgcolor3' => 'Dunkel',
];

$lang['grid_bottomspace_options'] = [
    'bottomspace0' => 'Kein Abstand',
    'bottomspaceMin' => 'Klein',
    'bottomspace1-5x' => '1,5-fach',
    'bottomspace2x' => '2-fach',
];

$lang['grid_content_align_options'] = [
    'center' => 'Zentriert',
    'right' => 'Rechtsbündig',
];

unset($lang);
