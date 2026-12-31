<?php

declare(strict_types=1);

namespace Hhcom\ContaoProjectBundle\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Finder\Finder;
use Symfony\Component\HttpKernel\Event\RequestEvent;

/**
 * Contao uses the date of an SCSS file to find out if it has changed, but it does not
 * check its imports. In debug mode, this listener passes the date of the imports on, so
 * that the browser and the production mode do not use an old version.
 */
#[AsEventListener(priority: 32)]
class ScssRefreshListener
{
    private const array ENTRY_FILES = ['main.scss', 'backend.scss'];

    public function __construct(
        private readonly string $projectDir,
        private readonly string $stylePath,
        private readonly bool $debug,
    ) {
    }

    public function __invoke(RequestEvent $event): void
    {
        $dir = $this->projectDir.'/'.$this->stylePath;

        if (!$this->debug || !$event->isMainRequest() || !is_dir($dir)) {
            return;
        }

        $latest = 0;

        foreach (Finder::create()->files()->name('*.scss')->in($dir) as $file) {
            $latest = max($latest, $file->getMTime());
        }

        foreach (self::ENTRY_FILES as $name) {
            if (is_file("$dir/$name") && filemtime("$dir/$name") < $latest) {
                touch("$dir/$name", $latest);
            }
        }
    }
}
