<?php

namespace App\Http\Controllers\Frontend\ContractTools;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Signer;
use App\Models\Property;
use App\Models\PropertyConditionDisclaimer;
use App\Models\RentOffer;
use App\Services\AgreementAddressService;
use App\Models\RentAgreement;
use App\Http\Requests\Frontend\TenantQuestionnaireRequest;
use App\Models\RentSignature;
use App\Models\Access\User\User;
use App\Models\TenantQuestionnaire;
use App\Services\EmailLogService;
use Session;
use App\Mail\Frontend\SaleAgreementLandlordMailing;
use Auth;
use Mail;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class ContractToolTenantController extends Controller
{

    private function _forgetPropertyOffer()
    {
        SESSION::forget('PROPERTY');
        SESSION::forget('OFFER');
    }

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
         
        // Used while sending the property id in email for adding new signer.
        $getProperty = RentOffer::select('property_id')->where('id', $offerSession['offer_id'])
                ->first();

        return view('frontend.contract_tools.rent.buyer.add_signers_contract_rent_tenant',
            compact('signers', 'tenantQuestionnaire','getProperty'));
    }

    public function saveAddSignersContractRentTenant(TenantQuestionnaireRequest $request)
    {
        $offerSession = Session::get('OFFER');
        $data         = $request->all();
        if ($request->id && TenantQuestionnaire::where('id', $request->id)->where('user_id',
                Auth::id())) {
            return $this->_updateTenantQue($data, $offerSession);
        }
        $tenantQuestionnaire                = new TenantQuestionnaire;
        $tenantQuestionnaire->user_id       = Auth::id();
        $tenantQuestionnaire->rent_offer_id = $offerSession['offer_id'];
        $tenantQuestionnaire->joint_cowners = $data['joint_cowners'];
        if ($data['joint_cowners'] && !empty($data['select-email'])) {
            $tenantQuestionnaire->partners = implode(',', $data['select-email']);
        }
        if ($tenantQuestionnaire->save()) {

            return redirect()->route('frontend.summaryKeyTermsForTenant');
        }
        return redirect()->back();
    }

    private function _updateTenantQue($data, $offerSession)
    {
        $tenantQuestionnaire['user_id']       = Auth::id();
        $tenantQuestionnaire['rent_offer_id'] = $offerSession['offer_id'];
        $tenantQuestionnaire['joint_cowners'] = $data['joint_cowners'];
        if ($data['joint_cowners'] == config('constant.inverse_common_yes_no.Yes')
            && isset($data['select-email']) && count($data['select-email']) > 0) {
            $tenantQuestionnaire['partners'] = implode(',',
                $data['select-email']);
        } else {
            $tenantQuestionnaire['partners'] = null;
        }
        if (TenantQuestionnaire::where('rent_offer_id',
                    $offerSession['offer_id'])
                ->where('user_id', Auth::id())
                ->update($tenantQuestionnaire)) {

            return redirect()->route('frontend.summaryKeyTermsForTenant');
        }
        return redirect()->back();
    }

    public function summaryKeyTermsForTenant()
    {
        $offerSession = Session::get('OFFER');
        $offer        = RentOffer::where('id', $offerSession['offer_id'])
                ->where('buyer_id', Auth::id())
                ->with(['property.propertyConditionDisclaimer' => function($propertyCondDis) {
                        $propertyCondDis->select('property_id',
                            'best_knowledge_explain', 'partb_details',
                            'partc_details');
                    }, 'tenantQuestionnaire', 'landlordQuestionnaire',
                    'landlord' => function($sellerQuery) {
                        $sellerQuery->with('user_profile', 'business_profile');
                    }, 'tenant' => function($buyerQuery) {
                        $buyerQuery->with('user_profile', 'business_profile');
                    }, 'rent_counter_offers' => function($query) {
                        $query->latest();
                    }, 'rentAgreement'])->first();
        return view('frontend.contract_tools.rent.buyer.summary_key_terms_for_tenant',
            compact('offer'));
    }

    public function thankYouForReviewSummaryKeyTerms(Request $request)
    {
        $this->validate($request, [
            'agree' => 'required',
        ]);
        $lead     = false;
        $property = Property::where('id', Session::get('PROPERTY'))->with('architechture')->first();
        if ($property->architechture->year_built < config('constant.year_built')) {
            $lead = true;
            return view('frontend.contract_tools.rent.buyer.thank_you_for_review_summary_key_terms',
                compact('lead'));
        }
        return view('frontend.contract_tools.rent.buyer.thank_you_for_review_summary_key_terms');
    }

    public function disclosuresRentContractToolReviewTenant($id = null)
    {
        if (empty(Session::get('PROPERTY'))) {
            return redirect()->route('frontend.sent.offers');
        }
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

    public function thankYouLeadBasedDisclosureForRentTenant()
    {
        return view('frontend.contract_tools.rent.tenant.thank-you-lead-based-disclosure-for-rent-tenant');
    }

    public function saveLeadBasedPaintHazardsTenant(Request $request)
    {
        $epa  = [1, 2];
        $this->validate($request,
            [
            'opportunity' => [
                'required',
                Rule::in($epa),
            ],
        ]);
        $data = $request->all();
        if (isset($data['epa']) && $data['epa']) {
            $input['epa'] = implode(',', $data['epa']);
        } else {
            $input['epa'] = null;
        }
        $input['opportunity'] = $data['opportunity'];
        if (RentOffer::where('id', Session::get('OFFER.offer_id'))->where('buyer_id',
                Auth::id())->update($input)) {
            Session::put('leadBased', true);

            return redirect()->route('frontend.thankYouLeadBasedDisclosureForRentTenant');
        }

        return redirect()->back();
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
        $offerArray           = Session::get('OFFER');
        $sender               = getFullName(Auth::user());
        $existedRentAgreement = RentAgreement::where('rent_offer_id',
                    $offerArray['offer_id'])
                ->with(['propertyContractUserAddresses' => function($query) {
                        $query->where('user_id', Auth::id());
                    }, 'offer.landlord', 'offer.tenant', 'offer.landlordQuestionnaire'])->first();
        if($existedRentAgreement){
            if (count($existedRentAgreement->propertyContractUserAddresses) > 0) {
    //            $this->_forgetPropertyOffer();
                return view('frontend.contract_tools.rent.buyer.thankyou_lease_agreement_tenant');
            }
            RentAgreement::where('rent_offer_id',$existedRentAgreement->rent_offer_id)->update(['tenant_contract_tool_status'=>'1']);
    //        $agreement                              = new RentAgreement;
    //        $agreement->rent_offer_id               = $offerArray['offer_id'];
    //        $agreement->tenant_contract_tool_status = 1;
    //        $agreement->save();

            $agreementAddress = new AgreementAddressService;
            $agreementAddress->saveAgreementAddress($existedRentAgreement, $type = "tenant");

            $to           = $existedRentAgreement->offer->landlord->email;
            $emailSubject = "Freezylist : Tenant Reviewd the Rent Agreement";
            $userName     = getFullName($existedRentAgreement->offer->landlord);
            $emailBody    = "Hello".$userName.", Tenant has reviewed property rent agreement. Thank You";
            $view         = "frontend.offer.tenant_rent_agreement_mail";
            $emailLinks   = $this->_generateEmailLink($existedRentAgreement);

            Mail::send(new SaleAgreementLandlordMailing($to, $userName, $sender,
                $emailSubject, $emailBody, $emailLinks['viewOfferLink'],
                $emailLinks['propertyLink'], $view));

            $saveLog = new EmailLogService();
            $saveLog->saveLog($existedRentAgreement->offer->property->id,
                $existedRentAgreement->offer->buyer_id,
                $existedRentAgreement->offer->owner_id, $emailSubject, $emailBody,
                config('constant.property_type.'.$existedRentAgreement->offer->property->property_type),
                url()->previous());                                                             //Save auto email logs.
    //        $this->_forgetPropertyOffer();
            return view('frontend.contract_tools.rent.buyer.thankyou_lease_agreement_tenant');
        }
        return redirect()->back()->withFlashMessage('Something went wrong, please try later.');
    }

    private function _generateEmailLink($rentAgreement)
    {
        $viewOfferLink = route('frontend.sent.view.offer',
            ['offer_id' => $rentAgreement->rent_offer_id,
            'type' => $rentAgreement->offer->property->property_type,
            'property_id' => $rentAgreement->offer->property->id,
            'owner_id' => $rentAgreement->offer->owner_id]);
        $propertyLink  = route('frontend.propertyDetails',
            $rentAgreement->offer->property->id);
        return ['propertyLink' => $propertyLink, 'viewOfferLink' => $viewOfferLink];
    }

    //sign documents
    public function sdThankyouForReviewSummaryKeyTermsTenant(Request $request)
    {
        $this->validate($request, [
            'agree' => 'required',
        ]);
        $lead     = false;
        $property = Property::where('id', Session::get('PROPERTY'))->with('architechture')->first();
        if ($property->architechture->year_built < config('constant.year_built')) {
            $lead = true;
            return view('frontend.contract_tools.rent.sign_documents.tenant.sd_thank_you_for_review_summary_key_terms_tenant',
                compact('lead'));
        }

        return view('frontend.contract_tools.rent.sign_documents.tenant.sd_thank_you_for_review_summary_key_terms_tenant');
    }

    public function sdSummaryKeyTermsForTenant(Request $request)
    {
        $offerSession = Session::get('OFFER');
        $offer        = RentOffer::where('id', $offerSession['offer_id'])
                ->with(['property.propertyConditionDisclaimer' => function($propertyCondDis) {
                        $propertyCondDis->select('property_id',
                            'best_knowledge_explain', 'partb_details',
                            'partc_details');
                    }, 'tenantQuestionnaire', 'landlordQuestionnaire',
                    'landlord' => function($sellerQuery) {
                        $sellerQuery->with('user_profile', 'business_profile');
                    }, 'tenant' => function($buyerQuery) {
                        $buyerQuery->with('user_profile', 'business_profile');
                    }, 'rent_counter_offers' => function($query) {
                        $query->latest();
                    }, 'rentAgreement'])->first();

        return view('frontend.contract_tools.rent.tenant.sd_summary_key_terms_for_tenant',
            compact('offer'));
    }

    private function _setPropertyOffer($offerArray, $propertyId = null)
    {
        Session::put('OFFER', $offerArray);
        Session::put('PROPERTY', $propertyId);
    }

    public function sdLeadBasedPaintHazardsDisclosureForRentByTenant()
    {
        $offerData = Session::get('OFFER');
        $offer = RentOffer::where('id', $offerData['offer_id'])
                    ->with(['property' => function($query) {
                            $query->select('id', 'lead_based',
                                'lead_based_report', 'user_id');
                        },'rentSignatures' => function($query) {
                            $query->where('signature_type',
                                config('constant.inverse_signature_type_rent.lead based'));
                        }])->first();
        return view('frontend.contract_tools.rent.sign_documents.tenant.sd_lead_based_paint_hazards_update_by_tenant',compact('offer'));
    }
    public function sdThankYouTenantNecessaryForms()
    {
        return view('frontend.contract_tools.rent.sign_documents.tenant.sd_thank_you_tenant_for_necessary_forms');
    }

    public function sdDisclosuresRentTenant($id = null)
    {
        if (empty(Session::get('PROPERTY')) || empty(Session::get('OFFER'))) {
            return redirect()->route('frontend.sent.offers');
        }

        $propertyData = Session::get('PROPERTY');
        $offerArray   = Session::get('OFFER');

        if (isset($propertyData) && $propertyData) {
            $property = Property::where('id', $propertyData)
                    ->with('architechture', 'disclosure')->first();
        }
        $diffInYears = null;
//        dump($property->toArray());
        if (isset($property)) {
            $now         = Carbon::now()->year;
            $from        = $property->architechture->year_built;
            $diffInYears = $now - $from;

            $offer = RentOffer::where('id', $offerArray['offer_id'])
                    ->with(['tenant.user_profile', 'tenant.business_profile', 'landlord.user_profile',
                        'landlord.business_profile', 'property', 'rentSignatures' => function($query) {
                            $query->where('signature_type',
                                config('constant.inverse_signature_type_rent.property disclaimer'));
                        }])->first();
            return view('frontend.contract_tools.rent.sign_documents.tenant.sd_disclosures_rent_tenant',
                compact('diffInYears', 'property', 'offer'));
        }
        return view('frontend.contract_tools.rent.sign_documents.tenant.sd_disclosures_rent_tenant');
    }

    public function sdThankYouTenantForPd()
    {
        return view('frontend.contract_tools.rent.sign_documents.tenant.sd_thank_you_tenant_for_pd');
    }

    public function sdLeaseAgreementByTenant()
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
                        }, 'rentAgreement', 'rentSignatures' => function($query) {
                            $query->where('signature_type',
                                config('constant.inverse_signature_type_rent.rent agreement'));
                        }])->first();
            return view('frontend.contract_tools.rent.sign_documents.tenant.sd_lease_agreement_by_tenant',
                compact('offer'));
        }
        return view('frontend.contract_tools.rent.sign_documents.tenant.sd_lease_agreement_by_tenant');
    }

    public function sdThankyouLeaseAgreementTenant()
    {
        $offerData = Session::get('OFFER');

        $offer = RentOffer::where('id', $offerData['offer_id'])->with(['property',
                'tenantQuestionnaire', 'landlord', 'rentSignatures'])->first();
        $sender = getFullName(Auth::user());
        if (!empty($offer->tenantQuestionnaire->partners)) {
            $completed   = $incompleted = 0;
            $partners    = explode(',', $offer->tenantQuestionnaire->partners);

            $count = 0;
            foreach ($partners as $partner) {

                $partnerProfile = getPartnerProfile($partner);
                $incomplete     = false;
                $signed         = false;
                foreach ($offer->rentSignatures as $signature) {
                    if ($signature->user_id == $partner &&
                        $signature->signature_type == config('constant.inverse_signature_type_rent.rent agreement')) {
                        $count++;
                        $signed = true;
                    }
                }

                if (($partnerProfile->user_profile || $partnerProfile->business_profile)
                    && !$signed) {
                    $to           = $partnerProfile->email;
                    $userName     = getFullName($partnerProfile);
                    $emailSubject = "Freezylist : Tenant completed the sign document process";
                    $emailBody    = "Hello ".$userName.', '.$sender." has signed property rent agreement. Please view and sign the documents. Thank You";
                    $view         = "frontend.offer.partner_contract_tool_rent_agreement_mail";
                    $emailLinks   = $this->_generatePartnersEmailLink($offer);
                    Mail::send(new SaleAgreementLandlordMailing($to, $userName,
                        $sender, $emailSubject, $emailBody,
                        $emailLinks['viewOfferLink'],
                        $emailLinks['propertyLink'], $view));
                } else {
                    if ($partnerProfile->roles->first()->name == config('constant.user_type.3')) {
                        $signupLink = route('frontend.userCreate').'?code='.$partnerProfile->confirmation_code.'&time='.$partnerProfile->created_at;
                    } else {
                        $signupLink = route('frontend.businessCreate').'?code='.$partnerProfile->confirmation_code.'&time='.$partnerProfile->created_at;
                    }
                    $to           = $partnerProfile->email;
                    $userName     = getFullName($partnerProfile);
                    $emailSubject = "Freezylist : Tenant completed the sign document process";
                    $emailBody    = "Hello ".$userName.', '.$sender." has signed property rent agreement. Please complete your signup process and proceed with sign document process. Thank You";
                    $view         = "frontend.offer.partner_contract_tool_rent_agreement_mail";
                    $emailLinks   = $this->_generatePartnersEmailLink($offer);
                    Mail::send(new SaleAgreementLandlordMailing($to, $userName,
                        $sender, $emailSubject, $emailBody,
                        $emailLinks['viewOfferLink'],
                        $emailLinks['propertyLink'], $view, $signupLink));
                }

                $saveLog = new EmailLogService();
                $saveLog->saveLog($offer->property->id, $offer->buyer_id,
                    $offer->owner_id, $emailSubject, $emailBody,
                    config('constant.property_type.'.$offer->property->property_type),
                    url()->previous());
                
                if ($count == count($partners)) {
                    RentOffer::where('id',$offer->id)->update(['tenant_signature'=>'1']);
                    //mail send to landlord.
                    $to           = $offer->landlord->email;
                    $userName     = getFullName($offer->landlord);
                    $emailSubject = "Freezylist : Tenant completed the sign document process";
                    $emailBody    = "Hello ".$userName.', '. $sender . "and their partners signed property rent agreement. Please view and sign the documents. Thank You";
                    $view         = "frontend.offer.tenant_completed_rent_agreement";
                    $emailLinks   = $this->_generatePartnersEmailLink($offer);

                    $viewOfferLink = route('frontend.recieved.view.offer',
                    ['offer_id' => $offer->id,
                    'type' => config('constant.property_type.'.$offer->property->property_type),
                    'property_id' => $offer->property->id,
                    'owner_id' => $offer->owner_id]);
                    $emailLinks['viewOfferLink'] = $viewOfferLink;

                    Mail::send(new SaleAgreementLandlordMailing($to, $userName,
                        $sender, $emailSubject, $emailBody,
                        $emailLinks['viewOfferLink'],
                        $emailLinks['propertyLink'], $view));

                    $saveLog = new EmailLogService();
                    $saveLog->saveLog($offer->property->id, $offer->buyer_id,
                        $offer->owner_id, $emailSubject, $emailBody,
                        config('constant.property_type.'.$offer->property->property_type),
                        url()->previous());
                }
            }
            return view('frontend.contract_tools.rent.sign_documents.tenant.sd_thankyou_lease_agreement_tenant');
        } else {
            RentOffer::where('id',$offer->id)->update(['tenant_signature'=>'1']);
            $to           = $offer->landlord->email;
            $userName     = getFullName($offer->landlord);
            $emailSubject = "Freezylist : Tenant completed the sign document process";
            $emailBody    = "Hello ".$userName.', '. $sender . "has signed property rent agreement. Thank You";
            $view         = "frontend.offer.tenant_completed_rent_agreement";
            $emailLinks   = $this->_generatePartnersEmailLink($offer);

            $viewOfferLink = route('frontend.recieved.view.offer',
            ['offer_id' => $offer->id,
            'type' => config('constant.property_type.'.$offer->property->property_type),
            'property_id' => $offer->property->id,
            'owner_id' => $offer->owner_id]);
            $emailLinks['viewOfferLink'] = $viewOfferLink;

            Mail::send(new SaleAgreementLandlordMailing($to, $userName,
                $sender, $emailSubject, $emailBody,
                $emailLinks['viewOfferLink'],
                $emailLinks['propertyLink'], $view));

            $saveLog = new EmailLogService();
            $saveLog->saveLog($offer->property->id, $offer->buyer_id,
                $offer->owner_id, $emailSubject, $emailBody,
                config('constant.property_type.'.$offer->property->property_type),
                url()->previous());
        }
//        $this->_forgetPropertyOffer();
        return view('frontend.contract_tools.rent.sign_documents.tenant.sd_thankyou_lease_agreement_tenant');
    }

    private function _generatePartnersEmailLink($offer)
    {
        $viewOfferLink = route('frontend.sent.view.offer',
            ['offer_id' => $offer->id,
            'type' => $offer->property->property_type,
            'property_id' => $offer->property->id,
            'owner_id' => $offer->owner_id]);
        $propertyLink  = route('frontend.propertyDetails', $offer->property->id);
        return ['propertyLink' => $propertyLink, 'viewOfferLink' => $viewOfferLink];
    }

    private function _savesignature($request, $offerArray, $type1,$ip, $signature,
                                    $type)
    {
//      ****************************************************
        $customArray1 = array();
        $cosellerArray = array();
        $cobuyerArray = array();
        $coseller = array();
        $cobuyer = array();
        $customArray2 = array();

        $offer = RentOffer::where('id', $offerArray['offer_id'])
                        ->whereHas('property', function($query) {
                            $query->where('property_type', config('constant.inverse_property_type.Rent'));
                        })->with(['property', 'landlordQuestionnaire', 'tenantQuestionnaire',
                ])->first();
        $existSignature = RentSignature::where('offer_id', '=', $offerArray['offer_id'])->where('user_id', '=', Auth::id())->first();
//        dd($existSignature);
        $buyersellerArray = array($offer->buyer_id, $offer->owner_id);
//       create array for buyer and seller
        foreach ($buyersellerArray as $val) {
            if ($val == $offer->owner_id) {
                $type = '2';
                $affix_status = '0';
                $signature_type = 7;
            } elseif ($val == $offer->buyer_id) {
                $type = '1';
                $affix_status = '1';
                $signature_type = $type1;
            }
            if (!empty($existSignature)) {
                $fullName = $existSignature->fullname;
                $getsignature = $existSignature->signature;
            } else {
                $user = User::where('id', $val)
                                ->with('user_profile')->first();
                $fullName = getFullName($user);
                $getsignature = $user->user_profile['electronic_signature'];
            }

            $customArray1[] = array('id' => (int) $val, 'signature' => $getsignature, 'full_name' => $fullName, 'type' => $type, 'affix_status' => $affix_status, 'signature_type' => $signature_type);
        }

        if ($offer->landlordQuestionnaire->joint_cowners == config('constant.joint_coowner.Yes') && !empty($offer->landlordQuestionnaire->partners)) {
            $coseller = explode(',', $offer->landlordQuestionnaire->partners);
        }
        if ($offer->tenantQuestionnaire->joint_cowners == config('constant.joint_coowner.Yes') && !empty($offer->tenantQuestionnaire->partners)) {

            $cobuyer = explode(',', $offer->tenantQuestionnaire->partners);
        }
        // create array for cobuyer and coseller
        $cobuyerseller = array_merge($coseller, $cobuyer);

        if (!empty($cobuyerseller)) {
            foreach ($cobuyerseller as $seller) {
                if (in_array($seller, $coseller)) {
                    $type = "4";
                    $affix_status = '0';
                    $signature_type = 7; //not exist in any type
                } elseif (in_array($seller, $cobuyer)) {
                    $type = "3";
                    $affix_status = '0';
                    $signature_type = 7;
                }
                if (!empty($existSignature)) {
                    $fullName = $existSignature->fullname;
                    $getsignature = $existSignature->signature;
                } else {
                    $user = User::where('id', $seller)
                                    ->with('user_profile')->first();
                    $fullName = getFullName($user);
                    $getsignature = $user->user_profile['electronic_signature'];
                }
                $customArray2[] = array('id' => (int) $seller, 'signature' => $getsignature, 'full_name' => $fullName, 'type' => $type, 'affix_status' => $affix_status, 'signature_type' => $signature_type);
            }
        }
        //combine buyer,seller,cobuyer,coseller for saving in users conditional table
        $customSignatureArray = array_merge($customArray1, $customArray2);

//        **************************************************************
         if (!empty($existSignature)) {
//            dd($existSignature);
            if ($existSignature->signature_type == 7) {

                $result = RentSignature::where('offer_id', '=', $offerArray['offer_id'])->where('user_id', '=', $existSignature->user_id)->where('signature_type', 7)->update(['affix_status' => 1, 'signature_type' => $type1]);
            } else {
                $customsignature = new RentSignature;
                $customsignature->offer_id = $existSignature->offer_id;
                $customsignature->user_id = Auth::id();
                $customsignature->type = $existSignature->type;
                $customsignature->fullname = $existSignature->fullname;
                $customsignature->signature = $existSignature->signature;
                $customsignature->signature_type = $type1;
                $customsignature->affix_status = 1;
                $customsignature->ip = $ip;
                $result = $customsignature->save();
            }
        } else {
            foreach ($customSignatureArray as $signatureArray) {
                $customsignature = new RentSignature;
                $customsignature->offer_id = $offerArray['offer_id'];
                $customsignature->user_id = $signatureArray['id'];
                $customsignature->type = $signatureArray['type'];
                $customsignature->fullname = $signatureArray['full_name'];
                $customsignature->signature = $signatureArray['signature'];
                $customsignature->signature_type = $signatureArray['signature_type'];
                $customsignature->affix_status = $signatureArray['affix_status'];
                $customsignature->ip = $ip;
                $result = $customsignature->save();
            }
        }
        if(!empty($result)){
            //get signature data corresponding 
            $getSignatureData = RentSignature::where('offer_id', '=', $offerArray['offer_id'])->where('user_id', '=', Auth::id())->where('signature_type', '=', $type1)->first();
            return response(['success' => true, 'signature' => $getSignatureData],
                200);
        }
        else{
               return response(['success' => false], 500);
        }
        
//        $signatureNew                 = new RentSignature;
//        $signatureNew->offer_id       = $offerArray['offer_id'];
//        $signatureNew->user_id        = Auth::id();
//        $signatureNew->signature_type = $type;
//        $signatureNew->ip             = $ip;
//        $signatureNew->signature      = $signature->user_profile->electronic_signature;
//
//        if ($signatureNew->save()) {
//
//            return response(['success' => true, 'signature' => $signatureNew],
//                200);
//        }
//
//        return response(['success' => false], 500);
    }

    public function disclaimerSignatureRent(Request $request)
    {
        $offerArray = Session::get('OFFER');
        $ip         = \Request::ip();
        $signature  = RentSignature::where('user_id', Auth::id())
            ->where('offer_id', $offerArray['offer_id'])
            ->where('signature_type',
                config('constant.inverse_signature_type_rent.property disclaimer'))
            ->first();
        if ($signature) {
            return response(['success' => true, 'signature' => $signature], 200);
        }
        $type      = config('constant.inverse_signature_type_rent.property disclaimer');
        $signature = User::where('id', Auth::id())->first();

        return $this->_savesignature($request, $offerArray,$type,$ip, $signature,
                $type);
    }

    public function saleAgreementSignatureRent(Request $request)
    {
        $offerArray = Session::get('OFFER');
        $ip         = \Request::ip();
        $signature  = RentSignature::where('user_id', Auth::id())
            ->where('offer_id', $offerArray['offer_id'])
            ->where('signature_type',
                config('constant.inverse_signature_type_rent.rent agreement'))
            ->first();
        if ($signature) {
            return response(['success' => true, 'signature' => $signature], 200);
        }
        $type      = config('constant.inverse_signature_type_rent.rent agreement');
        $signature = User::where('id', Auth::id())->first();

        return $this->_savesignature($request, $offerArray, $type,$ip, $signature,
                $type);
    }

    public function leadBasedSignatureRent(Request $request)
    {
        $offerArray = Session::get('OFFER');
        $ip         = \Request::ip();
        $signature  = RentSignature::where('user_id', Auth::id())
            ->where('offer_id', $offerArray['offer_id'])
            ->where('signature_type',
                config('constant.inverse_signature_type_rent.lead based'))
            ->first();
        if ($signature) {
            return response(['success' => true, 'signature' => $signature], 200);
        }
        $type      = config('constant.inverse_signature_type_rent.lead based');
        $signature = User::where('id', Auth::id())->first();

        return $this->_savesignature($request, $offerArray, $type,$ip, $signature,
                $type);
    }
    public function signOffersRentTenantPartner($id)
    {
        $tenantDetails = TenantQuestionnaire::where('id', $id)->whereHas('rentOffer')->with(['rentOffer' => function($query) {
                        $query->with(['property', 'rentAgreement', 'property_owner_user' => function($subquery) {
                                $subquery->with(['business_profile', 'user_profile']);
                            }, 'rent_counter_offers' => function($query) {
                                $query->latest();
                            }, 'rentSignatures' => function($signQuery) {
                                $signQuery->where('signature_type', config('constant.inverse_signature_type_rent.rent agreement'));
                            }, 'landlord' => function($landlordQuery) {
                                $landlordQuery->select('id', 'email')
                                        ->with(['user_profile', 'business_profile']);
                            }]);
                    }])->first();

        if (empty($tenantDetails)) {
            return redirect()->back()->withFlashDanger('Invalid Offer.');
        }
        $partners = explode(",", $tenantDetails->partners);
        $partners = array_filter($partners);
        if (!in_array(Auth::id(), $partners) && $tenantDetails->rentOffer->buyer_id != Auth::id()) {
            return redirect()->back()->withFlashDanger('You are not authorized to perform this action.');
        }

        $signButton = FALSE;
        $message = NULL;
        $downloadBtn = FALSE;
        //if main buyer has signed
        if ($tenantDetails->rentOffer->rentSignatures->contains('user_id', $tenantDetails->user_id)) {
            //if current logged in user has signed
            if ($tenantDetails->rentOffer->rentSignatures->contains('user_id', Auth::id())) {
                //if contract documents are ready
                if ($tenantDetails->rentOffer->tenant_signature == config('constant.offer_signature.true') && $tenantDetails->rentOffer->landlord_signature == config('constant.offer_signature.true')) {
                    $downloadBtn = TRUE;
                } else if ($tenantDetails->rentOffer->tenant_signature == config('constant.offer_signature.true') && $tenantDetails->rentOffer->landlord_signature == config('constant.offer_signature.false')) {
                    //if all buyers have signed but not seller or his partner
                    $message = "Please wait for property owner's to sign the documents. ";
                } else if ($tenantDetails->rentOffer->tenant_signature == config('constant.offer_signature.false')) {
                    //if current user has signed but not other co-partner of property
                    $message = "Please wait for your co-singer's to sign the documents. ";
                }
            } else {
                //if main buyer  signed but not  current user who is a co-buyer.
                $signButton = TRUE;
            }
        } else {
            $message = 'Please wait untill your partner to sign the documents.';
        }
        $offerArray = [
            'offer_id' => $tenantDetails->rentOffer->id,
            'type' => $tenantDetails->rentOffer->property->property_type
        ];

        $this->_forgetPropertyOffer();
        $this->_setPropertyOffer($offerArray, $tenantDetails->rentOffer->property_id);

        return view('frontend.contract_tools.rent.sign_documents.tenant.sign_offers_rent_tenant_partner', compact('signButton', 'message', 'downloadBtn'))->with(['offer' => $tenantDetails->rentOffer]);
    }
}