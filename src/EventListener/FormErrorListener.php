<?php

declare(strict_types=1);

namespace Hhcom\ContaoProjectBundle\EventListener;

use Contao\CoreBundle\DependencyInjection\Attribute\AsHook;
use Contao\CoreBundle\String\HtmlAttributes;
use Contao\Widget;

/**
 * Connects the error message with its form field, so that screen readers announce
 * it together with the field. The Contao core only does this for the help text.
 */
#[AsHook('parseWidget')]
class FormErrorListener
{
    private const ERROR = '<p class="error">';

    public function __invoke(string $buffer, Widget $widget): string
    {
        // The back end uses other classes for its error messages
        if (!$widget->hasErrors() || !str_contains($buffer, self::ERROR)) {
            return $buffer;
        }

        $fieldId = 'ctrl_'.$widget->id;
        $errorId = 'error_'.$fieldId;

        return preg_replace_callback(
            '/<(input|select|textarea|fieldset)(\s[^>]*\bid="'.preg_quote($fieldId, '/').'"[^>]*)>/',
            static function (array $matches) use ($errorId): string {
                $attributes = new HtmlAttributes($matches[2]);
                $attributes->set('aria-describedby', trim($errorId.' '.($attributes['aria-describedby'] ?? '')));

                // Groups of checkboxes and radio buttons do not support aria-invalid
                if ('fieldset' !== $matches[1]) {
                    $attributes->set('aria-invalid', 'true');
                }

                return '<'.$matches[1].$attributes.'>';
            },
            substr_replace($buffer, '<p class="error" id="'.$errorId.'">', strpos($buffer, self::ERROR), \strlen(self::ERROR)),
            1,
        );
    }
}
