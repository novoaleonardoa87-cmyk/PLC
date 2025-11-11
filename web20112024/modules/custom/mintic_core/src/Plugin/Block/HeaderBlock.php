<?php

namespace Drupal\mintic_core\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/** 
 * Header Block
 * 
 * @Block(
 *  id = "header_block",
 *  admin_label = @Translation("Header Block")
 * )
*/
class HeaderBlock extends BlockBase {
    public function defaultConfiguration() {
        return ['label_display' => FALSE];
    }

    public function build() {
        $renderable = [
            '#theme' => 'block_header',
            '#test_var' => 'test variable',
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