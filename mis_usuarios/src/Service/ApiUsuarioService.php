<?php

namespace Drupal\mis_usuarios\Service;

class ApiUsuarioService {

  public function getUsuarios() {
    // Datos de usuarios reales predefinidos
    return [
      ['id' => 1, 'name' => 'Ana', 'surname1' => 'García', 'surname2' => 'López', 'email' => 'ana.garcia@empresa.com'],
      ['id' => 2, 'name' => 'Carlos', 'surname1' => 'Rodríguez', 'surname2' => 'Martínez', 'email' => 'c.rodriguez@tech.com'],
      ['id' => 3, 'name' => 'Laura', 'surname1' => 'González', 'surname2' => 'Sánchez', 'email' => 'lgonzalez@gmail.com'],
      ['id' => 4, 'name' => 'Pedro', 'surname1' => 'Fernández', 'surname2' => 'Pérez', 'email' => 'pedro.fernandez@outlook.com'],
      ['id' => 5, 'name' => 'Sofía', 'surname1' => 'López', 'surname2' => 'Gómez', 'email' => 'slopez92@yahoo.es'],
      ['id' => 6, 'name' => 'Miguel', 'surname1' => 'Martínez', 'surname2' => 'Martín', 'email' => 'm.martinez@empresa.com'],
      ['id' => 7, 'name' => 'Elena', 'surname1' => 'Sánchez', 'surname2' => 'García', 'email' => 'elena.sg@hotmail.com'],
      ['id' => 8, 'name' => 'David', 'surname1' => 'Pérez', 'surname2' => 'Rodríguez', 'email' => 'dperez@tech.com'],
      ['id' => 9, 'name' => 'María', 'surname1' => 'Gómez', 'surname2' => 'González', 'email' => 'maria.gomez@gmail.com'],
      ['id' => 10, 'name' => 'José', 'surname1' => 'Martín', 'surname2' => 'Fernández', 'email' => 'j.martin@empresa.com'],
      ['id' => 11, 'name' => 'Isabel', 'surname1' => 'Ruiz', 'surname2' => 'López', 'email' => 'iruiz@outlook.com'],
      ['id' => 12, 'name' => 'Francisco', 'surname1' => 'Hernández', 'surname2' => 'Martínez', 'email' => 'f.hernandez@yahoo.es'],
      ['id' => 13, 'name' => 'Carmen', 'surname1' => 'Díaz', 'surname2' => 'Sánchez', 'email' => 'carmen.ds@gmail.com'],
      ['id' => 14, 'name' => 'Antonio', 'surname1' => 'Moreno', 'surname2' => 'Pérez', 'email' => 'antonio.mp@empresa.com'],
      ['id' => 15, 'name' => 'Patricia', 'surname1' => 'Muñoz', 'surname2' => 'Gómez', 'email' => 'patricia.munoz@tech.com'],
      ['id' => 16, 'name' => 'Javier', 'surname1' => 'Álvarez', 'surname2' => 'Martín', 'email' => 'j.alvarez@gmail.com'],
      ['id' => 17, 'name' => 'Raquel', 'surname1' => 'Romero', 'surname2' => 'Ruiz', 'email' => 'r.romero@outlook.com'],
      ['id' => 18, 'name' => 'Alejandro', 'surname1' => 'Alonso', 'surname2' => 'Hernández', 'email' => 'a.alonso@empresa.com'],
      ['id' => 19, 'name' => 'Rosa', 'surname1' => 'Gutiérrez', 'surname2' => 'Díaz', 'email' => 'rosa.gd@hotmail.com'],
      ['id' => 20, 'name' => 'Daniel', 'surname1' => 'Navarro', 'surname2' => 'Moreno', 'email' => 'daniel.nm@tech.com'],
      ['id' => 21, 'name' => 'Beatriz', 'surname1' => 'Torres', 'surname2' => 'Muñoz', 'email' => 'beatriz.tm@gmail.com'],
      ['id' => 22, 'name' => 'Fernando', 'surname1' => 'Domínguez', 'surname2' => 'Álvarez', 'email' => 'fernando.da@empresa.com'],
      ['id' => 23, 'name' => 'Teresa', 'surname1' => 'Vázquez', 'surname2' => 'Romero', 'email' => 't.vazquez@yahoo.es'],
      ['id' => 24, 'name' => 'Roberto', 'surname1' => 'Ramos', 'surname2' => 'Alonso', 'email' => 'roberto.ra@gmail.com'],
      ['id' => 25, 'name' => 'Marta', 'surname1' => 'Gil', 'surname2' => 'Gutiérrez', 'email' => 'marta.gil@tech.com'],
    ];
  }
}