<?php
namespace DB;

use Exception;
use mysqli;

class DB{
    private $name_root = "root";
    private $localhost = "127.0.0.1";   
    private $password = "654321$#@---";
    private $name_db = "pdf";
    private function doConnection(){
        return new mysqli($this->localhost, $this->name_root, $this->password, $this->name_db);
    }
    /**
     * @return mysqli
     */
    public function getConection(): mysqli
    {
        $conn = $this->doConnection();
        if($conn->connect_error){
            throw new Exception("Erro in conection with database!!!!!!");
        }
        return $conn;
    }
}