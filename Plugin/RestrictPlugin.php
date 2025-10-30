<?php

declare(strict_types=1);

namespace Buten\GuestRestriction\Plugin;

use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\App\FrontControllerInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\View\Result\Page;
use Magento\Framework\UrlInterface;
use Buten\GuestRestriction\Helper\ConfigHelper;

class RestrictPlugin
{
    /**
     * Constructor
     *
     * @param CustomerSession $customerSession
     * @param RedirectFactory $resultRedirectFactory
     * @param UrlInterface $url
     * @param ConfigHelper $configHelper
     */
    public function __construct(
        protected CustomerSession $customerSession,
        protected RedirectFactory $resultRedirectFactory,
        protected UrlInterface $url,
        protected ConfigHelper $configHelper
    ) {
    }

    /**
     * Redirect not logged-in user
     *
     * @param FrontControllerInterface $subject
     * @param \Closure $proceed
     * @param RequestInterface $request
     *
     * @return Redirect|Page
     * @throws NoSuchEntityException
     */
    public function aroundDispatch(
        FrontControllerInterface $subject,
        \Closure $proceed,
        RequestInterface $request
    ): Redirect|Page {
        if (!$this->configHelper->isEnabled()
            || $this->customerSession->isLoggedIn()
        ) {
            return $proceed($request);
        }

        $route = trim($request->getPathInfo(), '/');

        $allowedRoutes = array_merge(
            $this->configHelper->getAllowedPages(),
            ConfigHelper::SERVICE_ROUTES
        );

        if (!in_array($route, $allowedRoutes)) {
            $redirect = $this->resultRedirectFactory->create();
            $redirect->setUrl($this->url->getUrl('customer/account/login'));
            return $redirect;
        }

        return $proceed($request);
    }
}
