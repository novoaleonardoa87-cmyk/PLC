<?php
/**
 * @file
 * Contains \Drupal\Event\Form\Configuration.
 */

namespace Drupal\mintic_core\Form;

use Drupal\Core\Database\Query\Condition;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Ajax\InvokeCommand;


class ContactForm extends FormBase
{
  /**
   * {@inheritdoc}
   */
  public function getFormId()
  {
    return 'contact_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state)
  {
    
    $form['data_start'] = array(
      '#type' => 'markup',
      '#markup' => '<div id="contact_data">',
    );
    $form['subject'] = array(
      '#type' => 'textfield',
      '#required' => TRUE,
      '#title' => 'Asunto'
    );
    $form['first-name'] = array(
      '#type' => 'textfield',
      '#required' => TRUE,
      '#title' => 'Primer Nombre'
    );
    $form['second-name'] = array(
      '#type' => 'textfield',
      '#required' => TRUE,
      '#title' => 'Segundo Nombre'
    );
    $form['first-lastname'] = array(
      '#type' => 'textfield',
      '#required' => TRUE,
      '#title' => 'Primer Apellido'
    );
    $form['second-lastname'] = array(
      '#type' => 'textfield',
      '#required' => TRUE,
      '#title' => 'Segundo Apellido'
    );
    $form['email'] = array(
      '#type' => 'email',
      '#required' => TRUE,
      '#title' => 'Correo electrónico de contacto'
    );
    $form['message'] = array(
      '#type' => 'textarea',
      '#required' => TRUE,
      '#title' => 'Observación'
    );
    $form['data_end'] = array(
      '#type' => 'markup',
      '#markup' => '</div>',
    );
    $form['actions']['submit'] = array(
      '#type' => 'submit',
      '#value' => 'Enviar',
    );

    return $form;
  }



  public function submitForm(array &$form, FormStateInterface $form_state)
  {
    //$form_state->setRedirect('ab_core.register', [], ['query' => ['_t' => time(),'_m' => $message,'_c' => $codeUser]]);
  }

  public function validateForm(array &$form, FormStateInterface $form_state)
  {
    //$form_state->setErrorByName('code', 'Código de cliente no registrado');
  }
}
