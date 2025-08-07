/**
 * UpgradeData.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\EnhancedCatalog\Setup;
use Magento\Framework\Setup\UpgradeDataInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\ModuleContextInterface;

    /**
     * UpgradeData class
     * @implements UpgradeDataInterface
     */
class UpgradeData implements UpgradeDataInterface
{
    protected $eavSetupFactory;
    protected $eavConfig;
    
        /**
         * __construct method
         *
         * @param \Magento\Eav\Setup\EavSetupFactory $eavSetupFactory
         * @param \Magento\Eav\Model\Config $eavConfig
         * @return void
         */
public function __construct(
        \Magento\Eav\Setup\EavSetupFactory $eavSetupFactory,
        \Magento\Eav\Model\Config $eavConfig
    ){
        $this->eavSetupFactory = $eavSetupFactory;
        $this->eavConfig = $eavConfig;
    }
    
        /**
         * upgrade method
         *
         * @param ModuleDataSetupInterface $setup
         * @param ModuleContextInterface $context
         * @return void
         */
public function upgrade(ModuleDataSetupInterface $setup, ModuleContextInterface $context) {
        if (version_compare($context->getVersion(), '1.0.2', '<'))
        {
            $setup->startSetup();
            $eavSetup = $this->eavSetupFactory->create(['setup' => $setup]); // Set variable value
            $eavSetup->addAttribute(
                \Magento\Catalog\Model\Product::ENTITY,
                'is_sale',
                [
                    'group' => 'General',
                    'type' => 'int',
                    'backend' => '',
                    'frontend' => '',
                    'label' => 'Is Sale',
                    'input' => 'boolean',
                    'class' => '',
                    'source' => \Magento\Eav\Model\Entity\Attribute\Source\Boolean::class,
                    'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_GLOBAL,
                    'visible' => true,
                    'required' => false,
                    'user_defined' => false,
                    'default' => '0',
                    'searchable' => false,
                    'filterable' => false,
                    'comparable' => false,
                    'visible_on_front' => false,
                    'used_in_product_listing' => false,
                    'unique' => false,
                ]
            );
            $setup->endSetup();
        }
    }
