<?php

declare(strict_types=1);

namespace Hhcom\ContaoProjectBundle\EventListener;

use Contao\Config;
use Contao\System;
use Contao\Combiner;
use Contao\StringUtil;

class InitializeSystemListener
{
    public function __invoke(): void
    {
        if (!System::getContainer()->get('request_stack')->getCurrentRequest()) {
            return;
        }

        $request = System::getContainer()->get('request_stack')->getCurrentRequest();
        $scopeMatcher = System::getContainer()->get('contao.routing.scope_matcher');

        if ($scopeMatcher->isBackendRequest($request)) {
            $backendCssFile = '/bundles/contaoproject/style/backend.scss';
            $objCombiner = new Combiner();
            if (file_exists(getcwd() . $backendCssFile)) {
                $options = StringUtil::resolveFlaggedUrl($backendCssFile);
                $objCombiner->add($backendCssFile, $options->mtime, $options->media);
                $GLOBALS['TL_CSS'][] = $objCombiner->getCombinedFile();
            }

            $GLOBALS['TL_JAVASCRIPT'][] = 'bundles/contaoproject/script/backend.js';
        } else {

            if (System::getContainer()->getParameter('kernel.debug') || Config::get('cssCacheBuster')) {
                $this->updateCacheBuster();
            }
        }
    }

    /**
     * Regenerate the CSS cachebuster file. Include _cachebuster.scss in your layout as an external SCSS file.
     */
    public function updateCacheBuster(): void
    {
        $path = System::getContainer()->getParameter('kernel.project_dir') . '/files/project/style/_cachebuster.scss';
        @file_put_contents($path, ".cachebuster::before{content:'" . time() . "'};");
    }
}
