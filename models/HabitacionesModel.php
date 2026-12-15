<?php
class HabitacionesModel extends BaseModel { public function __construct(PDO $db) { parent::__construct($db,'habitaciones','id_habitacion',['numero_habitacion'=>'string','piso'=>'positiveint','id_categoria'=>'positiveint','estado'=>'enum:Disponible,Ocupada,Mantenimiento,Reservada']); } }
