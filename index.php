<?php
spl_autoload_register(function (string $class) {
    // Transforma "model\Entity\Cliente" em "C:\xampp\htdocs\API/model/Entity/Cliente.php"
    $file = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use controller\ClienteController;
use \service\ServiceFactory\FactoryService;

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

date_default_timezone_set('America/Sao_Paulo');

$path = null;
$entidade = null;
$acao = null;
$param = null;

if (isset($_GET['path'])){
    $path = explode('/', $_GET['path']);
}else{
    echo "Caminho não existe";
    exit();
}



if (isset($path[0])){
    $entidade = $path[0];
}else{
    echo "Caminho não existe";
    exit();
}
if (isset($path[1])){
    $acao = $path[1];
}else{
    $acao = "";
}
if (isset($path[2])){
    $param = $path[2];
}else{
    $param = "";
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    if ($entidade === 'clientes' && $acao === 'findById') {
        $controller =  new ClienteController(FactoryService::createService());
        $controller::findById((int)$param);
        exit();
    } elseif ($entidade === 'clientes' && $acao === 'findByEmail' ) {
        $controller =  new ClienteController(FactoryService::createService());
        $controller::findByEmail($param);
        exit();
    }
} else {
    echo json_encode(['error' => 'Invalid request method.']);
}
