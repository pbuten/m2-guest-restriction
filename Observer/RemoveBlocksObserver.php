<?php

namespace Buten\GuestRestriction\Observer;

use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Buten\GuestRestriction\Helper\ConfigHelper;

class RemoveBlocksObserver implements ObserverInterface
{
    /**
     * Constructor
     *
     * @param CustomerSession $customerSession
     * @param ConfigHelper $configHelper
     */
    public function __construct(
        protected CustomerSession $customerSession,
        protected ConfigHelper $configHelper
    ) {
    }

    /**
     * Execute action
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer)
    {
        try {
            if (!$this->configHelper->isEnabled()
                || !$this->configHelper->removeBlocks()
                || !$this->configHelper->getBlocks()
                || $this->customerSession->isLoggedIn()
            ) {
                return;
            }

            /** @var \Magento\Framework\View\LayoutInterface $layout */
            $layout = $observer->getEvent()->getLayout();
            foreach ($this->configHelper->getBlocks() as $block) {
                if ($layout->getBlock($block)) {
                    $layout->unsetElement($block);
                }
            }
        } catch (\Exception $e) {
            // do not break frontend rendering.
        }
    }
}
