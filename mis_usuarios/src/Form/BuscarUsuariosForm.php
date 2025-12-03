<?php

namespace Drupal\mis_usuarios\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

class BuscarUsuariosForm extends FormBase {

  public function getFormId() {
    return 'buscar_usuarios_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state) {
    $form['#attributes'] = [
      'class' => ['form-buscar-usuarios'],
      'id' => 'form-buscar-usuarios',
    ];

    $form['filtros'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['form-filtros']],
    ];

    $form['filtros']['nombre'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Nombre'),
      '#size' => 20,
      '#attributes' => ['placeholder' => $this->t('Buscar por nombre')],
    ];

    $form['filtros']['apellidos'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Apellidos'),
      '#size' => 20,
      '#attributes' => ['placeholder' => $this->t('Buscar por apellidos')],
    ];

    $form['filtros']['email'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Email'),
      '#size' => 20,
      '#attributes' => ['placeholder' => $this->t('Buscar por email')],
    ];

    $form['filtros']['buscar'] = [
      '#type' => 'submit',
      '#value' => $this->t('Buscar'),
      '#attributes' => [
        'class' => ['button--primary'],
        'id' => 'buscar-usuarios',
      ],
      '#ajax' => [
        'callback' => '::ajaxBuscar',
        'wrapper' => 'usuarios-resultados',
        'progress' => [
          'type' => 'throbber',
          'message' => $this->t('Buscando...'),
        ],
      ],
    ];

    $form['#attached']['library'][] = 'mis_usuarios/usuarios-ajax';

    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {
    // Para envíos no-AJAX
  }

  public function ajaxBuscar(array &$form, FormStateInterface $form_state) {
    return ['#markup' => ''];
  }
}