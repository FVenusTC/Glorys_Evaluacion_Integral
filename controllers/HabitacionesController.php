<?php
class HabitacionesController extends BaseController { public function __construct(PDO $db) { parent::__construct(new HabitacionesModel($db),['numero_habitacion'=>'string','piso'=>'positiveint','id_categoria'=>'positiveint','estado'=>'enum:Disponible,Ocupada,Mantenimiento,Reservada'],'habitaciones'); } }
