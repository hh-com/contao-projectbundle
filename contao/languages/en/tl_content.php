<?php

declare(strict_types=1);

$lang = &$GLOBALS['TL_LANG']['tl_content'];

$lang['grid_legend'] = 'Grid';
$lang['add_grid'] = ['Enable the grid', 'Output the element as a column of the 12-column grid.'];
$lang['grid_mobile'] = ['Mobile width', 'Applies from 600 pixels. On smaller screens, every element takes the full width.'];
$lang['grid_tablet'] = ['Tablet width', 'Applies from 900 pixels. Leave empty to use the mobile width.'];
$lang['grid_desktop'] = ['Desktop width', 'Applies from 1200 pixels. Leave empty to use the tablet width.'];
$lang['grid_offset_left_mobile'] = ['Left offset mobile', 'Empty columns to the left of the element from 600 pixels.'];
$lang['grid_offset_left_tablet'] = ['Left offset tablet', 'Empty columns to the left of the element from 900 pixels.'];
$lang['grid_offset_left_desktop'] = ['Left offset desktop', 'Empty columns to the left of the element from 1200 pixels.'];
$lang['grid_offset_right_mobile'] = ['Right offset mobile', 'Empty columns to the right of the element from 600 pixels.'];
$lang['grid_offset_right_tablet'] = ['Right offset tablet', 'Empty columns to the right of the element from 900 pixels.'];
$lang['grid_offset_right_desktop'] = ['Right offset desktop', 'Empty columns to the right of the element from 1200 pixels.'];
$lang['grid_fullwidth'] = ['Full screen width', 'Extend the element beyond the content area. Only useful with a width of 12/12.'];
$lang['grid_backgroundcolor'] = ['Background color', 'The background color of the element.'];
$lang['grid_bottomspace'] = ['Bottom spacing', 'The distance to the next element.'];
$lang['grid_content_align'] = ['Content alignment', 'The default is left-aligned.'];
$lang['grid_vertical_align'] = ['Center vertically', 'Center the elements of the group vertically in every row.'];
$lang['grid_paddingless'] = ['No inner spacing', 'Remove the spacing between the edge and the content.'];

$lang['grid_fullwidth_options'] = [
    'fullwidth' => 'Content without side spacing',
    'fullwidthpadding' => 'Content with side spacing',
    'fullwidthbg' => 'Background color only',
];

$lang['grid_backgroundcolor_options'] = [
    'bgcolor1' => 'Light gray',
    'bgcolor2' => 'Accent color',
    'bgcolor3' => 'Dark',
];

$lang['grid_bottomspace_options'] = [
    'bottomspace0' => 'No spacing',
    'bottomspaceMin' => 'Small',
    'bottomspace1-5x' => '1.5 times',
    'bottomspace2x' => 'Double',
];

$lang['grid_content_align_options'] = [
    'center' => 'Centered',
    'right' => 'Right-aligned',
];

unset($lang);
