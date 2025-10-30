<?php

declare(strict_types=1);

namespace Buten\GuestRestriction\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;

class ConfigHelper extends AbstractHelper
{
    /**
     * Array of required URI
     */
    public const SERVICE_ROUTES = [
        'customer/account/loginPost',
        'customer/account/createpost',
        'customer/account/forgotpasswordpost',
    ];

    /**
     * Constructor
     *
     * @param Context $context
     * @param StoreManagerInterface $storeManager
     */
    public function __construct(
        Context $context,
        protected StoreManagerInterface $storeManager
    ) {
        parent::__construct($context);
    }

    /**
     * Is Enabled
     *
     * @return mixed
     * @throws NoSuchEntityException
     */
    public function isEnabled(): mixed
    {
        return $this->scopeConfig->getValue(
            'buten_guest_restriction/general/enable',
            ScopeInterface::SCOPE_STORE,
            $this->getStoreId()
        );
    }

    /**
     * Get allowed pages
     *
     * @return string[]
     * @throws NoSuchEntityException
     */
    public function getAllowedPages(): array
    {
        $value = $this->scopeConfig->getValue(
            'buten_guest_restriction/general/pages',
            ScopeInterface::SCOPE_STORE,
            $this->getStoreId()
        );

        if (!$value) {
            return [];
        }

        return  $this->prepareValue($value);
    }

    /**
     * Remove blocks enabled
     *
     * @return mixed
     * @throws NoSuchEntityException
     */
    public function removeBlocks(): mixed
    {
        return $this->scopeConfig->getValue(
            'buten_guest_restriction/general/remove_blocks',
            ScopeInterface::SCOPE_STORE,
            $this->getStoreId()
        );
    }

    /**
     * Get blocks to remove
     *
     * @return string[]
     * @throws NoSuchEntityException
     */
    public function getBlocks(): array
    {
        $value = $this->scopeConfig->getValue(
            'buten_guest_restriction/general/blocks',
            ScopeInterface::SCOPE_STORE,
            $this->getStoreId()
        );

        if (!$value) {
            return [];
        }

        return $this->prepareValue($value);
    }

    /**
     * Prepare multiline value
     *
     * @param string $value
     *
     * @return string[]
     */
    protected function prepareValue(string $value): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $value);
        return array_filter(array_map('trim', $lines));
    }

    /**
     * Get StoreId
     *
     * @return int|string
     * @throws NoSuchEntityException
     */
    protected function getStoreId(): int|string
    {
        return $this->storeManager->getStore()->getId();
    }
}
