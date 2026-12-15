<?php
class ClientesModel extends BaseModel { public function __construct(PDO $db) { parent::__construct($db,'clientes','id_cliente',['tipo_documento'=>'enum:DNI,Pasaporte,CE','numero_documento'=>'string','nombres'=>'string','apellidos'=>'string','telefono'=>'nullable','email'=>'email']); } }
