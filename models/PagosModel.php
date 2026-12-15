<?php
class PagosModel extends BaseModel { public function __construct(PDO $db) { parent::__construct($db,'pagos','id_pago',['id_reserva'=>'positiveint','monto_pagado'=>'positive','metodo_pago'=>'enum:Efectivo,Tarjeta,Yape/Plin,Transferencia','num_operacion'=>'nullable','estado_pago'=>'enum:Completado,Pendiente,Anulado']); } }
