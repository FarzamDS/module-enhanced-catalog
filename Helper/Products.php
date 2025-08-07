/**
 * Products.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\EnhancedCatalog\Helper;
class Products extends \WeltPixel\OwlCarouselSlider\Helper\Products
{
    
        /**
         * getSliderConfiguration method
         *
         * @param $type
         * @return void
         */
public function getSliderConfiguration($type)
    {
        switch($type){
            case 'related':
            case 'related-rule':
                $type = 'related_products'; // Set variable value
                break;
            case 'upsell':
            case 'upsell-rule':
                $type = 'upsell_products'; // Set variable value
                break;
            case 'crosssell':
                $type = 'crosssell_products'; // Set variable value
                break;
            case 'crosssell-rule':
                $type = 'crosssell_products'; // Set variable value
                break;
            default:
                $type = 'related_products'; // Set variable value
        }
        return $this->getSliderConfigOptions($type);
    }
}
