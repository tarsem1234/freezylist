<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Frontend\SellerQuestionnaireRequest;
use App\Http\Requests\Frontend\QuestionsSellerPostClosingRequest;
use App\Models\Signer;
use App\Models\SaleOffer;
use App\Models\RentOffer;
use App\Models\SellerQuestionnaire;
use App\Models\QuestionSellerPostClosing;
use Session;
use Auth;

class ContractToolController extends Controller
{

    public function contractTools()
    {

        return view('frontend.contract_tools.contract_tools');
    }

    public function questionsSetForSeller()
    {
        $signers = Signer::where('from_user_id', Auth::id())->with('invited_users')->get();

        return view('frontend.contract_tools.questions_set_for_seller',
            compact('signers'));
    }

    public function addSignersContractSaleSeller()
    {
        $signers = Signer::where('from_user_id', Auth::id())->with('invited_users')->get();
//        dd($signers->toArray());

        return view('frontend.contract_tools.add_signers_contract_sale_seller',
            compact('signers'));
    }

    public function thankYouToSellerForAnswer()
    {

        return view('frontend.contract_tools.thank_you_to_seller_for_answer');
    }

    public function sellerPropertyConditionDisclosure()
    {

        return view('frontend.contract_tools.seller_property_condition_disclosure');
    }

    public function disclosureBySellerUpdate()
    {

        return view('frontend.contract_tools.disclosure_by_seller_update');
    }

    public function thankyouPd()
    {

        return view('frontend.contract_tools.thankyou_pd');
    }

    public function questionsToSellerProperty()
    {

        return view('frontend.contract_tools.questions_to_seller_property');
    }

    public function postClosingOccupancyAgreement()
    {
        $offerData = Session::get('OFFER');

        if ($offerData['type'] == config('constant.inverse_property_type.Sale')) {

            $savedQuestionSellerPostClosing = QuestionSellerPostClosing::where('user_id',
                        Auth::id())
                    ->where('offer_id', $offerData['offer_id'])
                ->with('saleOffer')->first();

            $sellerQuestionnaire = SellerQuestionnaire::where('user_id',
                    Auth::id())
                ->where('offer_id', $offerData['offer_id'])
                ->with('saleOffer')->first();
//        dump($savedQuestionSellerPostClosing->toArray());
//        dump($sellerQuestionnaire->toArray());
//        dd($sellerQuestionnaire->property_vacant_date);
            $currentDate         = date('Y-m-d');

            $days = (strtotime($sellerQuestionnaire->property_vacant_date) - strtotime($currentDate))
                / (60 * 60 * 24);
            $days = $days - 30;

            $currentMortgage = $savedQuestionSellerPostClosing->current_mortgage
                / 30;

            //$daysremain= $days-30; display on frontend.

            return view('frontend.contract_tools.post_closing_occupancy_agreement',
                compact('savedQuestionSellerPostClosing', 'days',
                    'currentMortgage'));
        }
    }

    public function postClosingQuestionsThankyou()
    {

        return view('frontend.contract_tools.post_closing_questions_thankyou');
    }

    public function updateSaleAgreementBysellerContract()
    {
//        dd(Session::get('OFFERID'));

        $offerArray = Session::get('OFFER');

        if ($offerArray['type'] == config('constant.inverse_property_type.Rent')) {
            $offer  = RentOffer::where('id', $offerArray['offer_id'])
                    ->with(['property', 'seller' => function($sellerQuery) {
                            $sellerQuery->with('user_profile',
                                'business_profile');
                        }, 'buyer' => function($buyerQuery) {
                            $buyerQuery->with('user_profile', 'business_profile');
                        }, 'rent_counter_offers' => function($query) {
                            $query->latest();
                        }])->first();
        } elseif ($offerArray['type'] == config('constant.inverse_property_type.Sale')) {
            $offer  = SaleOffer::where('id', $offerArray['offer_id'])
                    ->with(['property', 'seller' => function($sellerQuery) {
                            $sellerQuery->with('user_profile',
                                'business_profile');
                        }, 'buyer' => function($buyerQuery) {
                            $buyerQuery->with('user_profile', 'business_profile');
                        }, 'sale_counter_offers' => function($query) {
                            $query->latest();
                        }])->first();
        }
//        dd($offer->toArray());

        return view('frontend.contract_tools.update_sale_agreement_byseller_contract',
            compact('offer'));
    }

    //Buyer Pages

    public function summaryKeyTermsForBuyer()
    {

        return view('frontend.contract_tools.buyer.summary_key_terms_for_buyer');
    }

    public function advisoryToBuyersAndSellers()
    {

        return view('frontend.contract_tools.buyer.advisory_to_buyers_and_sellers');
    }

    public function advisoryToBuyersAndSellersThank_you_buyer()
    {

        return view('frontend.contract_tools.buyer.advisory_to_buyers_and_sellers_thank_you_buyer');
    }

    public function vaThankYouForBuyer()
    {

        return view('frontend.contract_tools.buyer.va_thank_you_for_buyer');
    }

    public function postClosingOccupancyAgreementByBuyer()
    {

        return view('frontend.contract_tools.buyer.post_closing_occupancy_agreement_by_buyer');
    }

    public function postClosingThankyouByBuyer()
    {

        return view('frontend.contract_tools.buyer.post_closing_thankyou_by_buyer');
    }

    public function updateSaleAgreementBybuyer()
    {

        return view('frontend.contract_tools.buyer.update_sale_agreement_by_buyer');
    }

    public function thankyouPurchaseAgreementByBuyer()
    {

        return view('frontend.contract_tools.buyer.thankyou_purchase_agreement_by_buyer');
    }

    public function disclosureByBuyerUpdate()
    {

        return view('frontend.contract_tools.buyer.disclosure_by_buyer_update');
    }

    public function vaFhaloanAddendumByBuyer()
    {

        return view('frontend.contract_tools.buyer.VA_FHA_loan_addendum_by_buyer');
    }

    public function thankyouPdBuyer()
    {

        return view('frontend.contract_tools.buyer.thankyou_pd_buyer');
    }

    public function saveSellerQuestionnaire(SellerQuestionnaireRequest $request)
    {
//        dd($request->all());
        $data               = $request->all();
        $offerArray         = Session::get('OFFER');
//        dd($offerArray);
        $propertyVacantDate = date("Y-m-d",
            strtotime($data['property_vacant_date']));

        $sellerQuestionnaire                           = new SellerQuestionnaire();
        $sellerQuestionnaire->user_id                  = Auth::id();
        $sellerQuestionnaire->offer_id                 = $offerArray['offer_id'];
        $sellerQuestionnaire->household_items          = $data['household_items'];
        $sellerQuestionnaire->amount_for_earnest_money = $data['amount_for_earnest_money'];
        $sellerQuestionnaire->where_funds_deposited    = $data['where_funds_deposited'];
        $sellerQuestionnaire->real_estate_firm_name    = $data['real_estate_firm_name'];
        $sellerQuestionnaire->commission               = $data['commission'];
        $sellerQuestionnaire->agent_name               = $data['name'];
        $sellerQuestionnaire->agent_phone              = $data['phone'];
        $sellerQuestionnaire->property_vacant_date     = $propertyVacantDate;

        if ($data['add_signer'] == config('constant.inverse_common_yes_no.Yes')) {
            if (isset($data['select-email']) && count($data['select-email']) > 1) {
                $emailIds                      = implode(",",
                    $data['select-email']);
                $sellerQuestionnaire->partners = $emailIds;
            } else {
                $sellerQuestionnaire->partners = $data['select-email'];
            }
        }

        if ($data['earnest_money'] == config('constant.inverse_seller_questionnaire.Yes')) {
            $sellerQuestionnaire->earnest_money = $data['earnest_money'];
        }
        if ($data['real_estate_agent'] == config('constant.inverse_seller_questionnaire.Yes')) {
            $sellerQuestionnaire->real_estate_agent = $data['real_estate_agent'];
        }
        if ($data['houseowners_associations'] == config('constant.inverse_seller_questionnaire.Yes')) {
            $sellerQuestionnaire->houseowners_associations = $data['houseowners_associations'];
        }
        if ($data['add_signer'] == config('constant.inverse_seller_questionnaire.Yes')) {
            $sellerQuestionnaire->joint_cowners = $data['add_signer'];
        }
//        dd($sellerQuestionnaire);
        if ($sellerQuestionnaire->save()) {

            return redirect()->route('frontend.thankYouToSellerForAnswer');
        }

        return redirect()->back()->with(['flash_warning' => 'Questions for seller did not save.']);
    }

    public function saveQuestionSellerPostClosing(QuestionsSellerPostClosingRequest $request)
    {
//        dd($request->all());
        $data      = $request->all();
        $offerData = Session::get('OFFER');

        if (isset($data['additional_provisions'])) {
            $this->validate($request,
                [
                'additional_provisions' => 'required',
            ]);
            if (QuestionSellerPostClosing::where('offer_id',
                        $offerData['offer_id'])
                    ->where('user_id', Auth::id())
                    ->update(['additional_provisions' => $data['additional_provisions']])) {

                return redirect()->route('frontend.sellerPropertyConditionDisclosure');
            }
            return redirect()->back();
        }

        $postClosing = new QuestionSellerPostClosing();

        $postClosing->user_id  = Auth::id();
        $postClosing->offer_id = 16;

        if ($data['current_mortgage'] == config('constant.inverse_common_yes_no.Yes')) {
            $postClosing->current_mortgage = $data['current_mortgage'];
        }
        if ($data['additional_charge'] == config('constant.inverse_common_yes_no.Yes')) {
            $postClosing->additional_charge = $data['additional_charge'];
        }

        if ($data['refundable_security'] == config('constant.inverse_common_yes_no.Yes')) {
            $postClosing->refundable_security = $data['refundable_security'];
        }
        if ($data['unearned_rents'] == config('constant.inverse_common_yes_no.Yes')) {
            $postClosing->unearned_rents = $data['unearned_rents'];
        }
        if ($data['utilities'] == config('constant.inverse_common_yes_no.Yes')) {
            $postClosing->utilities = $data['utilities'];
        }
        if ($data['renter_policy'] == config('constant.inverse_common_yes_no.Yes')) {
            $postClosing->renter_policy = $data['renter_policy'];
        }
        if ($data['liability_insurance'] == config('constant.inverse_common_yes_no.Yes')) {
            $postClosing->liability_insurance = $data['liability_insurance'];
        }
        if ($postClosing->save()) {

            return redirect()->route('frontend.postClosingQuestionsThankyou');
        }

        return redirect()->back();
    }
}