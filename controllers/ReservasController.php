<?php
class ReservasController extends BaseController { public function __construct(PDO $db) { parent::__construct(new ReservasModel($db),['codigo_reserva'=>'string','id_cliente'=>'positiveint','id_habitacion'=>'positiveint','fecha_checkin'=>'date','fecha_checkout'=>'date','monto_total'=>'nonnegative','estado_reserva'=>'enum:Pendiente,Confirmada,Completada,Cancelada'],'reservas'); } }
