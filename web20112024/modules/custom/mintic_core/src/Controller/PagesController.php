<?php

namespace Drupal\mintic_core\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\JsonResponse;
use Drupal\node\NodeInterface;
use Drupal\mintic_core\Controller\HandlersController;

/**
 * PagesController.
 */
class PagesController extends ControllerBase {

  public static function home() {
    $build = [];
    $handler = new HandlersController();
    $build['page'] = [
      '#theme'  => 'home',
      '#slider' => $handler->getHomeBanners(),
      '#news' => $handler->getHomeNews(),
      '#events' => $handler->getHomeEvents(),
      '#galleries' => $handler->getHomeGalleries(),
    ];
    return $build;
  }

  /**
   * Page aprende.
   */
  public static function pageAprende() {
    $build = [];
    $build['page'] = [
      '#theme'  => 'aprende_del_lenguaje'
    ];
    return $build;
  }

  /**
   * Page quienes.
   */
  public static function pageQuienes() {
    $build = [];
    $build['page'] = [
      '#theme'  => 'quienes_somos'
    ];
    return $build;
  }

  /**
   * Page objetivos.
   */
  public static function pageObjetivos() {
    $build = [];
    $build['page'] = [
      '#theme'  => 'objetivos_beneficios'
    ];
    return $build;
  }

  /**
   * Page documentos.
   */
  public static function pageDocumentos() {
    $build = [];
    $handler = new HandlersController();
    $build['page'] = [
      '#theme'  => 'documentos_manuales',
      '#documents' => $handler->getDocuments()
    ];
    return $build;
  }

  /**
   * Page marco.
   */
  public static function pageMarco() {
    $build = [];
    $build['page'] = [
      '#theme'  => 'marco_interoperabilidad'
    ];
    return $build;
  }

  /**
   * Page directorio.
   */
  public static function pageDirectorio() {
    $build = [];
    $build['page'] = [
      '#theme'  => 'directorio_servicios'
    ];
    return $build;
  }

  /**
   * Page diccionario.
   */
  public static function pageDiccionario() {
    $build = [];
    $build['page'] = [
      '#theme'  => 'diccionario_elementos'
    ];
    return $build;
  }

  /**
   * Page estandares.
   */
  public static function pageEstandares() {
    $build = [];
    $build['page'] = [
      '#theme'  => 'estandares_internacionales'
    ];
    return $build;
  }

  /**
   * Page descarga.
   */
  public static function pageDescarga() {
    $build = [];
    $build['page'] = [
      '#theme'  => 'descarga_esquemas'
    ];
    return $build;
  }

  /**
   * Page solicitud.
   */
  public static function pageSolicitud() {
    $build = [];
    $node = \Drupal\node\Entity\Node::create(['type' => 'solicitud_servicio']);
    $build['page'] = [
      '#theme'  => 'solicitud_servicio',
      '#form' => \Drupal::service('entity.form_builder')->getForm($node)
    ];
    return $build;
  }

  /**
   * Page dia lenguaje.
   */
  public static function pageDia() {
    $build = [];
    $build['page'] = [
      '#theme'  => 'dia_lenguaje'
    ];
    return $build;
  }

  /**
   * Page forum.
   */
  public static function pageForo() {
    $build = [];
    $build['page'] = [
      '#theme'  => 'forum'
    ];
    return $build;
  }

  /**
   * Page questions.
   */
  public static function pageQuestions() {
    $build = [];
    $build['page'] = [
      '#theme'  => 'questions'
    ];
    return $build;
  }

  /**
   * Page register.
   */
  public static function pageRegister() {
    $build = [];
    $form = \Drupal::formBuilder()->getForm('\Drupal\mintic_core\Form\RegisterForm');
    $build['page'] = [
      '#theme'  => 'register',
      '#form' => $form
    ];
    return $build;
  }

  /**
   * Page login.
   */
  public static function pageLogin() {
    $build = [];
    $form = \Drupal::formBuilder()->getForm('\Drupal\user\Form\UserLoginForm');
    $build['page'] = [
      '#theme'  => 'login',
      '#form' => $form
    ];
    return $build;
  }

  /**
   * Page contact.
   */
  public static function pageContact() {
    $build = [];
    //$form = \Drupal::formBuilder()->getForm('\Drupal\mintic_core\Form\ContactForm');
    $webform = \Drupal::entityTypeManager()->getStorage('webform')->load('contact');
    $webform = $webform->getSubmissionForm();
    $build['page'] = [
      '#theme'  => 'contact',
      '#form' => $webform
    ];
    return $build;
  }

  /**
   * Page events.
   */
  public static function pageEvents() {
    $build = [];
    $build['page'] = [
      '#theme'  => 'events'
    ];
    return $build;
  }

  /**
   * Page event.
   */
  public static function pageEvent($alias) {
    $node = HandlersController::getNode($alias);
    $build = [];
    $build['page'] = [
      '#theme'  => 'event',
      '#node' => $node,
      '#recomended' => HandlersController::getRecomendedEvents($node->id())
    ];
    return $build;
  }

  /**
   * Page news.
   */
  public static function pageNews() {
    $build = [];
    $build['page'] = [
      '#theme'  => 'news'
    ];
    return $build;
  }

  /**
   * Page new.
   */
  public static function pageNew($alias) {
    $node = HandlersController::getNode($alias);
    $build = [];
    $build['page'] = [
      '#theme'  => 'new',
      '#node' => $node,
      '#recomended' => HandlersController::getRecomendedNews($node->id())
    ];
    return $build;
  }

  /**
   * Page gallery.
   */
  public static function pageGallery($alias) {
    $node = HandlersController::getNode($alias);
    $build = [];
    $build['page'] = [
      '#theme'  => 'gallery',
      '#node' => $node
    ];
    return $build;
  }
  
  /**
   * Page galleries.
   */
  public static function pageGalleries() {
    $galleries = HandlersController::getGalleries();
    $build = [];
    $build['page'] = [
      '#theme'  => 'galleries',
      '#galleries' => $galleries
    ];
    return $build;
  }
}
