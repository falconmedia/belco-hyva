<?php declare(strict_types=1);
/**
 * @package     Belco_Hyva
 * @since       version 0.4.11.1
 * Copyrights 2026 Falcon Media. All rights reserved.
 * https://www.falconmedia.nl
 */

namespace Belco\Hyva\ViewModel;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Store-level widget status; uses no customer data, so it is safe in full page cache.
 */
class WidgetStatus implements ArgumentInterface
{
    private const XML_PATH_SHOP_ID = 'belco_settings/general/shop_id';

    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig
    ) {
    }

    /**
     * Whether a Shop id is configured for the current store.
     *
     * @return bool
     */
    public function isEnabled(): bool
    {
        $shopId = $this->scopeConfig->getValue(self::XML_PATH_SHOP_ID, ScopeInterface::SCOPE_STORE);

        return is_scalar($shopId) && trim((string)$shopId) !== '';
    }
}
