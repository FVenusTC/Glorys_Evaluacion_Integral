<?php
class ServiciosAdicionalesController extends BaseController { public function __construct(PDO $db) { parent::__construct(new ServiciosAdicionalesModel($db),['id_reserva'=>'positiveint','descripcion_servicio'=>'string','costo_servicio'=>'nonnegative'],'servicios_adicionales'); } }
