<?php

namespace Hhcom\ContaoProjectBundle\EventListener;

use Contao\Form;

class CompileFormFieldsListener
{
    public function __invoke(array $fields, string $formId, Form $form): array
    {
        foreach ($fields as $field) {
            if ($field->grid_css) {
                $field->prefix = trim($field->prefix . ' ' . $field->grid_css);
            }
        }

        return $fields;
    }
}
