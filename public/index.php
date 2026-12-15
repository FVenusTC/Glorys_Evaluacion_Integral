<?php
require dirname(__DIR__).'/config/env.php';
spl_autoload_register(function($class){foreach(['config','models','controllers'] as $dir){$file=dirname(__DIR__)."/$dir/$class.php";if(is_file($file)){require $file;return;}}});
session_start();
$path=trim(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH),'/');
if($path==='login' && $_SERVER['REQUEST_METHOD']==='POST') {
 $body=json_decode(file_get_contents('php://input'),true) ?: $_POST;
 $hash=getenv('ADMIN_PASSWORD_HASH');
 if($hash && ($body['usuario']??'')===getenv('ADMIN_USER') && password_verify((string)($body['clave']??''),$hash)) {session_regenerate_id(true); $_SESSION['usuario']=$body['usuario']; $_SESSION['csrf']=bin2hex(random_bytes(32)); header('Location: /',true,303); exit;}
 http_response_code(401); $error='Credenciales incorrectas'; require dirname(__DIR__).'/views/login.php'; exit;
}
if($path==='logout' && $_SERVER['REQUEST_METHOD']==='POST' && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'],$_POST['csrf']??'')){session_destroy();header('Location: /',true,303);exit;}
if($path===''){require dirname(__DIR__).(isset($_SESSION['usuario'])?'/views/dashboard.php':'/views/login.php');exit;}
header('Content-Type: application/json; charset=utf-8');
if(!isset($_SESSION['usuario'])){http_response_code(401);echo json_encode(['error'=>'Inicie sesión']);exit;}
if($_SERVER['REQUEST_METHOD']!=='GET' && !hash_equals($_SESSION['csrf'],$_SERVER['HTTP_X_CSRF_TOKEN']??'')){http_response_code(403);echo json_encode(['error'=>'Token inválido']);exit;}

$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);$path=trim($path,'/');
if($path==='') {echo json_encode(['aplicacion'=>'Hospedaje Glorys API','version'=>'1.0','rutas'=>'/api/{tabla}/{id?}']);exit;}
if(!preg_match('~^api/([a-z_]+)(?:/([0-9]+))?$~',$path,$m)){http_response_code(404);echo json_encode(['error'=>'Ruta inexistente']);exit;}
$table=$m[1];$allowed=['categorias_habitacion','habitaciones','clientes','reservas','pagos','servicios_adicionales'];
if(!in_array($table,$allowed,true)){http_response_code(404);echo json_encode(['error'=>'API inexistente']);exit;}
$id=isset($m[2])?(int)$m[2]:null;if($id!==null&&$id<1){http_response_code(400);echo json_encode(['error'=>'ID inválido']);exit;}
try{$db=Database::connect();$controller=require dirname(__DIR__)."/routes/$table.php";$controller->handle($_SERVER['REQUEST_METHOD'],$id);}catch(Throwable $e){error_log($e->getMessage());http_response_code(500);echo json_encode(['error'=>'No se pudo iniciar la API. Revise conexión y configuración']);}
