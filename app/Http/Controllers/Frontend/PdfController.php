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
//        dd('in');
        if ($id) {
            $property = Property::where('id', $id)
                    ->select('lead_based', 'lead_based_report')->first();
        }
        $view     = View::make('pdf.disclosure_pdf', compact('property'));
        $contents = $view->render();

        $dompdf = new Dompdf();
        $dompdf->loadHtml($contents);
        $dompdf->render();
        $dompdf->stream();
        dd($dompdf);

        return view('frontend.about_us.index', ['aboutUs' => $aboutUs]);
    }

    public function propertyDisclaimerPdf($id = null)
    {
        dd('in');

        return view('frontend.about_us.index', ['aboutUs' => $aboutUs]);
    }
}