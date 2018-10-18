<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Dompdf\Dompdf;
use App\Models\Property;
use App\Models\SaleOffer;
use App\Models\QuestionSellerPostClosing;
use App\Models\SellerQuestionnaire;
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
        $headerHtml = view()->make('pdf.header', compact('property'))->render();
        $footerHtml = view()->make('pdf.footer')->render();

        $pdf = PDF::loadView('pdf.lead_based_paint_hazards', compact('property'))
            ->setPaper('A4', 'landscape')
            ->setOption('margin-top', '40mm')
            ->setOption('margin-bottom', '20mm')
            ->setOption('header-html', $headerHtml)
            ->setOption('footer-html', $footerHtml)
            ->setOption("footer-right", "Page [page] of [topage]")
            ->setOption('user-style-sheet',
            'resources/assets/sass/frontend/common.scss');
        return $pdf->stream('lead_based_paint_hazards.pdf');
    }

    public function propertyDisclaimerPdf($id = null)
    {
        if ($id && Property::where('id', $id)->exists()) {
            $property = Property::where('id', $id)
                    ->with('architechture', 'disclosure', 'images')->first();
        } else {
            return redirect()->back();
        }
        
        $headerHtml = view()->make('pdf.header', compact('property','diffInYears'))->render();
        $footerHtml = view()->make('pdf.footer')->render();

        $pdf = PDF::loadView('pdf.property_disclosure', compact('property'))
            ->setOption('margin-top', '40mm')
            ->setOption('margin-bottom', '20mm', 'margin-top', '20mm')
            ->setPaper('A4', 'landscape')
            ->setOption('header-html', $headerHtml)
            ->setOption('footer-html', $footerHtml)
            ->setOption("footer-right", "Page [page] of [topage]")
            ->setOption('user-style-sheet',
            'resources/assets/sass/frontend/common.scss');

        return $pdf->stream('property_disclosure.pdf');

    }
    
    // Signature Pdf
    public function propertyDisclaimerSignPdf($id = null)
    {
        if ($id && Property::where('id', $id)->exists()) {
            $property = Property::where('id', $id)
                    ->with('architechture', 'disclosure', 'images')->first();
            $now         = Carbon::now()->year;
            $from        = $property->architechture->year_built;
            $diffInYears = $now - $from;
        } else {
            return redirect()->back();
        }
        
        $offer = Saleoffer::where('id',3)->with(['signatures' => function($query) {
                            $query->where('offer_id',3)
                                ->where('signature_type',
                                config('constant.inverse_signature_type.property disclaimer'));
                        }])->first();
        
//        dd($property);
        $headerHtml = view()->make('pdf.header', compact('property'))->render();
        $footerHtml = view()->make('pdf.footer')->render();

        $pdf = PDF::loadView('pdf.property_disclosure_sign', compact('property','diffInYears','offer'))
            ->setOption('margin-top', '40mm')
            ->setOption('margin-bottom', '20mm', 'margin-top', '20mm')
            ->setPaper('A4', 'portrait')
            ->setOption("footer-right", "Page [page] of [topage]")
            ->setOption('header-html', $headerHtml)
            ->setOption('footer-html', $footerHtml)
            ->setOption("footer-right", "Page [page] of [topage]")
            ->setOption('user-style-sheet',
            'resources/assets/sass/frontend/common.scss');

        return $pdf->stream('property_disclosure_signatures.pdf');

    }
    public function leadBasedSignPdf($id = null)
    {
        if ($id) {
            $property = Property::where('id', $id)
                    ->select('lead_based', 'lead_based_report')->first();
        }
        
        $offer = Saleoffer::where('id',3)->with(['signatures' => function($query) {
                            $query->where('offer_id',3)
                                ->where('signature_type',
                                config('constant.inverse_signature_type.lead based'));
                        }])->first();

        $headerHtml = view()->make('pdf.header', compact('property'))->render();
        $footerHtml = view()->make('pdf.footer')->render();

        $pdf = PDF::loadView('pdf.lead_based_sign', compact('property','offer'))
            ->setOption('margin-top', '40mm')
            ->setOption('margin-bottom', '20mm', 'margin-top', '20mm')
            ->setPaper('A4', 'portrait')
            ->setOption('header-html', $headerHtml)
            ->setOption('footer-html', $footerHtml)
            ->setOption("footer-right", "Page [page] of [topage]")
            ->setOption('user-style-sheet',
            'resources/assets/sass/frontend/common.scss');

        return $pdf->stream('lead_based_signatures.pdf');
    }
    public function advisorySignPdf($id = 37)
    {
        if ($id) {
            $property = Property::where('id', $id)
                    ->with('architechture', 'disclosure', 'images')->first();
        }
        $offer = Saleoffer::where('id',3)->with(['signatures' => function($query) {
                            $query->where('offer_id',3)
                                ->where('signature_type',
                                config('constant.inverse_signature_type.advisory to buyers and sellers'));
                        }])->first();

        $headerHtml = view()->make('pdf.header', compact('property'))->render();
        $footerHtml = view()->make('pdf.footer')->render();

        $pdf = PDF::loadView('pdf.advisory_sign', compact('property','offer'))
            ->setOption('margin-top', '40mm')
            ->setOption('margin-bottom', '20mm', 'margin-top', '20mm')
            ->setPaper('A4', 'portrait')
            ->setOption('header-html', $headerHtml)
            ->setOption('footer-html', $footerHtml)
            ->setOption("footer-right", "Page [page] of [topage]")
            ->setOption('user-style-sheet',
            'resources/assets/sass/frontend/common.scss');

        return $pdf->stream('advisory_signatures.pdf');
    }
    public function postClosingSignPdf($id = 37)
    {
        if ($id) {
            $property = Property::where('id', $id)
                    ->with('architechture', 'disclosure', 'images')->first();
        }
        $offer = SaleOffer::where('id', 3)
                    ->with(['property' => function($query) {
                            $query->select('id', 'lead_based',
                                'lead_based_report', 'user_id');
                        },'signatures' => function($query) {
                            $query->where('offer_id',3)
                                ->where('signature_type',
                                config('constant.inverse_signature_type.post closing occupancy agreement'));
                        }])->first();
        $savedQuestionSellerPostClosing = QuestionSellerPostClosing::where('offer_id', 3)
                ->with('saleOffer')->first();
        $sellerQuestionnaire = SellerQuestionnaire::where('offer_id', 3)
                ->with(['saleOffer.seller.user_profile', 'saleOffer.seller.business_profile',
                    'saleOffer.buyer.user_profile', 'saleOffer.buyer.business_profile',
                    'saleOffer.property'])->first();
        $currentDate         = date('Y-m-d');
        $days = $currentMortgage = null;
        if ($sellerQuestionnaire) {
            $days = (strtotime($sellerQuestionnaire->property_vacant_date) - strtotime($currentDate))
                / (60 * 60 * 24);
            $days = $days - 30;
        }
        if ($savedQuestionSellerPostClosing) {
            $currentMortgage = $savedQuestionSellerPostClosing->current_mortgage
                / 30;
        }

        $headerHtml = view()->make('pdf.header', compact('property'))->render();
        $footerHtml = view()->make('pdf.footer')->render();

        $pdf = PDF::loadView('pdf.post_closing_sign', compact('property','offer','savedQuestionSellerPostClosing','sellerQuestionnaire','days','currentMortgage'))
            ->setOption('margin-top', '40mm')
            ->setOption('margin-bottom', '20mm', 'margin-top', '20mm')
            ->setPaper('A4', 'portrait')
            ->setOption('header-html', $headerHtml)
            ->setOption('footer-html', $footerHtml)
            ->setOption("footer-right", "Page [page] of [topage]")
            ->setOption('user-style-sheet',
            'resources/assets/sass/frontend/common.scss');

        return $pdf->stream('post_closing_signatures.pdf');
    }
    public function VaFhsSignPdf($id = 37)
    {
        if ($id) {
            $property = Property::where('id', $id)
                    ->with('architechture', 'disclosure', 'images')->first();
        }
        $offer = Saleoffer::where('id',3)->with(['signatures' => function($query) {
                            $query->where('offer_id',3)
                                ->where('signature_type',
                                config('constant.inverse_signature_type.VA FHA loan addendum'));
                        }])->first();

        $headerHtml = view()->make('pdf.header', compact('property'))->render();
        $footerHtml = view()->make('pdf.footer')->render();

        $pdf = PDF::loadView('pdf.va_fha_sign', compact('property','offer'))
            ->setOption('margin-top', '40mm')
            ->setOption('margin-bottom', '20mm', 'margin-top', '20mm')
            ->setPaper('A4', 'portrait')
            ->setOption('header-html', $headerHtml)
            ->setOption('footer-html', $footerHtml)
            ->setOption("footer-right", "Page [page] of [topage]")
            ->setOption('user-style-sheet',
            'resources/assets/sass/frontend/common.scss');

        return $pdf->stream('va_fha_signatures.pdf');
    }
    public function saleAgreementSignPdf($id = 37)
    {
        if ($id) {
            $property = Property::where('id', $id)
                    ->with('architechture', 'disclosure', 'images')->first();
        }
        $offer = Saleoffer::where('id',3)->with(['signatures' => function($query) {
                            $query->where('offer_id',3)
                                ->where('signature_type',
                                config('constant.inverse_signature_type.sale agreement'));
                        }])->first();

        $headerHtml = view()->make('pdf.header', compact('property'))->render();
        $footerHtml = view()->make('pdf.footer')->render();

        $pdf = PDF::loadView('pdf.sale_agreement_sign', compact('property','offer'))
            ->setOption('margin-top', '40mm')
            ->setOption('margin-bottom', '20mm', 'margin-top', '20mm')
            ->setPaper('A4', 'portrait')
            ->setOption('header-html', $headerHtml)
            ->setOption('footer-html', $footerHtml)
            ->setOption("footer-right", "Page [page] of [topage]")
            ->setOption('user-style-sheet',
            'resources/assets/sass/frontend/common.scss');

        return $pdf->stream('sale_agreement_signatures.pdf');
    }
}