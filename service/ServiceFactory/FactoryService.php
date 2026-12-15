<?php


namespace service\ServiceFactory;
require_once __DIR__ . '/../../model/DAO/IMPL/DAOUserIMPL.php';
use DAO\IMPL\DAOUserIMPL;
use service\IMPL\ClienteServiceIMPL;
use config\Database;



class FactoryService
{
    public static function createService() : ClienteServiceIMPL
    {
        return new ClienteServiceIMPL(new DAOUserIMPL(Database::getConn()));
    }


}