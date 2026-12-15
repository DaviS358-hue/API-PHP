<?php


namespace service\ServiceFactory;

use model\DAO\IMPL\DAOUserIMPL;
use service\IMPL\ClienteServiceIMPL;
use config\Database;



class FactoryService
{
    public static function createService() : ClienteServiceIMPL
    {
        return new ClienteServiceIMPL(new DAOUserIMPL(Database::getConn()));
    }


}