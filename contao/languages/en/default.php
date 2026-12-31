<?php

declare(strict_types=1);

$GLOBALS['TL_LANG']['MSC']['grid_width'] = ['auto' => 'Automatic (remaining width)'];
$GLOBALS['TL_LANG']['MSC']['grid_offset'] = ['0' => 'No offset'];

for ($i = 1; $i <= 12; ++$i) {
    $GLOBALS['TL_LANG']['MSC']['grid_width'][$i] = $i.'/12';
    $GLOBALS['TL_LANG']['MSC']['grid_offset'][$i] = $i.'/12';
}

$GLOBALS['TL_LANG']['MSC']['grid_width'][6] = '6/12 (half width)';
$GLOBALS['TL_LANG']['MSC']['grid_width'][12] = '12/12 (full width)';
