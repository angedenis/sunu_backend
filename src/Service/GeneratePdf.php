<?php

namespace App\Service;

// use Knp\Snappy\Pdf;
// ... lines 8 - 16
use Twig\Environment;
use Dompdf\Dompdf;

readonly class GenratePdf
{
    
    public function __construct(
        Environment $twig, 
    )
    {
        
    }

    public function generate($data){
        $html = $this->twig->render('pdf/rapport_sinitres-pdf.html.twig', [
            'sinitre' => $data,
        ]);
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
       return $pdf = $dompdf->render();

    }
    
    
    
}