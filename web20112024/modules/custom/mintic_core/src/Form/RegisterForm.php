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
use Drupal\mintic_core\Controller\HandlersController;

class RegisterForm extends FormBase
{
  /**
   * {@inheritdoc}
   */
  public function getFormId()
  {
    return 'register_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state)
  {
    $handler = new HandlersController();
    
    $form['data_start'] = array(
      '#type' => 'markup',
      '#markup' => '<div id="data">',
    );
    $form['user-type'] = array(
      '#type' => 'radios',
      '#title_display' => 'invisible',
      '#options' => [
        1 => 'Ciudadano',
        2 => 'Usuario de Entidad',
      ],
      '#ajax' => [
        'callback' => [$this, 'setUserType'],
        'wrapper' => 'data',
        'event' => 'change'
      ],
      '#default_value' => 1
    );

    if($form_state->getValue('user-type') == 1 || !$form_state->getValue('user-type')) {
      $form['user-wrapper'] = array(
        '#type' => 'container'
      );
      $form['entity-wrapper']['username'] = array(
        '#type' => 'textfield',
        '#required' => TRUE,
        '#title' => 'Nombre de Usuario para ingresar a la plataforma',
      );
      $form['user-wrapper']['first-name'] = array(
        '#type' => 'textfield',
        '#required' => TRUE,
        '#title' => 'Primer Nombre'
      );
      $form['user-wrapper']['second-name'] = array(
        '#type' => 'textfield',
        '#title' => 'Segundo Nombre'
      );
      $form['user-wrapper']['first-lastname'] = array(
        '#type' => 'textfield',
        '#required' => TRUE,
        '#title' => 'Primer Apellido'
      );
      $form['user-wrapper']['second-lastname'] = array(
        '#type' => 'textfield',
        '#title' => 'Segundo Apellido'
      );
      $form['user-wrapper']['email'] = array(
        '#type' => 'email',
        '#required' => TRUE,
        '#title' => 'Correo Electrónico'
      );

      $form['user-wrapper']['doc-type'] = array(
        '#type' => 'select',
        '#title' => 'Tipo de Documento',
        '#options' => [
          'cc' => 'Cédula de Ciudadanía',
          'ce' => 'Cédula de Extranjería',
          'nit' => 'NIT',
        ]
      );
      $form['user-wrapper']['document'] = array(
        '#type' => 'textfield',
        '#title' => 'Número de Documento'
      );
      $form['user-wrapper']['birthday'] = array(
        '#type' => 'date',
        '#title' => 'Fecha de Nacimiento'
      );
      
    }

    if($form_state->getValue('user-type') == 2) {
      $form['entity-wrapper'] = array(
        '#type' => 'container'
      );

      $entities = $handler->getEntities();
      $form['entity-wrapper']['entity-type'] = array(
        '#type' => 'select',
        '#required' => FALSE,
        '#title' => 'Entidad',
        '#options' => $entities,
        '#empty_option' => 'NA',
        '#ajax' => [
          'callback' => [$this, 'setUserType'],
          'wrapper' => 'data',
          'event' => 'change'
        ],
      );
      
      if(!$form_state->getValue('entity-type')) {
        $form['entity-wrapper']['nit'] = array(
          '#type' => 'textfield',
          '#required' => TRUE,
          '#title' => 'NIT'
        );
        $form['entity-wrapper']['name'] = array(
          '#type' => 'textfield',
          '#required' => TRUE,
          '#title' => 'Nombre o Razón Social'
        );
        $form['entity-wrapper']['address'] = array(
          '#type' => 'textfield',
          '#required' => TRUE,
          '#title' => 'Dirección'
        );
        $order = $handler->getOrder();
        $form['entity-wrapper']['order'] = array(
          '#type' => 'select',
          '#required' => TRUE,
          '#title' => 'Orden',
          '#options' => $order,
          '#ajax' => [
            'callback' => [$this, 'setUserType'],
            'wrapper' => 'data',
            'event' => 'change'
          ],
        );
        if($form_state->getValue('order')) {
          $order_sub = $handler->getOrder($form_state->getValue('order'));
          $form['entity-wrapper']['order-sub'] = array(
            '#type' => 'select',
            '#required' => TRUE,
            '#title' => 'Sub Orden',
            '#options' => $order_sub
          );
        }
      }

      $form['entity-wrapper']['first-name'] = array(
        '#type' => 'textfield',
        '#required' => TRUE,
        '#title' => 'Primer Nombre'
      );
      $form['entity-wrapper']['second-name'] = array(
        '#type' => 'textfield',
        '#title' => 'Segundo Nombre'
      );
      $form['entity-wrapper']['first-lastname'] = array(
        '#type' => 'textfield',
        '#required' => TRUE,
        '#title' => 'Primer Apellido'
      );
      $form['entity-wrapper']['second-lastname'] = array(
        '#type' => 'textfield',
        '#title' => 'Segundo Apellido'
      );
      $form['entity-wrapper']['rol'] = array(
        '#type' => 'textfield',
        '#required' => TRUE,
        '#title' => 'Cargo'
      );
      $form['entity-wrapper']['email'] = array(
        '#type' => 'email',
        '#required' => TRUE,
        '#title' => 'Correo Electrónico'
      );
      $form['entity-wrapper']['username'] = array(
        '#type' => 'textfield',
        '#required' => TRUE,
        '#title' => 'Nombre de Usuario'
      );

      $form['entity-wrapper']['doc-type'] = array(
        '#type' => 'select',
        '#required' => TRUE,
        '#options' => [
          'cc' => 'Cédula de Ciudadanía',
          'ce' => 'Cédula de Extranjería',
          'nit' => 'NIT',
        ]
      );
      $form['entity-wrapper']['document'] = array(
        '#type' => 'textfield',
        '#title' => 'Número de Documento'
      );
      $form['entity-wrapper']['birthday'] = array(
        '#type' => 'date',
        '#title' => 'Fecha de Nacimiento'
      );
    }

    $form['pass'] = array(
      '#type' => 'password_confirm',
      '#required' => TRUE,
      //'#title' => 'Contraseña'
    );

    $form['actions']['submit'] = array(
      '#type' => 'submit',
      '#value' => 'Regístrate',
    );

    $form['data_end'] = array(
      '#type' => 'markup',
      '#markup' => '</div>',
    );

    return $form;
  }



  public function submitForm(array &$form, FormStateInterface $form_state)
  {
    $values = $form_state->getValues();
    $user = \Drupal\user\Entity\User::create();

    $user->setPassword($values['pass']);
    $user->enforceIsNew();
    $user->setEmail($values['email']);
    $user->setUsername($values['username']);
    $user->set('init', 'email');
    $user->set('field_primer_nombre', $values['first-name']);
    $user->set('field_segundo_nombre', $values['second-name']);
    $user->set('field_primer_apellido', $values['first-lastname']);
    $user->set('field_segundo_apellido', $values['second-lastname']);
    $user->set('field_tipo_de_documento', $values['doc-type']);
    $user->set('field_documento', $values['document']);
    $user->set('field_fecha_de_nacimiento', $values['birthday']);
    $user->set('field_entidad', $values['entity-type']);
    $user->set('field_orden', $values['order']);
    $user->set('field_orden_sub', $values['order-sub']);
    $user->set('field_direccion', $values['address']);
    $user->set('field_nit', $values['nit']);
    $user->set('field_nombre_o_razon_social', $values['name']);
    $user->set('field_cargo', $values['rol']);
    $user->addRole($values['user-type'] == 1 ? 'ciudadano' : 'entidad');
    $user->activate();
    $result = $user->save();

    \Drupal::messenger()->addStatus('Su cuenta fue creada exitosamente');
    $form_state->setRedirect('mintic_core.login');
  }

  public function validateForm(array &$form, FormStateInterface $form_state)
  {
    /*Validate username*/
    $values = $form_state->getValues('username');
    if(!preg_match('/^[a-zA-Z0-9]+$/', $values['username'])) {
      $form_state->setErrorByName('username', 'El nombre de usuario solo puede contener letras y números');
    }
    if(user_load_by_name($values['username'])) {
      $form_state->setErrorByName('username', 'El nombre de usuario ya está en uso');
    }

    /*Validate email*/
    if(user_load_by_mail($form_state->getValue('email'))){
      $form_state->setErrorByName('email', 'Ya se encuentra registrado.');
    }

    //Validate age of user is 13 years old
    $birthday = $form_state->getValue('birthday');
    $birthday = strtotime($birthday);
    $now = time();
    $diff = $now - $birthday;
    $years = floor($diff / (365*60*60*24));
    if($years < 13){
      $form_state->setErrorByName('birthday', 'Debe ser mayor a 13 años.');
    }
  }

  function setUserType(array $form, FormStateInterface $form_state) {
    $form_state->set('userType', $form_state->getValue('user-type'));
    return $form;
  }

}
