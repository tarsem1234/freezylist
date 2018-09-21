<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Dompdf\Dompdf;
use App\Models\Property;
use Auth;
use View;
use Carbon\Carbon;
use PDF;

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
        $pdf = PDF::loadView('pdf.lead_based_paint_hazards', compact('property'))
            ->setPaper('A4', 'landscape')
            ->setOption('footer-html',
            '<div class="footer"><a>http://freezylist.lusites.xyz</a></div>');

        return $pdf->stream('lead_based_paint_hazards.pdf');
    }

    public function propertyDisclaimerPdf($id = null)
    {
        if ($id) {
            $property = Property::where('id', $id)
                    ->with('architechture', 'disclosure','images')->first();
        }
//        $header = View::make('pdf.abc')->render();
//        $pdf    = PDF::loadView('pdf.property_disclosure', compact('property'))
//            ->setPaper('A4', 'landscape')
//            ->setOption('header-html', $header)
//            ->setOption('header-right', '[page]/[toPage]')
//            ->setOption('header-left', '[date]');
//        $pdf->setOption('footer-html',
//            "<div class='footer'><a>http://freezylist.lusites.xyz</a></div>");
//        
//dd($property);


        $headerHtml = view()->make('pdf.abc',compact('property'))->render();
        $footerHtml = view()->make('pdf.footer')->render();

        $pdf = PDF::loadView('pdf.property_disclosure', compact('property'))
            ->setOption('margin-top', '40mm')
            ->setOption('margin-bottom', '30mm')
            ->setOption('header-html', $headerHtml)
            ->setOption('footer-html', $footerHtml);
        return $pdf->stream('property_disclosure.pdf');

//        return $pdf->stream('property_disclosure.pdf');
    }
}