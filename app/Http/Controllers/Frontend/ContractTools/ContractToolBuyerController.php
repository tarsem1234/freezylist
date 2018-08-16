<?php

namespace App\Http\Controllers\Frontend\ContractTools;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Frontend\SellerQuestionnaireRequest;
use App\Http\Requests\Frontend\QuestionsSellerPostClosingRequest;
use App\Http\Requests\Frontend\PropertyConditionDisclaimerRequest;
use App\Models\Signer;
use App\Models\LeadBasedPaintHazards;
use App\Models\Property;
use App\Models\PropertyConditionDisclaimer;
use App\Models\SaleOffer;
use App\Models\RentOffer;
use App\Models\UpdateSaleAgreementBysellerContract;
use App\Models\SellerQuestionnaire;
use App\Models\QuestionSellerPostClosing;
use Session;
use Auth;
use Carbon\Carbon;

class ContractToolBuyerController extends Controller
{
    public function questionSetForBuyer()
    {
        $signers = Signer::where('from_user_id', Auth::id())->with('invited_users')->get();

        $offerSession = Session::get('OFFER');

        $sellerQuestionnaire = SellerQuestionnaire::where('offer_id',
                    $offerSession['offer_id'])
                ->where('user_id', Auth::id())->first();

        return view('frontend.contract_tools.sale.buyer.question_set_for_buyer',
            compact('signers', 'sellerQuestionnaire'));
    }
    public function thankYouToBuyerForAnswer()
    {
        return view('frontend.contract_tools.sale.buyer.thank_you_to_buyer_for_answer');
    }
    public function summaryKeyTermsForBuyer()
    {
        return view('frontend.contract_tools.sale.buyer.summary_key_terms_for_buyer');
    }

    public function advisoryToBuyersAndSellers()
    {

        return view('frontend.contract_tools.sale.buyer.advisory_to_buyers_and_sellers');
    }

    public function advisoryToBuyersAndSellersThank_you_buyer()
    {

        return view('frontend.contract_tools.sale.buyer.advisory_to_buyers_and_sellers_thank_you_buyer');
    }

    public function vaThankYouForBuyer()
    {

        return view('frontend.contract_tools.sale.buyer.va_thank_you_for_buyer');
    }

    public function postClosingOccupancyAgreementByBuyer()
    {

        return view('frontend.contract_tools.sale.buyer.post_closing_occupancy_agreement_by_buyer');
    }

    public function postClosingThankyouByBuyer()
    {

        return view('frontend.contract_tools.sale.buyer.post_closing_thankyou_by_buyer');
    }

    public function updateSaleAgreementBybuyer()
    {

        return view('frontend.contract_tools.sale.buyer.update_sale_agreement_by_buyer');
    }

    public function thankyouPurchaseAgreementByBuyer()
    {

        return view('frontend.contract_tools.sale.buyer.thankyou_purchase_agreement_by_buyer');
    }

    public function disclosureByBuyerUpdate()
    {

        return view('frontend.contract_tools.sale.buyer.disclosure_by_buyer_update');
    }

    public function vaFhaloanAddendumByBuyer()
    {
        $propertyData = Session::get('PROPERTY');

        if (isset($propertyData) && $propertyData) {
            $property = Property::where('id', $propertyData)
                    ->where('user_id', Auth::id())
                    ->with('architechture', 'disclosure')->first();
        }

        return view('frontend.contract_tools.sale.buyer.VA_FHA_loan_addendum_by_buyer',
            compact('property'));
    }

    public function thankyouPdBuyer()
    {

        return view('frontend.contract_tools.sale.buyer.thankyou_pd_buyer');
    }
    public function thankYouAcceptOffer()
    {

        return view('frontend.contract_tools.sale.buyer.thank_you_accept_offer');
    }
}