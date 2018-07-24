<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Frontend\SellerQuestionnaireRequest;
use App\Models\SellerQuestionnaire;
use App\Models\QuestionSellerPostClosing;
use Session;

class ContractToolController extends Controller
{

    public function contractTools()
    {

        return view('frontend.contract_tools.contract_tools');
    }

    public function questionsSetForSeller()
    {

        return view('frontend.contract_tools.questions_set_for_seller');
    }

    public function addSignersContractSaleSeller()
    {

        return view('frontend.contract_tools.add_signers_contract_sale_seller');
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

        return view('frontend.contract_tools.post_closing_occupancy_agreement');
    }

    public function postClosingQuestionsThankyou()
    {

        return view('frontend.contract_tools.post_closing_questions_thankyou');
    }

    public function saveSellerQuestionnaire(SellerQuestionnaireRequest $request)
    {
//        dd($request->all());
        $data = $request->all();

        $sellerQuestionnaire = new SellerQuestionnaire();

        $sellerQuestionnaire->user_id                  = Auth::id();
        $sellerQuestionnaire->offer_id                 = Session::get('offer_id');
        $sellerQuestionnaire->household_items          = $data['household_items'];
        $sellerQuestionnaire->amount_for_earnest_money = $data['amount_for_earnest_money'];
        $sellerQuestionnaire->where_funds_deposited    = $data['where_funds_deposited'];
        $sellerQuestionnaire->real_estate_firm_name    = $data['real_estate_firm_name'];
        $sellerQuestionnaire->commission               = $data['commission'];
        $sellerQuestionnaire->agent_name               = $data['name'];
        $sellerQuestionnaire->agent_phone              = $data['phone'];
        $sellerQuestionnaire->property_vacant_date     = $data['date_of_occupancy'];

        if ($data['earnest_money'] == config('constant.inverse_seller_questionnaire.Yes')) {
            $sellerQuestionnaire->earnest_money = config('constant.inverse_seller_questionnaire.'.$data['earnest_money']);
        }
        if ($data['real_estate_agent'] == config('constant.inverse_seller_questionnaire.Yes')) {
            $sellerQuestionnaire->real_estate_agent = $data['real_estate_agent'];
        }
        if ($data['houseowners_associations'] == config('constant.inverse_seller_questionnaire.Yes')) {
            $sellerQuestionnaire->houseowners_associations = $data['houseowners_associations'];
        }
        if ($sellerQuestionnaire->save()) {

            return view('frontend.contract_tools.thankyou_pd');
        }

        return view('frontend.contract_tools.thankyou_pd');
    }

    public function saveQuestionSellerPostClosing(SellerQuestionnaireRequest $request)
    {
//        dd($request->all());
        $data = $request->all();

        $sellerQuestionnaire = new QuestionSellerPostClosing();

        $sellerQuestionnaire->user_id  = Auth::id();
        $sellerQuestionnaire->offer_id = Session::get('offer_id');

        if ($data['current_mortgage'] == config('constant.inverse_common_yes_no.Yes')) {
            $sellerQuestionnaire->current_mortgage = config('constant.inverse_common_yes_no.'.$data['current_mortgage']);
        }
        if ($data['additional_charge'] == config('constant.inverse_common_yes_no.Yes')) {
            $sellerQuestionnaire->additional_charge = config('constant.inverse_common_yes_no.'.$data['additional_charge']);
        }

        if ($data['refundable_security'] == config('constant.inverse_common_yes_no.Yes')) {
            $sellerQuestionnaire->refundable_security = config('constant.inverse_common_yes_no.'.$data['refundable_security']);
        }
        if ($data['unearned_rents'] == config('constant.inverse_common_yes_no.Yes')) {
            $sellerQuestionnaire->unearned_rents = config('constant.inverse_common_yes_no.'.$data['unearned_rents']);
        }
        if ($data['utilities'] == config('constant.inverse_common_yes_no.Yes')) {
            $sellerQuestionnaire->utilities = config('constant.inverse_common_yes_no.'.$data['utilities']);
        }
        if ($data['renter_policy'] == config('constant.inverse_common_yes_no.Yes')) {
            $sellerQuestionnaire->renter_policy = config('constant.inverse_common_yes_no.'.$data['renter_policy']);
        }
        if ($data['liability_insurance'] == config('constant.inverse_common_yes_no.Yes')) {
            $sellerQuestionnaire->liability_insurance = config('constant.inverse_common_yes_no.'.$data['liability_insurance']);
        }
        if ($sellerQuestionnaire->save()) {

            return view('frontend.contract_tools.thankyou_pd');
        }

        return view('frontend.contract_tools.thankyou_pd');
    }
}