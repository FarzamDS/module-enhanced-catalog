/**
 * Data.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\EnhancedCatalog\Helper;
use Magento\Customer\Model\SessionFactory;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;

    /**
     * Data class
     *
     * @extends AbstractHelper
     */
class Data extends AbstractHelper
{
    private $sessionFactory;
    private $productRepository;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param \Magento\Catalog\Api\ProductRepositoryInterface $productRepository
         * @param \Magento\Framework\UrlInterface $urlInterface
         * @param SessionFactory $sessionFactory
         * @return void
         */
public function __construct(
        Context $context,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Magento\Framework\UrlInterface $urlInterface,
        SessionFactory $sessionFactory
    ) {
        $this->sessionFactory = $sessionFactory;
        $this->context = $context;
        $this->productRepository = $productRepository;
        $this->urlInterface = $urlInterface;
        parent::__construct($context);
    }
    
        /**
         * isCustomerLogIn method
         * @return void
         */
public function isCustomerLogIn()
    {
        $customer = $this->getCustomerSession(); // Set variable value
        if ($customer->isLoggedIn()) {
            return true;
        }
        return false;
    }
    
        /**
         * getCustomerSession method
         * @return void
         */
public function getCustomerSession()
    {
        return $this->sessionFactory->create();
    }
    
        /**
         * getCurrentPage method
         * @return void
         */
public function getCurrentPage()
    {
        return $requestUrl = $this->context->getRequest()->getFullActionName(); // Set variable value
    }
    
        /**
         * getCurrentUrl method
         * @return void
         */
public function getCurrentUrl(){
        return $this->urlInterface->getCurrentUrl();
    }
}
