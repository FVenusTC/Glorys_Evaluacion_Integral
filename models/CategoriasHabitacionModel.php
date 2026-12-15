<?php
class CategoriasHabitacionModel extends BaseModel { public function __construct(PDO $db) { parent::__construct($db,'categorias_habitacion','id_categoria',['nombre_categoria'=>'string','descripcion'=>'nullable','precio_base_noche'=>'positive','capacidad_maxima'=>'positiveint']); } }
