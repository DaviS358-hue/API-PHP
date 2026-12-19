<?php
spl_autoload_register(function (string $class) {
    // Transforma "model\Entity\Cliente" em "C:\xampp\htdocs\API/model/Entity/Cliente.php"
    $file = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use controller\ClienteController;
use controller\PedidoController;
use controller\ProdutoController;
use Exception\DBException;
use \service\ServiceFactory\FactoryService;
use controller\CategoriaController;

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

date_default_timezone_set('America/Sao_Paulo');

$path = null;
$entidade = null;
$acao = null;
$param = null;

if (isset($_GET['path'])) {
    $path = explode('/', $_GET['path']);
} else {
    echo "Caminho não existe";
    exit();
}


if (isset($path[0])) {
    $entidade = $path[0];
} else {
    echo "Caminho não existe";
    exit();
}
if (isset($path[1])) {
    $acao = $path[1];
} else {
    $acao = "";
}
if (isset($path[2])) {
    $param = $path[2];
} else {
    $param = "";
}

$method = $_SERVER['REQUEST_METHOD'];

if ($entidade === 'clientes') {
    try {
        $controller = new ClienteController();
        ClienteController::setClienteService(FactoryService::createService());
    } catch (DBException $e) {
        http_response_code($e->getCode());
        echo json_encode(['error' => $e->getMessage()]);
        exit();
    }

    if ($method === 'GET') {
        if ($acao === 'findById') {
            $controller->findById((int)$param);
            exit();
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Ação não encontrada para clientes.']);
            exit();
        }
    }
    elseif ($method === 'POST') {
        if ($acao === 'insert') {
            $data = json_decode(file_get_contents('php://input'), true);
            $controller->insert($data);
            exit();
        } elseif ($acao === 'findByEmail') {
            $data = json_decode(file_get_contents('php://input'), true);
            if (!isset($data['email']) || !isset($data['senha'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Email and password are required.']);
                exit();
            }
            $controller->findByEmail($data['email'], $data['senha']);
            exit();
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Ação não encontrada para clientes.']);
            exit();
        }
    } elseif ($method === 'DELETE') {
        if ($acao === 'delete') {
            $controller->delete((int)$param);
            exit();
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Ação não encontrada para clientes.']);
            exit();
        }
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Invalid request method.']);
        exit();
    }
}

if ($entidade === 'categoria') {
    try {
        $controller = new CategoriaController(FactoryService::createCategoriaService());
    } catch (DBException $e) {
        http_response_code($e->getCode());
        echo json_encode(['error' => $e->getMessage()]);
        exit();
    }

    if ($method === 'GET') {
        if ($acao === 'findById') {
            $controller->findById((int)$param);
            exit();
        } elseif ($acao === 'findByUniqueSignature') {
            $controller::findByUniqueSignature(urldecode($param));
            exit();
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Ação não encontrada para categorias.']);
            exit();
        }
    } elseif ($method === 'POST') {
        if ($acao === 'insert') {
            $data = json_decode(file_get_contents('php://input'), true);
            $controller->insert($data);
            exit();
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Ação não encontrada para categorias.']);
            exit();
        }
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Invalid request method.']);
        exit();
    }
}

if ($entidade === 'produto') {
    try {
        $controller = new ProdutoController(FactoryService::createProductService());
    } catch (DBException $e) {
        http_response_code($e->getCode());
        echo json_encode(['error' => $e->getMessage()]);
        exit();
    }

    if ($method === 'GET') {
        if ($acao === 'findById') {
            $controller->findById((int)$param);
            exit();
        } elseif ($acao === 'findByUniqueSignature') {
            $controller::findByUniqueSignature(urldecode((string) $param));
            exit();
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Ação não encontrada para produtos.']);
            exit();
        }
    } elseif ($method === 'POST') {
        if ($acao === 'insert') {
            $data = json_decode(file_get_contents('php://input'), true);
            $controller->insert($data);
            exit();
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Ação não encontrada para produtos.']);
            exit();
        }
    } elseif ($method === 'DELETE') {
        if ($acao === 'delete') {
            $controller->delete((int)$param);
            exit();
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Ação não encontrada para produtos.']);
            exit();
        }
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Invalid request method.']);
        exit();
    }
}


if ($entidade === 'pedido') {
    try {
        $controller = new PedidoController(FactoryService::createPedidoService());
    } catch (DBException $e) {
        http_response_code($e->getCode());
        echo json_encode(['error' => $e->getMessage()]);
        exit();
    }

    if ($method === 'GET') {
        if ($acao === 'findById') {
            $controller->findById((int)$param);
            exit();
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Ação não encontrada para pedidos.']);
            exit();
        }
    } elseif ($method === 'POST') {
        if ($acao === 'insert') {
            $data = json_decode(file_get_contents('php://input'), true);
            $controller->insert($data);
            exit();
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Ação não encontrada para pedidos.']);
            exit();
        }
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Invalid request method.']);
        exit();
    }
}
