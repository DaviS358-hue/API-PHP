<?php


namespace service\ServiceFactory;
require_once __DIR__ . '/../IMPL/ServiceCategoriaIMPL.php';
require_once __DIR__ . '/../IMPL/ProdutoIMPL.php';
require_once __DIR__ . '/../IMPL/ServicePedidoIMPL.php';
use model\DAO\IMPL\DAOCategoryIMPL;
use model\DAO\IMPL\DAOProdutoIMPL;
use model\DAO\IMPL\DAOUserIMPL;
use model\service\IMPL\ProdutoIMPL;
use model\service\IMPL\ServiceCategoriaIMPL;
use model\service\IMPL\ServicePedidoIMPL;
use service\IMPL\ClienteServiceIMPL;
use config\Database;



class FactoryService
{
    public static function createService() : ClienteServiceIMPL
    {
        return new ClienteServiceIMPL(new DAOUserIMPL(Database::getConn()));
    }

    public static function createCategoriaService() : ServiceCategoriaIMPL
    {
        return new ServiceCategoriaIMPL(new DAOCategoryIMPL(Database::getConn()));
    }

    public  static  function createProductService(): ProdutoIMPL
    {
        return new ProdutoIMPL(new DAOProdutoIMPL(Database::getConn()));
    }

    public static function createPedidoService(): ServicePedidoIMPL
    {
        return new ServicePedidoIMPL(new \model\DAO\IMPL\DAOPedidoIMPL(Database::getConn()));
    }


}