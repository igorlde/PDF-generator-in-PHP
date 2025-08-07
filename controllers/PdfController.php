<?php 
namespace controllers;

require_once __DIR__ .'/../config/utilityController/Controller.php';
require_once __DIR__ . '/../vendor/autoload.php';

use config\utilityController\Controller;
use Dompdf\Dompdf;
use Dompdf\Options;
use model\Pdf;

class PdfController extends Controller{

    private $functions;
    function __construct()
    {
        $this->functions = new Controller;
    }

    public function register_pdf(Pdf $pdf) : bool{
        return $this->functions->insert($pdf);
    }

    public function update_pdf(Pdf $pdf) : bool{
        return $this->functions->update($pdf);
    }

    public function delete_pdf_id(int $id){
        return $this->functions->delete_by_id($id);
    }

    public function get_all_pdf() : array
    {
        return $this->functions->show_all();
    }

    public function generated_pdf(int $id){
        $pdf_info = $this->functions->show($id);

    $html = '
        <h1>Boletim Escolar</h1>
        <p><strong>Content:</strong> ' . htmlspecialchars($pdf_info['content_pdf']) . '</p>
    ';

    $options = new Options();
    $options->set('defaultFont', 'Arial');
    $dompdf = new Dompdf($options);

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $name_pdf = preg_replace('/[^A-Za-z0-9_\-]/', '_', $pdf_info['name_pdf']);
    $dompdf->stream($name_pdf . '.pdf', ['Attachment' => true]);
    exit;
    }
    

}
