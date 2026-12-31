<?php

declare(strict_types=1);

namespace Hhcom\ContaoProjectBundle\Grid;

/**
 * Turns the grid settings of a record into CSS classes.
 *
 * The class names are defined in files/project/style/theme/layout/_grid.scss.
 */
class GridClasses
{
    public const int COLUMNS = 12;

    /**
     * Breakpoint name (used in the field names) => CSS class suffix.
     */
    public const array BREAKPOINTS = [
        'mobile' => '',
        'tablet' => '-md',
        'desktop' => '-lg',
    ];

    /**
     * @param array<string, mixed> $row A tl_content or tl_form_field record
     */
    public function build(array $row): string
    {
        $classes = [
            'element',
            ...$this->getWidths($row),
            ...$this->getOffsets($row),
            $row['grid_backgroundcolor'] ?? null,
            $row['grid_fullwidth'] ?? null,
            $row['grid_bottomspace'] ?? null,
            \in_array($row['grid_content_align'] ?? null, ['center', 'right'], true) ? 'text-'.$row['grid_content_align'] : null,
            ($row['grid_vertical_align'] ?? null) ? 'is-vertical-align' : null,
            ($row['grid_paddingless'] ?? null) ? 'is-paddingless' : null,
        ];

        return implode(' ', array_filter($classes));
    }

    /**
     * @return list<string>
     */
    private function getWidths(array $row): array
    {
        $classes = [];

        foreach (self::BREAKPOINTS as $breakpoint => $suffix) {
            $width = (string) ($row['grid_'.$breakpoint] ?? '');

            if ('auto' === $width) {
                $classes[] = 'col'.$suffix;
            } elseif ($this->isColumn($width)) {
                $classes[] = 'col-'.$width.$suffix;
            }
        }

        // An element always needs a width, otherwise it would not be part of the grid
        return $classes ?: ['col-'.self::COLUMNS];
    }

    /**
     * @return list<string>
     */
    private function getOffsets(array $row): array
    {
        $classes = [];

        foreach (['left', 'right'] as $side) {
            foreach (self::BREAKPOINTS as $breakpoint => $suffix) {
                $offset = (string) ($row['grid_offset_'.$side.'_'.$breakpoint] ?? '');

                // "0" is a valid value, it resets the offset of a smaller breakpoint
                if ('0' === $offset || $this->isColumn($offset)) {
                    $classes[] = 'offset-'.$side.'-'.$offset.$suffix;
                }
            }
        }

        return $classes;
    }

    private function isColumn(string $value): bool
    {
        return ctype_digit($value) && $value >= 1 && $value <= self::COLUMNS;
    }
}
