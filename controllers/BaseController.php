<?php
class BaseController {
 public function __construct(private BaseModel $model, private array $rules, private string $table) {}
 private function reply(int $status,array $payload):void { http_response_code($status); header('Content-Type: application/json; charset=utf-8'); echo json_encode($payload,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE); }
 private function validate(array $data,bool $create):array {
  $clean=[]; $errors=[];
  foreach($this->rules as $key=>$rule) {
   if(!array_key_exists($key,$data)) { if($create && !in_array($key,['descripcion','telefono','email','num_operacion','estado','estado_reserva','estado_pago','tipo_documento'],true)) $errors[$key]='Campo obligatorio'; continue; }
   $v=$data[$key]; if($v===null && $rule==='nullable') {$clean[$key]=null;continue;}
   $ok=match(true) {
    $rule==='string'=>is_string($v)&&trim($v)!=='',
    $rule==='nullable'=>is_string($v)||$v===null,
    $rule==='email'=>($v===null || (is_string($v)&&filter_var($v,FILTER_VALIDATE_EMAIL)!==false)),
    $rule==='positiveint'=>filter_var($v,FILTER_VALIDATE_INT)!==false&&(int)$v>0,
    $rule==='positive'=>is_numeric($v)&&(float)$v>0,
    $rule==='nonnegative'=>is_numeric($v)&&(float)$v>=0,
    $rule==='date'=>is_string($v)&&preg_match('/^\d{4}-\d{2}-\d{2}$/',$v)&&date('Y-m-d',strtotime($v))===$v,
    str_starts_with($rule,'enum:')=>is_string($v)&&in_array($v,explode(',',substr($rule,5)),true),
    default=>false
   };
   if(!$ok) $errors[$key]='Valor inválido'; else $clean[$key]=$v;
  }
  foreach($data as $key=>$v) if(!array_key_exists($key,$this->rules)) $errors[$key]='Campo no permitido';
  if($this->table==='reservas' && isset($clean['fecha_checkin'],$clean['fecha_checkout']) && $clean['fecha_checkout']<=$clean['fecha_checkin']) $errors['fecha_checkout']='Debe ser posterior al checkin';
  if($errors) throw new InvalidArgumentException(json_encode($errors,JSON_UNESCAPED_UNICODE));
  if(!$clean) throw new InvalidArgumentException('No se recibieron campos válidos');
  return $clean;
 }
 public function handle(string $method,?int $id):void {
  try {
   if($method==='GET') { $v=$id===null?$this->model->all():$this->model->find($id); if($v===false){$this->reply(404,['error'=>'Registro no encontrado']);return;} $this->reply(200,['datos'=>$v]);return; }
   if($method==='POST' && $id===null) {$data=$this->validate($this->body(),true);$this->reply(201,['mensaje'=>'Registro creado','datos'=>$this->model->create($data)]);return;}
   if(in_array($method,['PUT','PATCH'],true) && $id!==null) {if(!$this->model->find($id)){$this->reply(404,['error'=>'Registro no encontrado']);return;} $data=$this->validate($this->body(),false);$this->reply(200,['mensaje'=>'Registro actualizado','datos'=>$this->model->update($id,$data)]);return;}
   if($method==='DELETE' && $id!==null) {if(!$this->model->find($id)){$this->reply(404,['error'=>'Registro no encontrado']);return;} $this->model->delete($id);$this->reply(200,['mensaje'=>'Registro eliminado']);return;}
   $this->reply(405,['error'=>'Método no permitido para esta ruta']);
  } catch(InvalidArgumentException $e){$this->reply(400,['error'=>'Datos inválidos','detalle'=>$e->getMessage()]);}
    catch(PDOException $e){$state=$e->errorInfo[0]??$e->getCode();$status=in_array($state,['23000','23503','23505'],true)?409:500;$this->reply($status,['error'=>$status===409?'Conflicto de integridad o dato duplicado':'Error interno de base de datos']);}
    catch(Throwable $e){error_log($e->getMessage());$this->reply(500,['error'=>'Error interno del servidor']);}
 }
 private function body():array { $raw=file_get_contents('php://input');$data=json_decode($raw,true);if(!is_array($data)||array_is_list($data))throw new InvalidArgumentException('Se requiere un objeto JSON');return $data; }
}
