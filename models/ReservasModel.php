<?php
class ReservasModel extends BaseModel { public function __construct(PDO $db) { parent::__construct($db,'reservas','id_reserva',['codigo_reserva'=>'string','id_cliente'=>'positiveint','id_habitacion'=>'positiveint','fecha_checkin'=>'date','fecha_checkout'=>'date','monto_total'=>'nonnegative','estado_reserva'=>'enum:Pendiente,Confirmada,Completada,Cancelada']); } }
