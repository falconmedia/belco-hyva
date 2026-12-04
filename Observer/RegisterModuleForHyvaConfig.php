<?php declare(strict_types=1);
/**
 * @package     Belco_Hyva
 * @since       version 0.4
 * @update      version 0.4.11.1
 * Copyrights 2024 Falcon Media. All rights reserved.
 * https://www.falconmedia.nl
 */

namespace Belco\Hyva\Observer;

use Magento\Framework\Component\ComponentRegistrar;
use Magento\Framework\DataObject;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * Adds this module to the Hyva Tailwind build config.
 */
class RegisterModuleForHyvaConfig implements ObserverInterface
{
    /** @var ComponentRegistrar */
    private ComponentRegistrar $componentRegistrar;

    /**
     * @param ComponentRegistrar $componentRegistrar
     */
    public function __construct(ComponentRegistrar $componentRegistrar)
    {
        $this->componentRegistrar = $componentRegistrar;
    }

    /**
     * Appends the module path to the Hyva config extensions.
     *
     * @param Observer $event
     * @return void
     */
    public function execute(Observer $event)
    {
        $config = $event->getData('config');
        if (!$config instanceof DataObject) {
            return;
        }

        $extensions = $config->hasData('extensions') ? $config->getData('extensions') : [];

        $path = $this->componentRegistrar->getPath(ComponentRegistrar::MODULE, 'Belco_Hyva');
        if ($path === null || !str_starts_with($path, BP)) {
            return;
        }

        // Only use the path relative to the Magento base dir
        $extensions[] = ['src' => substr($path, strlen(BP) + 1)];

        $config->setData('extensions', $extensions);
    }
}
