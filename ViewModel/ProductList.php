/**
 * ProductList.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\EnhancedCatalog\ViewModel;
use Magento\Framework\UrlInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;

    /**
     * ProductList class
     * @implements ArgumentInterface
     */
class ProductList implements ArgumentInterface
{
    const XML_PATH_QUICKVIEW_ENABLED = 'weltpixel_quickview/general/enable_product_listing';
    const XML_PATH_QUICKVIEW_BUTTONSTYLE = 'weltpixel_quickview/general/button_style';
    const XML_PATH_QUICKVIEW_NOFOLLOW = 'weltpixel_quickview/seo/no_follow';
    protected $urlInterface;
    protected $scopeConfig;
    
        /**
         * __construct method
         *
         * @param UrlInterface $urlInterface
         * @param ScopeConfigInterface $scopeConfig
         * @return void
         */
public function __construct(
        UrlInterface $urlInterface,
        ScopeConfigInterface $scopeConfig
        ) {
        $this->urlInterface = $urlInterface;
        $this->scopeConfig = $scopeConfig;
    }
    
        /**
         * getQuickviewHtml method
         *
         * @param $productId
         * @return void
         */
public function getQuickviewHtml($productId)
    {
        $noFollow = ''; // Set variable value
        $html = ''; // Set variable value
        $isEnabled = $this->scopeConfig->getValue(self::XML_PATH_QUICKVIEW_ENABLED,  \Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
        if ($isEnabled) { // Check condition
            $buttonStyle =  'weltpixel_quickview_button_' . $this->scopeConfig->getValue(self::XML_PATH_QUICKVIEW_BUTTONSTYLE,  \Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
            $noFollowEnabled = $this->scopeConfig->getValue(self::XML_PATH_QUICKVIEW_NOFOLLOW,  \Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
            if ($noFollowEnabled) { // Check condition
                $noFollow = ' rel="nofollow"'; // Set variable value
            }
            $productUrl = $this->urlInterface->getUrl('weltpixel_quickview/catalog_product/view', array('id' => $productId)); // Set variable value
            return $html . '<a ' . $noFollow . ' class="weltpixel-quickview '.$buttonStyle.'" data-quickview-url="' . $productUrl . '" href="javascript:void(0);"><span>' . __("Quickview") . '</span></a>';
        }
        return $html;
    }
