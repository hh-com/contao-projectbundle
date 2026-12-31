<?php

declare(strict_types=1);

namespace Hhcom\ContaoProjectBundle\ContaoManager;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use Hhcom\ContaoProjectBundle\ContaoProjectBundle;

class Plugin implements BundlePluginInterface
{
    public function getBundles(ParserInterface $parser): array
    {
        return [
            BundleConfig::create(ContaoProjectBundle::class)
                ->setLoadAfter([ContaoCoreBundle::class]),
        ];
    }
}
