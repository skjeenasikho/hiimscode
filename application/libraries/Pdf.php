<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * CodeIgniter PDF Library
 *
 * Generate PDF's in your CodeIgniter applications.
 *
 * @package			CodeIgniter
 * @subpackage		Libraries
 * @category		Libraries
 * @author			Chris Harvey
 * @license			MIT License
 * @link			https://github.com/chrisnharvey/CodeIgniter-PDF-Generator-Library
 */

require_once(dirname(__FILE__) . '/dompdf/autoload.inc.php');


use Dompdf\Dompdf;

class Pdf {
    private $dompdf;

    public function __construct() {
        $this->dompdf = new Dompdf();
    }

    public function loadHtml($html) {
        $this->dompdf->loadHtml($html);
    }

    public function render() {
        $this->dompdf->render();
    }

    public function stream($filename) {
        $this->dompdf->stream($filename);
    }

    public function output(){
        $this->dompdf->output();
    }
    public function output_html(){
        $this->dompdf->output_html();
    }
}
