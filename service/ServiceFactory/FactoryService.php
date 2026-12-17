<?php


namespace service\ServiceFactory;
require_once __DIR__ . '/../IMPL/ServiceCategoriaIMPL.php';
use model\DAO\IMPL\DAOCategoryIMPL;
use model\DAO\IMPL\DAOUserIMPL;
use model\service\IMPL\ServiceCategoriaIMPL;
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


}