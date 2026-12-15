<?php
class ServiciosAdicionalesModel extends BaseModel { public function __construct(PDO $db) { parent::__construct($db,'servicios_adicionales','id_servicio',['id_reserva'=>'positiveint','descripcion_servicio'=>'string','costo_servicio'=>'nonnegative']); } }
