<?php

namespace App\Utils;

use Barryvdh\DomPDF\PDF;

class ReportFactory
{
    /**
     * @param $orientation (landscape ou portrait)
     * @param $view (View do PDF)
     * @param $args (Argumentos para a view do PDF)
     * @param $fileName (Nome do arquivo PDF);
     */
    public static function getBasicPdf($orientation, $view, $args, $fileName)
    {
        $pdf = app('dompdf.wrapper');

        $pdf->loadView($view, $args);

        // Definir tamanho e orientação antes de renderizar
        $pdf->setPaper('a4', $orientation);

        $pdf->render();

        // Obter altura da página
        $canvas = $pdf->getDomPDF()->getCanvas();
        $height = $canvas->get_height();

        // Adicionar número de páginas no rodapé
        $canvas->page_text(
            490,
            $height - 12,
            "Página: {PAGE_NUM}/{PAGE_COUNT}",
            null,
            6
        );

        return $pdf->stream($fileName);
    }
}
