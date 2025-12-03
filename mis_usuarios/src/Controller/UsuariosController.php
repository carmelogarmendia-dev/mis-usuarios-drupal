<?php

namespace Drupal\mis_usuarios\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Render\RendererInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Drupal\mis_usuarios\Service\ApiUsuarioService;

class UsuariosController extends ControllerBase {

  protected $apiUsuarioService;
  protected $renderer;

  public function __construct(ApiUsuarioService $api_usuario_service, RendererInterface $renderer) {
    $this->apiUsuarioService = $api_usuario_service;
    $this->renderer = $renderer;
  }

  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('mis_usuarios.api_usuario'),
      $container->get('renderer')
    );
  }

  public function lista() {
    $build = [];

    $build['form'] = \Drupal::formBuilder()->getForm('Drupal\mis_usuarios\Form\BuscarUsuariosForm');

    $build['resultados'] = [
      '#type' => 'container',
      '#attributes' => [
        'id' => 'usuarios-resultados',
      ],
    ];

    $build['#attached']['library'][] = 'mis_usuarios/usuarios-ajax';

    return $build;
  }

  public function apiUsuarios(Request $request) {
    $page = $request->request->get('page', 0);
    $nombre = $request->request->get('nombre', '');
    $apellidos = $request->request->get('apellidos', '');
    $email = $request->request->get('email', '');
    $items_per_page = 5;

    $usuarios_data = $this->apiUsuarioService->getUsuarios();
    $usuarios_filtrados = $this->aplicarFiltros($usuarios_data, $nombre, $apellidos, $email);

    $total = count($usuarios_filtrados);
    $offset = $page * $items_per_page;
    $usuarios_paginados = array_slice($usuarios_filtrados, $offset, $items_per_page);

    $response = [
      'usuarios' => $usuarios_paginados,
      'total' => $total,
      'paginas' => ceil($total / $items_per_page),
      'pagina_actual' => $page,
    ];

    return new JsonResponse($response);
  }

  private function aplicarFiltros($usuarios, $nombre, $apellidos, $email) {
    if (empty($nombre) && empty($apellidos) && empty($email)) {
      return $usuarios;
    }

    return array_filter($usuarios, function($usuario) use ($nombre, $apellidos, $email) {
      $match = TRUE;

      if (!empty($nombre)) {
        $match = $match && (stripos($usuario['name'], $nombre) !== FALSE);
      }

      if (!empty($apellidos)) {
        $apellido_completo = $usuario['surname1'] . ' ' . $usuario['surname2'];
        $match = $match && (stripos($apellido_completo, $apellidos) !== FALSE);
      }

      if (!empty($email)) {
        $match = $match && (stripos($usuario['email'], $email) !== FALSE);
      }

      return $match;
    });
  }
}