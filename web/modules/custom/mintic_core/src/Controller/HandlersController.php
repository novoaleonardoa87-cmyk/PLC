<?php

namespace Drupal\mintic_core\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\JsonResponse;
use Drupal\node\Entity\Node;
use Drupal\taxonomy\Entity\Term;

/**
 * HandlersController.
 */
class HandlersController extends ControllerBase {

  public static function getNode($alias) {
    $path = \Drupal::service('path_alias.manager')->getPathByAlias('/'.$alias);
    if (preg_match('/node\/(\d+)/', $path, $matches)) {
      $node = \Drupal\node\Entity\Node::load($matches[1]);
    }
    return $node;
  }
  

  function getHomeBanners() {
    $query = \Drupal::entityQuery('node');
    $query->accessCheck(FALSE);
    $query->condition('type', 'banners');
    $query->sort('created', 'DESC');
    $query->range(0, 3);
    $nodes = $query->execute();
    $banners = [];
    if($results = Node::loadMultiple($nodes)) {
      foreach( $results as $node ) {
        $banners[] = [
          'title' => $node->label(),
          'image' => \Drupal::service('file_url_generator')->transformRelative($node->field_imagen->entity->createFileUrl(FALSE)),
          'link' => $node->field_enlace->uri
        ];
      }
    }

    return $banners;
  }

  function getHomeNews() {
    $categories = $this->getTaxonomyTerms('tipo_de_noticia');

    $query = \Drupal::entityQuery('node');
    $query->accessCheck(FALSE);
    $query->condition('type', 'noticia');

    // Verificar que $categories tenga al menos 3 elementos antes de continuar.
    if (count($categories) < 3) {
        return []; // Retornar un arreglo vacío si no hay suficientes categorías.
    }

    $group = $query->orConditionGroup()
      ->condition('field_categoria', $categories[0]['id'])
      ->condition('field_categoria', $categories[1]['id'])
      ->condition('field_categoria', $categories[2]['id']);
    $query->condition($group);
    $query->sort('created', 'DESC');
    $nodes = $query->execute();

    $news = [];
    $results = Node::loadMultiple($nodes); // Cargar nodos por separado.
    if ($results) { // Evaluar si hay resultados.
        foreach ($results as $node) {
            if ($node->field_categoria->entity->id() === $categories[0]['id'] && count($news[$categories[0]['name']] ?? []) < 3) {
                $news[$categories[0]['name']][] = [
                    'title' => $node->label(),
                    'image' => \Drupal::service('file_url_generator')->transformRelative($node->field_image->entity->createFileUrl(FALSE)),
                    'body' => $node->body->value,
                    'link' => '/noticias' . $node->toUrl()->toString(),
                ];
            } elseif ($node->field_categoria->entity->id() === $categories[1]['id'] && count($news[$categories[1]['name']] ?? []) < 3) {
                $news[$categories[1]['name']][] = [
                    'title' => $node->label(),
                    'image' => \Drupal::service('file_url_generator')->transformRelative($node->field_image->entity->createFileUrl(FALSE)),
                    'body' => $node->body->value,
                    'link' => '/noticias' . $node->toUrl()->toString(),
                ];
            } elseif ($node->field_categoria->entity->id() === $categories[2]['id'] && count($news[$categories[2]['name']] ?? []) < 3) {
                $news[$categories[2]['name']][] = [
                    'title' => $node->label(),
                    'image' => \Drupal::service('file_url_generator')->transformRelative($node->field_image->entity->createFileUrl(FALSE)),
                    'body' => $node->body->value,
                    'link' => '/noticias' . $node->toUrl()->toString(),
                ];
            }
        }
    }

    return $news;
}


public static function getRecomendedNews($id) {

    $query = \Drupal::entityQuery('node');
    $query->accessCheck(FALSE);
    $query->condition('type', 'noticia');
    $query->condition('nid', $id, '<>');
    $query->sort('created', 'DESC');
    $query->range(0, 3);
    $nodes = $query->execute();

    $news = [];
    if($results = Node::loadMultiple($nodes)) {
      foreach( $results as $node ) {
        $news[] = [
          'title' => $node->label(),
          'image' => \Drupal::service('file_url_generator')->transformRelative($node->field_image->entity->createFileUrl(FALSE)),
          'body' => $node->body->value,
          'link' => '/noticias'.$node->toUrl()->toString()
        ];
      }
    }
    return $news;
  }

  function getHomeEvents() {
    $query = \Drupal::entityQuery('node');
    $query->accessCheck(FALSE);
    $query->condition('type', 'evento');
    $query->sort('created', 'DESC');
    $nodes = $query->execute();

    if($results = Node::loadMultiple($nodes)) {
      foreach( $results as $node ) {
        $events[] = [
          'title' => $node->label(),
          'date' => $node->field_fecha->value,
          'link' => '/eventos'.$node->toUrl()->toString()
        ];
      }
    }

    return $events;
  }

  function getRecomendedEvents($id) {

    $query = \Drupal::entityQuery('node');
    $query->accessCheck(FALSE);
    $query->condition('type', 'evento');
    $query->condition('nid', $id, '<>');
    $query->sort('created', 'DESC');
    $query->range(0, 3);
    $nodes = $query->execute();

    $events = [];
    if($results = Node::loadMultiple($nodes)) {
      foreach( $results as $node ) {
        $events[] = [
          'title' => $node->label(),
          'date' => $node->field_fecha->value,
          'link' => '/eventos'.$node->toUrl()->toString()
        ];
      }
    }
    return $events;
  }

  function getHomeGalleries() {
    $query = \Drupal::entityQuery('node');
    $query->accessCheck(FALSE);
    $query->condition('type', 'galeria_de_imagenes');
    $query->sort('created', 'DESC');
    $query->range(0, 3);
    $nodes = $query->execute();

    if($results = Node::loadMultiple($nodes)) {
      foreach( $results as $node ) {
        $images = [];
        foreach($node->field_imagenes as $item) {
//          $images[] = $item->entity->createFileUrl(FALSE);
          $images[] = \Drupal::service('file_url_generator')->transformRelative($item->entity->createFileUrl(FALSE));
        }
        $gallery[] = [
          'title' => $node->label(),
          'description' => $node->body->value,
          'images' => $images,
          'image' => $images[0],
          'link' => $node->toUrl()->toString()
        ];
      }
    }
    return $gallery;
  }

  function getGalleries() {
    $query = \Drupal::entityQuery('node');
    $query->accessCheck(FALSE);
    $query->condition('type', 'galeria_de_imagenes');
    $query->sort('created', 'DESC');
    $nodes = $query->execute();

    if($results = Node::loadMultiple($nodes)) {
      foreach( $results as $node ) {
        $images = [];
        foreach($node->field_imagenes as $item) {
          $images[] = \Drupal::service('file_url_generator')->transformRelative($item->entity->createFileUrl(FALSE));
        }
        $gallery[] = [
          'title' => $node->label(),
          'description' => $node->body->value,
          'images' => $images,
          'image' => $images[0],
          'link' => $node->toUrl()->toString()
        ];
      }
    }
    return $gallery;
  }

  function getTaxonomyTerms($vid) {
    $terms =\Drupal::entityTypeManager()->getStorage('taxonomy_term')->loadTree($vid);
    $data = [];
    foreach ($terms as $term) {
      $data[] = array(
        'id' => $term->tid,
        'name' => $term->name
      );
    }
    return $data;
  }

  function getDocuments() {

    $query = \Drupal::entityQuery('node');
    $query->accessCheck(FALSE);
    $query->condition('type', 'documento');
    $query->sort('field_categoria', 'DESC');
    $nodes = $query->execute();
    $documents = [];
    if($results = Node::loadMultiple($nodes)) {
      foreach( $results as $node ) {
        if($node->field_categoria->entity->parent->target_id) {
          $documents[$node->field_categoria->entity->parent->entity->label()][$node->field_categoria->entity->label()][] = [
            'title' => $node->label(),
            'document' => \Drupal::service('file_url_generator')->transformRelative($node->field_archivo->entity->createFileUrl(FALSE))
          ];
        }
      }
    }
    return $documents;
  }

  function getEntities() {
    $query = \Drupal::entityQuery('node');
    $query->accessCheck(FALSE);
    $query->condition('type', 'entidad');
    $nodes = $query->execute();
    $entities = [];
    if($results = Node::loadMultiple($nodes)) {
      foreach( $results as $node ) {
        $entities[$node->id()] = $node->label();
      }
    }
    return $entities;
  }

  function getOrder($order = null) {
    $terms = \Drupal::entityTypeManager()->getStorage('taxonomy_term')->loadTree('orden_entidad');
    $data = [];
    foreach ($terms as $term) {
      if((!$order && !$term->parents[0]) || $term->parents[0] === $order) {
        $data[$term->tid] = $term->name;
      }
    }
    return $data;
  }

}
