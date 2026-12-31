<?php

declare(strict_types=1);

use Hhcom\ContaoProjectBundle\Grid\GridClasses;

// The palettes are extended in the GridPaletteListener

foreach (array_keys(GridClasses::BREAKPOINTS) as $breakpoint) {
    $GLOBALS['TL_DCA']['tl_form_field']['fields']['grid_'.$breakpoint] = [
        'inputType' => 'select',
        'options' => ['auto', ...array_map(strval(...), range(1, GridClasses::COLUMNS))],
        'reference' => &$GLOBALS['TL_LANG']['MSC']['grid_width'],
        'eval' => ['includeBlankOption' => true, 'tl_class' => 'w33'],
    ];
}

$GLOBALS['TL_DCA']['tl_form_field']['fields']['grid_mobile']['default'] = (string) GridClasses::COLUMNS;

unset($breakpoint);
