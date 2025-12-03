(function($, Drupal) {
  'use strict';

  Drupal.behaviors.usuariosAjax = {
    attach: function(context, settings) {
      console.log('mis_usuarios: Behavior attached');
      
      // Solo inicializar una vez
      if ($('#form-buscar-usuarios', context).length > 0 && context === document) {
        console.log('mis_usuarios: Inicializando...');
        initUsuariosAjax();
      }
    }
  };

  function initUsuariosAjax() {
    console.log('mis_usuarios: initUsuariosAjax()');
    
    var $form = $('#form-buscar-usuarios');
    var $resultados = $('#usuarios-resultados');
    var paginaActual = 0;

    function cargarUsuarios(page) {
      console.log('mis_usuarios: cargarUsuarios(), página:', page);
      
      var formData = new FormData();
      formData.append('page', page);
      formData.append('nombre', $form.find('input[name="nombre"]').val() || '');
      formData.append('apellidos', $form.find('input[name="apellidos"]').val() || '');
      formData.append('email', $form.find('input[name="email"]').val() || '');

      // URL CORREGIDA - usa Drupal.url() que maneja la base_path automáticamente
      var url = Drupal.url('mis_usuarios_api');
      console.log('mis_usuarios: URL completa:', url);
      
      $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        beforeSend: function() {
          console.log('mis_usuarios: Enviando petición...');
          $resultados.html('<div class="messages messages--status">Cargando usuarios...</div>');
        },
        success: function(response, status, xhr) {
          console.log('mis_usuarios: ¡Éxito!', response);
          paginaActual = page;
          renderizarUsuarios(response);
        },
        error: function(xhr, status, error) {
          console.error('mis_usuarios: Error en AJAX');
          console.error('Status:', xhr.status);
          console.error('Error:', error);
          console.error('Response:', xhr.responseText);
          
          var errorMsg = 'Error al cargar los usuarios. ';
          if (xhr.status === 404) {
            errorMsg += 'URL no encontrada. Verifica la ruta.';
          } else {
            errorMsg += 'Error ' + xhr.status + ': ' + error;
          }
          
          $resultados.html('<div class="messages messages--error">' + errorMsg + '</div>');
        }
      });
    }

    function renderizarUsuarios(data) {
      console.log('mis_usuarios: renderizarUsuarios()', data);
      
      var html = '<div class="usuarios-lista">';
      
      if (!data.usuarios || data.usuarios.length === 0) {
        html += '<div class="messages messages--warning">No se encontraron usuarios.</div>';
      } else {
        html += '<table class="table responsive-enabled"><thead>';
        html += '<tr><th>ID</th><th>Nombre</th><th>Apellido1</th><th>Apellido2</th><th>Email</th></tr>';
        html += '</thead><tbody>';
        
        data.usuarios.forEach(function(usuario) {
          html += '<tr>';
          html += '<td>' + (usuario.id || '') + '</td>';
          html += '<td>' + Drupal.checkPlain(usuario.name || '') + '</td>';
          html += '<td>' + Drupal.checkPlain(usuario.surname1 || '') + '</td>';
          html += '<td>' + Drupal.checkPlain(usuario.surname2 || '') + '</td>';
          html += '<td>' + Drupal.checkPlain(usuario.email || '') + '</td>';
          html += '</tr>';
        });
        
        html += '</tbody></table>';
        
        if (data.paginas > 1) {
          html += '<div class="paginacion">';
          if (paginaActual > 0) {
            html += '<button class="pagina-anterior button">← Anterior</button>';
          }
          html += '<span class="pagina-info">Página ' + (paginaActual + 1) + ' de ' + data.paginas + '</span>';
          if (paginaActual < data.paginas - 1) {
            html += '<button class="pagina-siguiente button">Siguiente →</button>';
          }
          html += '</div>';
        }
      }
      
      html += '</div>';
      $resultados.html(html);
      
      // Eventos de paginación
      $resultados.find('.pagina-anterior').off('click').on('click', function() {
        cargarUsuarios(paginaActual - 1);
      });
      
      $resultados.find('.pagina-siguiente').off('click').on('click', function() {
        cargarUsuarios(paginaActual + 1);
      });
    }

    // Eventos del formulario
    $form.find('#buscar-usuarios').off('click').on('click', function(e) {
      e.preventDefault();
      cargarUsuarios(0);
    });

    $form.find('input[type="text"]').off('keypress').on('keypress', function(e) {
      if (e.which === 13) {
        e.preventDefault();
        cargarUsuarios(0);
      }
    });

    // Carga inicial
    console.log('mis_usuarios: Cargando datos iniciales...');
    cargarUsuarios(0);
  }

})(jQuery, Drupal);