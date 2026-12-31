<?php

declare(strict_types=1);

namespace Hhcom\ContaoProjectBundle\EventListener;

use Contao\ContentModel;
use Contao\CoreBundle\DependencyInjection\Attribute\AsHook;
use Hhcom\ContaoProjectBundle\Grid\GridClasses;

/**
 * Wraps content elements in a grid column. The markup is the same in the front
 * end and in the back end preview.
 */
#[AsHook('getContentElement')]
class ContentElementGridListener
{
    public function __construct(private readonly GridClasses $gridClasses)
    {
    }

    public function __invoke(ContentModel $model, string $buffer): string
    {
        if (!$model->add_grid || '' === trim($buffer) || \in_array($model->type, GridPaletteListener::EXCLUDED_TYPES['tl_content'], true)) {
            return $buffer;
        }

        return \sprintf('<div class="%s">%s</div>', htmlspecialchars($this->gridClasses->build($model->row())), $buffer);
    }
}
