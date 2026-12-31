<?php

declare(strict_types=1);

use Contao\CoreBundle\DataContainer\PaletteManipulator;

$GLOBALS['TL_DCA']['tl_page']['fields']['headerImage'] = [
    'inputType' => 'fileTree',
    'eval' => ['filesOnly' => true, 'fieldType' => 'radio', 'extensions' => '%contao.image.valid_extensions%', 'tl_class' => 'clr'],
];

$GLOBALS['TL_DCA']['tl_page']['fields']['headerImageSize'] = [
    'inputType' => 'imageSize',
    'reference' => &$GLOBALS['TL_LANG']['MSC'],
    'options_callback' => ['contao.listener.image_size_options', '__invoke'],
    'eval' => ['rgxp' => 'natural', 'includeBlankOption' => true, 'nospace' => true, 'helpwizard' => true, 'tl_class' => 'w50'],
];

PaletteManipulator::create()
    ->addLegend('header_image_legend', 'meta_legend', PaletteManipulator::POSITION_AFTER)
    ->addField(['headerImage', 'headerImageSize'], 'header_image_legend', PaletteManipulator::POSITION_APPEND)
    ->applyToPalette('regular', 'tl_page')
;
