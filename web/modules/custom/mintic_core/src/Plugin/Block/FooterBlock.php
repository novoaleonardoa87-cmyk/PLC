<?php

namespace Drupal\mintic_core\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/** 
 * Footer Block
 * 
 * @Block(
 *  id = "footer_block",
 *  admin_label = @Translation("Footer Block")
 * )
*/
class FooterBlock extends BlockBase {
    public function defaultConfiguration() {
        return ['label_display' => FALSE];
    }

    public function build() {
        $renderable = [
            '#theme' => 'footer_block',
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