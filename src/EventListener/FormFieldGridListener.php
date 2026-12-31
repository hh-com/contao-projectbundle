<?php

declare(strict_types=1);

namespace Hhcom\ContaoProjectBundle\EventListener;

use Contao\CoreBundle\DependencyInjection\Attribute\AsHook;
use Contao\Widget;
use Hhcom\ContaoProjectBundle\Grid\GridClasses;

/**
 * Wraps the fields of the form generator in a grid column. The markup is the same
 * in the front end and in the back end preview.
 */
#[AsHook('parseWidget')]
class FormFieldGridListener
{
    public function __construct(private readonly GridClasses $gridClasses)
    {
    }

    public function __invoke(string $buffer, Widget $widget): string
    {
        // A new field has a default width, even if its type does not show the grid settings
        if (\in_array($widget->type, GridPaletteListener::EXCLUDED_TYPES['tl_form_field'], true)) {
            return $buffer;
        }

        // The list in the back end passes the raw record: the settings are still in "jsonData"
        $data = \is_string($widget->jsonData) ? json_decode($widget->jsonData, true) : [];
        $row = [];

        foreach (array_keys(GridClasses::BREAKPOINTS) as $breakpoint) {
            // No "??" here, because it would ask the widget for __isset() first
            $row['grid_'.$breakpoint] = $widget->{'grid_'.$breakpoint} ?: ($data['grid_'.$breakpoint] ?? null);
        }

        // Only form generator fields have grid settings
        if (!array_filter($row) || '' === trim($buffer)) {
            return $buffer;
        }

        return \sprintf('<div class="%s">%s</div>', htmlspecialchars($this->gridClasses->build($row)), $buffer);
    }
}
