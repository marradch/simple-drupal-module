<?php

namespace Drupal\my_first_module\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Annotation\Translation;
use Drupal\Core\Block\Block;

/**
 * @Block(
 *   id = "current_route_block",
 *   admin_label = @Translation("Current Route Block")
 * )
 */
class CurrentRouteBlock extends BlockBase
{
    public function build(): array
    {
        $route_name = \Drupal::routeMatch()->getRouteName();

        return [
            '#markup' => 'Поточний route: ' . $route_name,
            '#cache' => [
                'contexts' => ['route'],
            ],
        ];
    }
}
