<?php

namespace Drupal\mintic_core\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/** 
 * Slider Block
 * 
 * @Block(
 *  id = "accesibility_block",
 *  admin_label = @Translation("Accesibility Block")
 * )
*/
class AccesibilityBlock extends BlockBase {
    public function defaultConfiguration() {
        return ['label_display' => FALSE];
    }

    public function build() {
        $renderable = [
            '#theme' => 'block_accesibility',
            '#data' => [],
        ];
      
        return $renderable;
    }

    /**
     * {@inheritdoc}
     */
    public function getCacheMaxAge() {
        return 0;
    }
}