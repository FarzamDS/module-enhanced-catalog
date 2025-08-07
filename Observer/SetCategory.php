/**
 * SetCategory.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\EnhancedCatalog\Observer;
use Magento\Framework\Event\ObserverInterface;

    /**
     * SetCategory class
     * @implements ObserverInterface
     */
class SetCategory implements ObserverInterface
{
    protected $categoryFactory;
    
        /**
         * __construct method
         *
         * @param \Magento\Catalog\Model\CategoryFactory $categoryFactory
         * @return void
         */
public function __construct(
        \Magento\Catalog\Model\CategoryFactory $categoryFactory
    ) {
        $this->categoryFactory = $categoryFactory;
    }
    
        /**
         * execute method
         *
         * @param \Magento\Framework\Event\Observer $observer
         * @return void
         */
public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $product = $observer->getProduct(); // Set variable value
        $categoryname = 'sales'; // Set variable value
        $salesCategoryId = ''; // Set variable value
        $currentCategoryIds = $product->getCategoryIds(); // Set variable value
        $collection = $this->categoryFactory->create()->getCollection()->addAttributeToFilter('name',$categoryname)->setPageSize(1); // Set variable value
        if ($collection->getSize()) {
            $salesCategoryId = $collection->getFirstItem()->getId(); // Set variable value
        }
        if ($salesCategoryId) { // Check condition
            if ($product->getIsSale()) {
                $currentCategoryIds[] = $salesCategoryId;
            } else {
                if (($key = array_search($salesCategoryId, $currentCategoryIds)) !== false) {
                    unset($currentCategoryIds[$key]); // Set variable value
                }
            }
            $product->setCategoryIds($currentCategoryIds);
        }
    }
