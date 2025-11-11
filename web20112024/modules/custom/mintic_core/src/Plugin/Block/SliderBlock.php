<?php

namespace Drupal\mintic_core\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/** 
 * Slider Block
 * 
 * @Block(
 *  id = "slider_block",
 *  admin_label = @Translation("Slider Block")
 * )
*/
class SliderBlock extends BlockBase {
    public function defaultConfiguration() {
        return ['label_display' => FALSE];
    }

    public function build() {
        $renderable = [
            '#theme' => 'block_slider',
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