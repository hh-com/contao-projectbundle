<?php

declare(strict_types=1);

use Hhcom\ContaoProjectBundle\Grid\GridClasses;

// None of these fields has an "sql" key: Contao stores them in the "jsonData" column.
// The palettes are extended in the GridPaletteListener.

$GLOBALS['TL_DCA']['tl_content']['palettes']['__selector__'][] = 'add_grid';

$fields = &$GLOBALS['TL_DCA']['tl_content']['fields'];

$fields['add_grid'] = [
    'inputType' => 'checkbox',
    'default' => true,
    'eval' => ['submitOnChange' => true, 'tl_class' => 'w50 m12'],
];

$columns = array_map(strval(...), range(1, GridClasses::COLUMNS));

foreach (array_keys(GridClasses::BREAKPOINTS) as $breakpoint) {
    $fields['grid_'.$breakpoint] = [
        'inputType' => 'select',
        'options' => ['auto', ...$columns],
        'reference' => &$GLOBALS['TL_LANG']['MSC']['grid_width'],
        'eval' => ['includeBlankOption' => true, 'tl_class' => 'w33'],
    ];
}

$fields['grid_mobile']['default'] = (string) GridClasses::COLUMNS;

foreach (['left', 'right'] as $side) {
    foreach (array_keys(GridClasses::BREAKPOINTS) as $breakpoint) {
        $fields['grid_offset_'.$side.'_'.$breakpoint] = [
            'inputType' => 'select',
            'options' => ['0', ...$columns],
            'reference' => &$GLOBALS['TL_LANG']['MSC']['grid_offset'],
            'eval' => ['includeBlankOption' => true, 'tl_class' => 'w33'],
        ];
    }
}

$fields['grid_fullwidth'] = [
    'inputType' => 'select',
    'options' => ['fullwidth', 'fullwidthpadding', 'fullwidthbg'],
    'reference' => &$GLOBALS['TL_LANG']['tl_content']['grid_fullwidth_options'],
    'eval' => ['includeBlankOption' => true, 'tl_class' => 'w50'],
];

$fields['grid_backgroundcolor'] = [
    'inputType' => 'select',
    'options' => ['bgcolor1', 'bgcolor2', 'bgcolor3'],
    'reference' => &$GLOBALS['TL_LANG']['tl_content']['grid_backgroundcolor_options'],
    'eval' => ['includeBlankOption' => true, 'tl_class' => 'w50'],
];

$fields['grid_bottomspace'] = [
    'inputType' => 'select',
    'options' => ['bottomspace0', 'bottomspaceMin', 'bottomspace1-5x', 'bottomspace2x'],
    'reference' => &$GLOBALS['TL_LANG']['tl_content']['grid_bottomspace_options'],
    'eval' => ['includeBlankOption' => true, 'tl_class' => 'w50'],
];

$fields['grid_content_align'] = [
    'inputType' => 'select',
    'options' => ['center', 'right'],
    'reference' => &$GLOBALS['TL_LANG']['tl_content']['grid_content_align_options'],
    'eval' => ['includeBlankOption' => true, 'tl_class' => 'w50'],
];

$fields['grid_paddingless'] = [
    'inputType' => 'checkbox',
    'eval' => ['tl_class' => 'w50'],
];

// Only available for element groups, see GridPaletteListener
$fields['grid_vertical_align'] = [
    'inputType' => 'checkbox',
    'eval' => ['tl_class' => 'w50 clr'],
];

$GLOBALS['TL_DCA']['tl_content']['subpalettes']['add_grid'] = implode(',', [
    'grid_mobile', 'grid_tablet', 'grid_desktop',
    'grid_offset_left_mobile', 'grid_offset_left_tablet', 'grid_offset_left_desktop',
    'grid_offset_right_mobile', 'grid_offset_right_tablet', 'grid_offset_right_desktop',
    'grid_fullwidth', 'grid_backgroundcolor', 'grid_bottomspace', 'grid_content_align',
    'grid_paddingless',
]);

unset($fields, $columns, $side, $breakpoint);
