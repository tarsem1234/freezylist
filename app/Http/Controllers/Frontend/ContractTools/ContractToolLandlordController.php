<?php

namespace App\Http\Controllers\Frontend\ContractTools;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Frontend\LandlordQuestionnaireRequest;
use App\Http\Requests\Frontend\QuestionsSellerPostClosingRequest;
use App\Http\Requests\Frontend\PropertyConditionDisclaimerRequest;
use App\Models\Signer;
use App\Models\RentAgreement;
use App\Models\LeadBasedPaintHazards;
use App\Models\Property;
use App\Models\PropertyConditionDisclaimer;
use App\Models\SaleOffer;
use App\Models\RentOffer;
use App\Models\UpdateSaleAgreementBysellerContract;
use App\Models\BuyerQuestionnaire;
use App\Models\QuestionSellerPostClosing;
use App\Models\Signature;
use App\Models\LandlordQuestionnaire;
use Session;
use Auth;
use Carbon\Carbon;

class ContractToolLandlordController extends Controller
{

    public function contractToolsRent()
    {

        return view('frontend.contract_tools.rent.contract_tools_rent');
    }

    public function questionsToLandlord()
    {
        $signers      = Signer::where('from_user_id', Auth::id())->whereHas('invited_users')->with('invited_users')->get();
        $offerSession = Session::get('OFFER');

        $landlordQuestionnaire = LandlordQuestionnaire::where('user_id',
                    Auth::id())
                ->where('offer_id', $offerSession['offer_id'])->first();

        return view('frontend.contract_tools.rent.questions_to_landlord',
            compact('signers', 'landlordQuestionnaire'));
    }

    public function addSignersContractRentLandlord()
    {
        return view('frontend.contract_tools.rent.add-signers-contract-rent-landlord');
    }

    public function thankYouToLandlordForAnswer()
    {
        return view('frontend.contract_tools.rent.thank_you_to_landlord_for_answer');
    }

    public function disclosuresRentContractTool($id = null)
    {
//        dd(Session::all());
        $propertyData = Session::get('PROPERTY');

        if (isset($propertyData) && $propertyData) {
            $property = Property::where('id', $propertyData)
                    ->where('user_id', Auth::id())
                    ->with('architechture', 'disclosure')->first();
        }

        if ($id) {
            $property = Property::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->with('architechture', 'disclosure')->first();
        }
        $diffInYears = null;
        if (isset($property)) {
            $now         = Carbon::now()->year;
            $from        = $property->architechture->year_built;
            $diffInYears = $now - $from;

            return view('frontend.contract_tools.rent.disclosures_rent_contract_tool',
                compact('diffInYears', 'property'));
        }

        return view('frontend.contract_tools.rent.disclosures_rent_contract_tool');
    }

    public function thankyouDiscloserTool()
    {
        return view('frontend.contract_tools.rent.thankyou_discloser_tool');
    }

    public function leaseAgreement()
    {
        $offerArray = Session::get('OFFER');

        if ($offerArray['type'] == config('constant.inverse_property_type.Rent')) {
            $offer     = RentOffer::where('id', $offerArray['offer_id'])
                    ->with(['property.propertyConditionDisclaimer' => function($propertyCondDis) {
                            $propertyCondDis->select('property_id',
                                'best_knowledge_explain', 'partb_details',
                                'partc_details');
                        }, 'landlordQuestionnaire', 'landlord' => function($sellerQuery) {
                            $sellerQuery->with('user_profile',
                                'business_profile');
                        }, 'tenant' => function($buyerQuery) {
                            $buyerQuery->with('user_profile', 'business_profile');
                        }, 'rent_counter_offers' => function($query) {
                            $query->latest();
                        }, 'rentAgreement'])->first();
            return view('frontend.contract_tools.rent.lease_agreement',
                compact('offer'));
        }

        return view('frontend.contract_tools.rent.lease_agreement');
    }

    public function saveLeaseAgreement()
    {
        if (!Session::get('OFFER')) {
            return redirect()->route('frontend.recieved.offers');
        }
        $offerArray = Session::get('OFFER');
        if (RentAgreement::where('rent_offer_id', $offerArray['offer_id'])) {
            $rentAgreement                = new RentAgreement;
            $rentAgreement->rent_offer_id = $offerArray['offer_id'];
            if ($rentAgreement->save()) {
                return redirect()->route('frontend.thankyouLeaseAgreementLandlord');
            }
            return redirect()->route('frontend.thankyouLeaseAgreementLandlord');
        }
        return redirect()->back();
    }

    public function thankyouLeaseAgreementLandlord()
    {
        return view('frontend.contract_tools.rent.thankyou_lease_agreement_landlord');
    }

    public function saveQuestionsToLandlord(LandlordQuestionnaireRequest $request)
    {
        $offerArray = Session::get('OFFER');

        if (LandlordQuestionnaire::where('user_id', Auth::id())->where('offer_id',
                $offerArray['offer_id'])->exists()) {
            return redirect()->route('frontend.thankYouToLandlordForAnswer');
        }

        $data                  = $request->all();
        $landlordQuestionnaire = new LandlordQuestionnaire;

        $landlordQuestionnaire->user_id              = Auth::id();
        $landlordQuestionnaire->offer_id             = $offerArray['offer_id'];
        $landlordQuestionnaire->security_deposit     = $data['security_deposit'];
        $landlordQuestionnaire->pets_welcome         = $data['pets_welcome'];
        $landlordQuestionnaire->effective_start_date = $data['property_vacant_date'];
        $landlordQuestionnaire->furnishings          = $data['furnishings'];
        $landlordQuestionnaire->utilities            = $data['utilities'];
        $landlordQuestionnaire->joint_cowners        = $data['joint_cowners'];

        if (isset($data['non_refundable_pet_deposit'])) {
            $landlordQuestionnaire->non_refundable_pet_deposit = $data['non_refundable_pet_deposit'];
        }
        if (isset($data['select_email'])) {
            $landlordQuestionnaire->partner = implode(',', $data['select_email']);
        }
        if ($landlordQuestionnaire->save()) {
            return redirect()->route('frontend.thankYouToLandlordForAnswer');
        }
        return redirect()->back();
    }

    //sign documents landlord

    public function sdThankyouForReviewSummaryKeyTermsLandlord()
    {

        return view('frontend.contract_tools.rent.sign_documents.landlord.sd_thank_you_for_review_summary_key_terms_Landlord');
    }

    public function sdDisclosuresRentLandlord($id=null)
    {
        if(empty(Session::get('PROPERTY')) || empty(Session::get('OFFER'))){
            return redirect()->route('frontend.sent.offers');
        }

        $propertyData = Session::get('PROPERTY');
        $offerArray   = Session::get('OFFER');

        if (isset($propertyData) && $propertyData) {
            $property = Property::where('id', $propertyData)
                    ->with('architechture', 'disclosure')->first();
        }

        if ($id) {
            $property = Property::where('id', $id)
                    ->where('user_id', Auth::id())
                    ->with('architechture', 'disclosure')->first();
        }
        $diffInYears = null;
//        dump($property->toArray());
        if (isset($property)) {
            $now         = Carbon::now()->year;
            $from        = $property->architechture->year_built;
            $diffInYears = $now - $from;

            $offer = null;
            if (!empty($offerArray)) {
                $offer = RentOffer::where('id', $offerArray['offer_id'])
                        ->with(['tenant.user_profile', 'tenant.business_profile', 'landlord.user_profile',
                            'landlord.business_profile', 'property', 'signatures' => function($query) {
                                $query->where('user_id', Auth::id())
                                ->where('signature_type',
                                    config('constant.inverse_signature_type.property disclaimer'));
                            }])->first();
            }
            return view('frontend.contract_tools.rent.sign_documents.landlord.sd_disclosures_rent_landlord',
                compact('diffInYears', 'property', 'offer'));
        }
        return view('frontend.contract_tools.rent.sign_documents.landlord.sd_disclosures_rent_landlord');
    }

    public function sdThankYouLandlordForPd()
    {

        return view('frontend.contract_tools.rent.sign_documents.landlord.sd_thank_you_landlord_for_pd');
    }

    public function sdLeaseAgreementByLandlord()
    {
        $offerArray = Session::get('OFFER');

        if ($offerArray['type'] == config('constant.inverse_property_type.Rent')) {
            $offer     = RentOffer::where('id', $offerArray['offer_id'])
                    ->with(['property.propertyConditionDisclaimer' => function($propertyCondDis) {
                            $propertyCondDis->select('property_id',
                                'best_knowledge_explain', 'partb_details',
                                'partc_details');
                        }, 'landlordQuestionnaire', 'landlord' => function($sellerQuery) {
                            $sellerQuery->with('user_profile',
                                'business_profile');
                        }, 'tenant' => function($buyerQuery) {
                            $buyerQuery->with('user_profile', 'business_profile');
                        }, 'rent_counter_offers' => function($query) {
                            $query->latest();
                        }, 'rentAgreement','signatures'])->first();
            return view('frontend.contract_tools.rent.sign_documents.landlord.sd_lease_agreement_by_landlord',
                compact('offer'));
        }
        return view('frontend.contract_tools.rent.sign_documents.landlord.sd_lease_agreement_by_landlord');
    }

    public function sdThankyouLeaseAgreementLandlord()
    {

        return view('frontend.contract_tools.rent.sign_documents.landlord.sd_thankyou_lease_agreement_landlord');
    }
}