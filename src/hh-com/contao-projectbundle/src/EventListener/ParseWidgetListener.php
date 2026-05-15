<?php

namespace Hhcom\ContaoProjectBundle\EventListener;

use Contao\Input;
use Contao\Widget;

class ParseWidgetListener
{
    public function __invoke(string $buffer, Widget $widget): string
    {
        if (Input::get('table') === 'tl_form_field' && Input::get('act') !== 'edit') {
            $buffer .= '<span class="begridhelper" data-gridstyle="' . trim($widget->grid_css) . '">' . $widget->grid_css . '</span>';
        }

        return $buffer;
    }
}
