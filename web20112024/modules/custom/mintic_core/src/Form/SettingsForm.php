<?php

namespace Drupal\mintic_core\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Settings Form Tapit.
 */
class SettingsForm extends ConfigFormBase {

  public const SETTINGS_KEY = 'mintic_core.config';

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'mintic_core_settings';
  }

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return [self::SETTINGS_KEY];
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {

    $config = $this->config(static::SETTINGS_KEY);

    $form['settings'] = [
      '#type' => 'vertical_tabs',
      '#title' => $this->t('Settings'),
    ];

    $form['api'] = [
      '#type' => 'details',
      '#title' => $this->t('API Config'),
      '#group' => 'settings',
    ];

    $form['api']['custom_provider_active'] = [
      '#type' => 'checkbox',
      '#title' => 'Activate custom provider',
      '#default_value' => $config->get('custom_provider_active'),
    ];

    $form['api']['tapit_apikey'] = [
      '#type' => 'textfield',
      '#title' => $this->t('API Key'),
      '#required' => TRUE,
      '#default_value' => $config->get('tapit_apikey'),
    ];

    $form['api']['auth_ips_active'] = [
      '#type' => 'checkbox',
      '#title' => 'Activate ips validation',
      '#default_value' => $config->get('auth_ips_active'),
    ];

    $form['api']['tapit_allowed_ip'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Allowed IPS'),
      '#description' => $this->t('Place IP addresses on separate lines'),
      '#default_value' => $config->get('tapit_allowed_ip'),
    ];

    $form['sso'] = [
      '#type' => 'details',
      '#title' => $this->t('SSO Config'),
      '#group' => 'settings',
    ];
    $form['sso']['sso_api_url'] = [
      '#type' => 'textfield',
      '#title' => $this->t('SSO endpoint to confirm session'),
      '#required' => TRUE,
      '#default_value' => $config->get('sso_api_url'),
    ];

    return parent::buildForm($form, $form_state);

  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $this->configFactory->getEditable(static::SETTINGS_KEY)
      ->set('tapit_apikey', $form_state->getValue('tapit_apikey'))
      ->set('custom_provider_active', $form_state->getValue('custom_provider_active'))
      ->set('auth_ips_active', $form_state->getValue('auth_ips_active'))
      ->set('tapit_allowed_ip', $form_state->getValue('tapit_allowed_ip'))
      ->set('sso_api_url', $form_state->getValue('sso_api_url'))
      ->save();

    parent::submitForm($form, $form_state);
  }

}
