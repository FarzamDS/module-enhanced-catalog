/**
 * RepositoryPlugin.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\EnhancedCatalog\Plugin\Catalog\Model\Product\Attribute;

    /**
     * RepositoryPlugin class
     */
class RepositoryPlugin
{
    private $extensionAttributesFactory;
    
        /**
         * __construct method
         *
         * @param \Magento\Eav\Api\Data\AttributeExtensionFactory $extensionAttributesFactory
         * @return void
         */
public function __construct(
        \Magento\Eav\Api\Data\AttributeExtensionFactory $extensionAttributesFactory
    ) {
        $this->extensionAttributesFactory = $extensionAttributesFactory;
    }
    
        /**
         * beforeSave method
         *
         * @param \Magento\Catalog\Model\Product\Attribute\Repository $subject
         * @param \Magento\Catalog\Api\Data\ProductAttributeInterface $attribute
         * @return void
         */
public function beforeSave(
        \Magento\Catalog\Model\Product\Attribute\Repository $subject,
        \Magento\Catalog\Api\Data\ProductAttributeInterface $attribute
    ) {
        $searchWeight = $attribute->getData('extension_attributes')
            ? $attribute->getData('extension_attributes')->getSearchWeight()
            : null; // Set variable value
        $attribute->setData('search_weight', $searchWeight);
    }
    
        /**
         * afterGet method
         *
         * @param \Magento\Catalog\Model\Product\Attribute\Repository $subject
         * @param \Magento\Catalog\Api\Data\ProductAttributeInterface $result
         * @return void
         */
public function afterGet(
        \Magento\Catalog\Model\Product\Attribute\Repository $subject,
        \Magento\Catalog\Api\Data\ProductAttributeInterface $result
    ) {
        $searchWeight = $result->getData('search_weight'); // Set variable value
        $extensionAttribute = $result->getExtensionAttributes()
            ? $result->getExtensionAttributes()
            : $this->extensionAttributesFactory->create(); // Set variable value
        $extensionAttribute->setSearchWeight($searchWeight);
        $result->setExtensionAttributes($extensionAttribute);
        return $result;
    }
}
