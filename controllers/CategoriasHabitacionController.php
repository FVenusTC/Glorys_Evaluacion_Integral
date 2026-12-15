<?php
class CategoriasHabitacionController extends BaseController { public function __construct(PDO $db) { parent::__construct(new CategoriasHabitacionModel($db),['nombre_categoria'=>'string','descripcion'=>'nullable','precio_base_noche'=>'positive','capacidad_maxima'=>'positiveint'],'categorias_habitacion'); } }
