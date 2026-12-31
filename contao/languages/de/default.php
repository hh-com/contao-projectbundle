<?php

declare(strict_types=1);

$GLOBALS['TL_LANG']['MSC']['grid_width'] = ['auto' => 'Automatisch (restliche Breite)'];
$GLOBALS['TL_LANG']['MSC']['grid_offset'] = ['0' => 'Kein Abstand'];

for ($i = 1; $i <= 12; ++$i) {
    $GLOBALS['TL_LANG']['MSC']['grid_width'][$i] = $i.'/12';
    $GLOBALS['TL_LANG']['MSC']['grid_offset'][$i] = $i.'/12';
}

$GLOBALS['TL_LANG']['MSC']['grid_width'][6] = '6/12 (halbe Breite)';
$GLOBALS['TL_LANG']['MSC']['grid_width'][12] = '12/12 (volle Breite)';
