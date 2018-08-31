<?php

namespace App\Http\Controllers\Frontend\ContractTools;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Signer;
use App\Models\Property;
use App\Models\PropertyConditionDisclaimer;
use App\Models\RentOffer;
use App\Models\BuyerQuestionnaire;
use App\Models\Signature;
use App\Models\TenantQuestionnaire;
use Session;
use Auth;
use Carbon\Carbon;

class ContractToolTenantController extends Controller
{

    public function thankyouForRentOffer()
    {
        return view('frontend.contract_tools.rent.tenant.thankyou_for_rent_offer');
    }

    public function questionSetForTenant()
    {
        return view('frontend.contract_tools.rent.buyer.question_set_for_tenant');
    }

    public function addSignersContractRentTenant()
    {
        $signers      = Signer::where('from_user_id', Auth::id())->with('invited_users')->get();
        $offerSession = Session::get('OFFER');

        $tenantQuestionnaire = TenantQuestionnaire::where('user_id', Auth::id())
                ->where('rent_offer_id', $offerSession['offer_id'])->first();

        return view('frontend.contract_tools.rent.buyer.add_signers_contract_rent_tenant',
            compact('signers', 'tenantQuestionnaire'));
    }

    public function saveAddSignersContractRentTenant(Request $request)
    {
        $offerSession = Session::get('OFFER');
        if (TenantQuestionnaire::where('user_id', Auth::id)->where('rent_offer_id',
                $offerSession['offer_id'])->exist()) {
            return redirect()->route('frontend.summaryKeyTermsForTenant');
        }
        $data = $request->all();
        $this->validate($request,
            [
            'joint_cowners' => 'required',
            'select-email.*' => 'required|email',
        ]);
        $tenantQuestionnaire                = new TenantQuestionnaire;
        $tenantQuestionnaire->user_id       = Auth::id();
        $tenantQuestionnaire->rent_offer_id = $offerSession['offer_id'];
        $tenantQuestionnaire->joint_cowners = $data['joint_cowners'];
        $tenantQuestionnaire->partners      = implode(',',$data['select-email']);
        if ($tenantQuestionnaire->save()) {

            return redirect()->route('frontend.summaryKeyTermsForTenant');
        }
        return redirect()->back();
    }

    public function summaryKeyTermsForTenant()
    {
        return view('frontend.contract_tools.rent.buyer.summary_key_terms_for_tenant');
    }

    public function thankYouForReviewSummaryKeyTerms()
    {
        return view('frontend.contract_tools.rent.buyer.thank_you_for_review_summary_key_terms');
    }

    public function disclosuresRentContractToolReviewTenant($id = null)
    {
        $propertyData = Session::get('PROPERTY');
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
        if (isset($property)) {
            $now         = Carbon::now()->year;
            $from        = $property->architechture->year_built;
            $diffInYears = $now - $from;

            return view('frontend.contract_tools.rent.buyer.disclosures_rent_contract_tool_review_tenant',
                compact('diffInYears', 'property'));
        }

        return view('frontend.contract_tools.rent.buyer.disclosures_rent_contract_tool_review_tenant');
    }

    public function thankyouDiscloserToolTenant()
    {
        return view('frontend.contract_tools.rent.buyer.thankyou_discloser_tool_tenant');
    }

    public function leaseAgreementReviewTenant()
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
            return view('frontend.contract_tools.rent.buyer.lease_agreement_review_tenant',
                compact('offer'));
        }

        return view('frontend.contract_tools.rent.buyer.lease_agreement_review_tenant');
    }

    public function thankyouLeaseAgreementTenant()
    {
        forgetPropertyOffer();
        return view('frontend.contract_tools.rent.buyer.thankyou_lease_agreement_tenant');
    }
}