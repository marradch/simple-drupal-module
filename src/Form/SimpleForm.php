<?php

namespace Drupal\my_first_module\Form;

use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Ajax\HtmlCommand;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

class SimpleForm extends FormBase
{
    public function getFormId(): string
    {
        return 'my_first_module_simple_form';
    }

    public function buildForm(array $form, FormStateInterface $form_state): array
    {
        $form['text'] = [
            '#type' => 'textfield',
            '#title' => $this->t('Text'),
        ];

        $form['actions']['submit'] = [
            '#type' => 'submit',
            '#value' => $this->t('Відправити'),
            '#ajax' => [
                'callback' => '::ajaxSubmit',
                'wrapper' => 'result-wrapper',
            ],
        ];

        $result = $form_state->get('result');

        $form['result'] = [
            '#type' => 'container',
            '#attributes' => [
                'id' => 'result-wrapper',
            ],
            'content' => [
                '#markup' => $result
                    ? 'Результат: ' . $result
                    : '',
            ],
        ];

        return $form;
    }

    public function submitForm(array &$form, FormStateInterface $form_state): void
    {
        $form_state->set('result', $form_state->getValue('text'));
        $form_state->setRebuild(TRUE);
    }

    public function ajaxSubmit(array &$form, FormStateInterface $form_state): AjaxResponse
    {
        $response = new AjaxResponse();

        $response->addCommand(
            new HtmlCommand(
                '#result-wrapper',
                $form['result']
            )
        );

        return $response;
    }
}
