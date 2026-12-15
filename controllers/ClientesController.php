<?php
class ClientesController extends BaseController { public function __construct(PDO $db) { parent::__construct(new ClientesModel($db),['tipo_documento'=>'enum:DNI,Pasaporte,CE','numero_documento'=>'string','nombres'=>'string','apellidos'=>'string','telefono'=>'nullable','email'=>'email'],'clientes'); } }
