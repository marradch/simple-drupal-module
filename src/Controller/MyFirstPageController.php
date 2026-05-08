<?php

namespace Drupal\my_first_module\Controller;

use Drupal\Core\Controller\ControllerBase;

class MyFirstPageController extends ControllerBase
{
    public function content(): array
    {
        $service = \Drupal::service('my_first_module.entity_info');
        $data = $service->getEntityInfo('node', 1);
  
        return [
            '#markup' => '
                <p>Hello, Drupal!</p>
                <p>' . date('d.m.Y H:i') . '</p>
                <pre>' . print_r($data, TRUE) . '</pre>
            ',
            '#cache' => [
                'max-age' => 0,
            ],
        ];
    }
}
