<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Frontend\SellerQuestionnaireRequest;
use App\Http\Requests\Frontend\QuestionsSellerPostClosingRequest;
use App\Http\Requests\Frontend\PropertyConditionDisclaimerRequest;
use App\Models\Signer;
use App\Models\PropertyConditionDisclaimer;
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
                $sellerQuestionnaire->partners = $data['select-email'][0];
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
        $postClosing->offer_id = $offerData['offer_id'];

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

    public function saveSellerPropertyConditionDisclosure(PropertyConditionDisclaimerRequest $request)
    {
//        dd($request->all());
        $data = $request->all();

        if (count($data['property_includes']) > 0) {
            $propertyIncludes = implode(',', $data['property_includes']);
        }
        if (isset($data['central_heating_type'])) {
            $centralHeatingType = implode(',', $data['central_heating_type']);
        }
        if (isset($data['central_air_conditioning_type'])) {
            $centralAirConditioningType = implode(',',
                $data['central_air_conditioning_type']);
        }
        if (isset($data['water_heater_type'])) {
            $waterHeaterType = implode(',', $data['water_heater_type']);
        }
        if (isset($data['water_supply_type'])) {
            $waterSupplyType = implode(',', $data['water_supply_type']);
        }
        if (isset($data['sewage_disposal_type'])) {
            $sewageDisposalType = implode(',', $data['sewage_disposal_type']);
        }
        if (isset($data['gas_supply_type'])) {
            $gasSupplyType = implode(',', $data['gas_supply_type']);
        }

        $offerData = Session::get('OFFER');

        $propertyConditionDisclaimer = new PropertyConditionDisclaimer();

        $propertyConditionDisclaimer->offer_id                     = $offerData['offer_id'];
        $propertyConditionDisclaimer->property_age                 = $data['propertyage'];
        $propertyConditionDisclaimer->date_added                   = $data['date_of_occupancy'];
        $propertyConditionDisclaimer->occupy                       = $data['occupy'];
        $propertyConditionDisclaimer->how_long                     = $data['howlong'];
        $propertyConditionDisclaimer->property_is                  = $data['propertyis'];
        $propertyConditionDisclaimer->roof_type                    = $data['rooftype'];
        $propertyConditionDisclaimer->roof_age                     = $data['roofage'];
        $propertyConditionDisclaimer->house_owners_associations    = $data['houseowners_associations'];
        $propertyConditionDisclaimer->name_address                 = $data['name_address'];
        $propertyConditionDisclaimer->monthly_dues                 = $data['monthly_dues'];
        $propertyConditionDisclaimer->transfer_fees                = $data['transfer_fees'];
        $propertyConditionDisclaimer->special_assessments          = $data['special_assessments'];
        $propertyConditionDisclaimer->how_many                     = $data['howmany'];
        $propertyConditionDisclaimer->how_many_remotes             = $data['how_many_remotes'];
        $propertyConditionDisclaimer->heat_pump_age                = $data['heat_pump_age'];
        $propertyConditionDisclaimer->central_heating_age          = $data['central_heating_age'];
        $propertyConditionDisclaimer->central_air_conditioning_age = $data['central_air_conditioning_age'];
        $propertyConditionDisclaimer->water_heater_age             = $data['water_heater_age'];
        if (!empty($propertyIncludes)) {
            $propertyConditionDisclaimer->property_includes = $propertyIncludes;
        }
        if (isset($data['pool'])) {
            $propertyConditionDisclaimer->pool_type = $data['pool'];
        }
        if (isset($data['garage'])) {
            $propertyConditionDisclaimer->garage_type = $data['garage'];
        }
        if (isset($centralHeatingType)) {
            $propertyConditionDisclaimer->central_heating_type = $centralHeatingType;
        }
        if (isset($centralAirConditioningType)) {
            $propertyConditionDisclaimer->central_air_conditioning_type = $centralAirConditioningType;
        }
        if (isset($waterHeaterType)) {
            $propertyConditionDisclaimer->water_heater_type = $waterHeaterType;
        }
        if (isset($waterSupplyType)) {
            $propertyConditionDisclaimer->water_supply_type = $waterSupplyType;
        }
        if (isset($sewageDisposalType)) {
            $propertyConditionDisclaimer->sewage_disposal_type = $sewageDisposalType;
        }
        if (isset($gasSupplyType)) {
            $propertyConditionDisclaimer->gas_supply_type = $gasSupplyType;
        }
        $propertyConditionDisclaimer->other_items_included           = $data['other_items_included'];
        $propertyConditionDisclaimer->best_knowledge                 = $data['bsknowledge'];
        $propertyConditionDisclaimer->best_knowledge_explain         = $data['bsknowledge_explain'];
        $propertyConditionDisclaimer->interior_walls                 = $data['interior_walls'];
        $propertyConditionDisclaimer->ceilings                       = $data['ceilings'];
        $propertyConditionDisclaimer->floors                         = $data['floors'];
        $propertyConditionDisclaimer->windows                        = $data['windows'];
        $propertyConditionDisclaimer->doors                          = $data['doors'];
        $propertyConditionDisclaimer->insulation                     = $data['insulation'];
        $propertyConditionDisclaimer->plumbing                       = $data['plumbing'];
        $propertyConditionDisclaimer->sewer                          = $data['sewer'];
        $propertyConditionDisclaimer->electrical_system              = $data['electrical_system'];
        $propertyConditionDisclaimer->exterior_walls                 = $data['exterior_walls'];
        $propertyConditionDisclaimer->roof                           = $data['roof'];
        $propertyConditionDisclaimer->basement                       = $data['basement'];
        $propertyConditionDisclaimer->foundation                     = $data['foundation'];
        $propertyConditionDisclaimer->slab                           = $data['slab'];
        $propertyConditionDisclaimer->drive_way                      = $data['driveway'];
        $propertyConditionDisclaimer->side_walks                     = $data['sidewalks'];
        $propertyConditionDisclaimer->central_heating                = $data['central_heating'];
        $propertyConditionDisclaimer->heat_pump                      = $data['heat_pump'];
        $propertyConditionDisclaimer->central_air                    = $data['central_air_conditioning'];
        $propertyConditionDisclaimer->partb_details                  = $data['partb_details'];
        $propertyConditionDisclaimer->any_repairs                    = $data['any_repairs'];
        $propertyConditionDisclaimer->substances                     = $data['substances'];
        $propertyConditionDisclaimer->features_shared                = $data['features_shared'];
        $propertyConditionDisclaimer->any_authorized_changes         = $data['any_authorized_changes'];
        $propertyConditionDisclaimer->most_recent_survey             = $data['most_recent_survey'];
        $propertyConditionDisclaimer->any_change_since_latest_survey = $data['any_change_since_latest_survey'];
        $propertyConditionDisclaimer->any_encroachments              = $data['any_encroachments'];
        $propertyConditionDisclaimer->repairs                        = $data['repairs'];
        $propertyConditionDisclaimer->repairs_with_building_codes    = $data['repairs_with_building_codes'];
        $propertyConditionDisclaimer->land_fill                      = $data['landfill'];
        $propertyConditionDisclaimer->any_settling                   = $data['any_settling'];
        $propertyConditionDisclaimer->problems                       = $data['problems'];
        $propertyConditionDisclaimer->requirement                    = $data['requirement'];
        $propertyConditionDisclaimer->location                       = $data['location'];
        $propertyConditionDisclaimer->interior                       = $data['interior'];
        $propertyConditionDisclaimer->structural_damage              = $data['structural_damage'];
        $propertyConditionDisclaimer->any_zoning_violations          = $data['any_zoning_violations'];
        $propertyConditionDisclaimer->neighborhood_noise             = $data['neighborhood_noise'];
        $propertyConditionDisclaimer->restrictions                   = $data['restrictions'];
        $propertyConditionDisclaimer->any_common_area                = $data['any_common_area'];
        $propertyConditionDisclaimer->any_notices                    = $data['any_notices'];
        $propertyConditionDisclaimer->any_lawsuit                    = $data['any_lawsuit'];
        $propertyConditionDisclaimer->any_system                     = $data['any_system'];
        $propertyConditionDisclaimer->any_exterior                   = $data['any_exterior'];
        $propertyConditionDisclaimer->any_finished_rooms             = $data['any_finished_rooms'];
        $propertyConditionDisclaimer->septic_tank_for_bedrooms       = $data['septic_tank_for_bedrooms'];
        $propertyConditionDisclaimer->any_septic_tank                = $data['any_septic_tank'];
        $propertyConditionDisclaimer->affected                       = $data['affected'];
        $propertyConditionDisclaimer->in_an_historical_district      = $data['in_an_historical_district'];
        $propertyConditionDisclaimer->partc_details                  = $data['partc_details'];

        $propertyConditionDisclaimer->save();





//        $propertyConditionDisclaimer->interior_walls                 = config('constant.inverse_property_condition_disclaimer.'.$data['interior_walls']);
//        $propertyConditionDisclaimer->ceilings                       = config('constant.inverse_property_condition_disclaimer.'.$data['ceilings']);
//        $propertyConditionDisclaimer->floors                         = config('constant.inverse_property_condition_disclaimer.'.$data['floors']);
//        $propertyConditionDisclaimer->windows                        = config('constant.inverse_property_condition_disclaimer.'.$data['windows']);
//        $propertyConditionDisclaimer->doors                          = config('constant.inverse_property_condition_disclaimer.'.$data['doors']);
//        $propertyConditionDisclaimer->insulation                     = config('constant.inverse_property_condition_disclaimer.'.$data['insulation']);
//        $propertyConditionDisclaimer->plumbing                       = config('constant.inverse_property_condition_disclaimer.'.$data['plumbing']);
//        $propertyConditionDisclaimer->sewer                          = config('constant.inverse_property_condition_disclaimer.'.$data['sewer']);
//        $propertyConditionDisclaimer->electrical_system              = config('constant.inverse_property_condition_disclaimer.'.$data['electrical_system']);
//        $propertyConditionDisclaimer->exterior_walls                 = config('constant.inverse_property_condition_disclaimer.'.$data['exterior_walls']);
//        $propertyConditionDisclaimer->roof                           = config('constant.inverse_property_condition_disclaimer.'.$data['roof']);
//        $propertyConditionDisclaimer->basement                       = config('constant.inverse_property_condition_disclaimer.'.$data['basement']);
//        $propertyConditionDisclaimer->foundation                     = config('constant.inverse_property_condition_disclaimer.'.$data['foundation']);
//        $propertyConditionDisclaimer->slab                           = config('constant.inverse_property_condition_disclaimer.'.$data['slab']);
//        $propertyConditionDisclaimer->drive_way                      = config('constant.inverse_property_condition_disclaimer.'.$data['driveway']);
//        $propertyConditionDisclaimer->side_walks                     = config('constant.inverse_property_condition_disclaimer.'.$data['sidewalks']);
//        $propertyConditionDisclaimer->central_heating                = config('constant.inverse_property_condition_disclaimer.'.$data['central_heating']);
//        $propertyConditionDisclaimer->heat_pump                      = config('constant.inverse_property_condition_disclaimer.'.$data['heat_pump']);
//        $propertyConditionDisclaimer->central_air                    = config('constant.inverse_property_condition_disclaimer.'.$data['central_air_conditioning']);
//        $propertyConditionDisclaimer->partb_details                  = config('constant.inverse_property_condition_disclaimer.'.$data['partb_details']);
//        $propertyConditionDisclaimer->any_repairs                    = $data['any_repairs'];
//        $propertyConditionDisclaimer->substances                     = config('constant.inverse_property_condition_disclaimer.'.$data['substances']);
//        $propertyConditionDisclaimer->features_shared                = config('constant.inverse_property_condition_disclaimer.'.$data['features_shared']);
//        $propertyConditionDisclaimer->any_authorized_changes         = config('constant.inverse_property_condition_disclaimer.'.$data['any_authorized_changes']);
//        $propertyConditionDisclaimer->most_recent_survey             = config('constant.inverse_property_condition_disclaimer.'.$data['most_recent_survey']);
//        $propertyConditionDisclaimer->any_change_since_latest_survey = config('constant.inverse_property_condition_disclaimer.'.$data['any_change_since_latest_survey']);
//        $propertyConditionDisclaimer->any_encroachments              = config('constant.inverse_property_condition_disclaimer.'.$data['any_encroachments']);
//        $propertyConditionDisclaimer->repairs                        = config('constant.inverse_property_condition_disclaimer.'.$data['repairs']);
//        $propertyConditionDisclaimer->repairs_with_building_codes    = config('constant.inverse_property_condition_disclaimer.'.$data['repairs_with_building_codes']);
//        $propertyConditionDisclaimer->land_fill                      = config('constant.inverse_property_condition_disclaimer.'.$data['landfill']);
//        $propertyConditionDisclaimer->any_settling                   = config('constant.inverse_property_condition_disclaimer.'.$data['any_settling']);
//        $propertyConditionDisclaimer->problems                       = config('constant.inverse_property_condition_disclaimer.'.$data['problems']);
//        $propertyConditionDisclaimer->requirement                    = config('constant.inverse_property_condition_disclaimer.'.$data['requirement']);
//        $propertyConditionDisclaimer->location                       = config('constant.inverse_property_condition_disclaimer.'.$data['location']);
//        $propertyConditionDisclaimer->interior                       = config('constant.inverse_property_condition_disclaimer.'.$data['interior']);
//        $propertyConditionDisclaimer->structural_damage              = config('constant.inverse_property_condition_disclaimer.'.$data['structural_damage']);
//        $propertyConditionDisclaimer->any_zoning_violations          = config('constant.inverse_property_condition_disclaimer.'.$data['any_zoning_violations']);
//        $propertyConditionDisclaimer->neighborhood_noise             = config('constant.inverse_property_condition_disclaimer.'.$data['neighborhood_noise']);
//        $propertyConditionDisclaimer->restrictions                   = config('constant.inverse_property_condition_disclaimer.'.$data['restrictions']);
//        $propertyConditionDisclaimer->any_common_area                = config('constant.inverse_property_condition_disclaimer.'.$data['any_common_area']);
//        $propertyConditionDisclaimer->any_notices                    = config('constant.inverse_property_condition_disclaimer.'.$data['any_notices']);
//        $propertyConditionDisclaimer->any_lawsuit                    = config('constant.inverse_property_condition_disclaimer.'.$data['any_lawsuit']);
//        $propertyConditionDisclaimer->any_system                     = config('constant.inverse_property_condition_disclaimer.'.$data['any_system']);
//        $propertyConditionDisclaimer->any_exterior                   = config('constant.inverse_property_condition_disclaimer.'.$data['any_exterior']);
//        $propertyConditionDisclaimer->any_finished_rooms             = config('constant.inverse_property_condition_disclaimer.'.$data['any_finished_rooms']);
//        $propertyConditionDisclaimer->septic_tank_for_bedrooms       = config('constant.inverse_property_condition_disclaimer.'.$data['septic_tank_for_bedrooms']);
//        $propertyConditionDisclaimer->any_septic_tank                = config('constant.inverse_property_condition_disclaimer.'.$data['any_septic_tank']);
//        $propertyConditionDisclaimer->affected                       = config('constant.inverse_property_condition_disclaimer.'.$data['affected']);
//        $propertyConditionDisclaimer->in_an_historical_district      = config('constant.inverse_property_condition_disclaimer.'.$data['in_an_historical_district']);
//        $propertyConditionDisclaimer->partc_details                  = $data['partc_details'];
    }
}