<?php

declare(strict_types=1);

namespace Hhcom\ContaoProjectBundle\EventListener;

use Contao\Combiner;
use Contao\CoreBundle\Framework\ContaoFramework;
use Contao\CoreBundle\Routing\ScopeMatcher;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\RequestEvent;

/**
 * Loads the grid of the theme in the back end.
 */
#[AsEventListener]
class BackendStyleListener
{
    public function __construct(
        private readonly ContaoFramework $framework,
        private readonly ScopeMatcher $scopeMatcher,
        private readonly string $projectDir,
        private readonly string $stylePath,
    ) {
    }

    public function __invoke(RequestEvent $event): void
    {
        $file = $this->stylePath.'/backend.scss';

        if (!$this->scopeMatcher->isBackendMainRequest($event) || !is_file($this->projectDir.'/'.$file)) {
            return;
        }

        $this->framework->initialize();

        $combiner = $this->framework->createInstance(Combiner::class);
        $combiner->add($file);

        $GLOBALS['TL_CSS'][] = $combiner->getCombinedFile();
    }
}
