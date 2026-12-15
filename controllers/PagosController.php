<?php
class PagosController extends BaseController { public function __construct(PDO $db) { parent::__construct(new PagosModel($db),['id_reserva'=>'positiveint','monto_pagado'=>'positive','metodo_pago'=>'enum:Efectivo,Tarjeta,Yape/Plin,Transferencia','num_operacion'=>'nullable','estado_pago'=>'enum:Completado,Pendiente,Anulado'],'pagos'); } }
