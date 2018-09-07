<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Dompdf\Dompdf;
use App\Models\Property;
use Auth;
use View;

class PdfController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function leadBasedPaintHazardsPdf($id = null)
    {
        if ($id) {
            $property = Property::where('id', $id)
                    ->select('lead_based', 'lead_based_report')->first();
        }
        $view     = View::make('pdf.lead_based_paint_hazards',
                compact('property'));
        $contents = $view->render();
        $dompdf = new Dompdf();
        $dompdf->loadHtml($contents);
        $dompdf->render();

        $dompdf->stream('lead_based_paint_hazards.pdf', array('Attachment' => 0));

        die;
    }

    public function propertyDisclaimerPdf($id = null)
    {
        if ($id) {
            $property = Property::where('id', $id)
                    ->select('lead_based', 'lead_based_report')->first();
        }
        $view     = View::make('pdf.property_disclosure',
                compact('property'));
        $contents = $view->render();
        $dompdf = new Dompdf();
        $dompdf->loadHtml($contents);
        $dompdf->render();

        $dompdf->stream('property_disclosure.pdf', array('Attachment' => 0));

        die;
    }
}