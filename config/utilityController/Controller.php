<?php
namespace config\utilityController;
require_once __DIR__ .'/../../services/Controller_functions.php';
require_once __DIR__ .'/../../config/DB.php';
use DB\DB;
use Exception;
use model\Pdf;
use mysqli;
use RuntimeException;
use services\Controller_functions;

class Controller implements Controller_functions{
    private mysqli $conn;
    
    function __construct()
    {
        $db_config = new DB;
        $this->conn = $db_config->getConection();
    }
    /**
     * @param Pdf $pdf
     * @return bool
     */
    public function insert(Pdf $pdf):bool
    {
        $sql = "INSERT INTO pdf_1 (id, name_pdf, content_pdf) VALUES (?, ?, ?)";
        $query = $this->conn->prepare($sql);
        if(!$query){
            throw new Exception("Erro in the query insert datas", 500);
        }   
        $query->bind_param('iss',
        $pdf->getId(),
        $pdf->getName_pdf(),
        $pdf->getContent_pdf());
        $ok = $query->execute();
        if(!$ok){
            throw new RuntimeException("erro in save your datas");
        }
        return $ok;
    }
    /**
     * @param int $id
     * @return void
     */
    public function delete_by_id(int $id): void
    {
        $sql = "DELETE FROM pdf_1 WHERE id = ?";
        $query = $this->conn->prepare($sql);
        if(!$query){
            throw new Exception("Erro in the query of application delete_by_id", 500);
        }
        $query->bind_param('i', $id);
        $ok = $query->execute();
        if(!$ok){
            throw new RuntimeException("Erro in execute delete");
        }
    }
    /**
     * @param Pdf $pdf
     * @return bool
     */
    public function update(Pdf $pdf): bool
    {
        $sql = "UPDATE pdf_1 SET name_pdf = ?, content_pdf = ? WHERE id = ? AND name_pdf = ?";
        $query = $this->conn->prepare($sql);
        if(!$query){
            throw new Exception('erro in the query from method update', 500);
        }
        $query->bind_param('ssi',
        $pdf->getName_pdf(),
        $pdf->getContent_pdf(),
        $pdf->getId());
        $ok = $query->execute();
        if(!$ok){
            throw new RuntimeException("erro in update datas");
        }
        return $ok;
    }

    /**
     * @param int $id,
     * @return array
     */
    public function show(int $id): array
    {
          $sql = "SELECT name_pdf, content_pdf FROM pdf_1 WHERE id = ?";
    $query = $this->conn->prepare($sql);

    if (!$query) {
        throw new Exception("Erro na query 'show' no controller", 500);
    }

    $query->bind_param('i', $id);
    $query->execute();

    $result = $query->get_result();
    $data = $result->fetch_assoc();

    if (!$data) {
        throw new Exception("Registro não encontrado", 404);
    }
    return $data; 
    }

    /**
     * @return array
     */
    public function show_all() : array
    {
        $sql = "SELECT id, name_pdf FROM pdf_1";
        $query = $this->conn->prepare($sql);
        if(!$query){
            throw new Exception("Erro in the cosult in the database");
        }
        $query->execute();

        $result = $query->get_result();
       return $result->fetch_all(MYSQLI_ASSOC);
    }

}
