<?php

namespace App\Http\Controllers\Frontend\ContractTools;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Frontend\BuyerQuestionnaireRequest;
use App\Http\Requests\Frontend\QuestionsSellerPostClosingRequest;
use App\Http\Requests\Frontend\PropertyConditionDisclaimerRequest;
use App\Models\Signer;
use App\Models\SellerQuestionnaire;
use App\Models\LeadBasedPaintHazards;
use App\Models\Property;
use App\Models\PropertyConditionDisclaimer;
use App\Models\SaleOffer;
use App\Models\RentOffer;
use App\Models\UpdateSaleAgreementBysellerContract;
use App\Models\BuyerQuestionnaire;
use App\Models\QuestionSellerPostClosing;
use App\Models\Access\User\User;
use App\Models\Signature;
use App\Mail\Frontend\SaleAgreementLandlordMailing;
use App\Services\EmailLogService;
use Session;
use Auth;
use Mail;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class ContractToolBuyerController extends Controller
{

    public function questionSetForBuyer()
    {
        $signers = Signer::where('from_user_id', Auth::id())->with('invited_users')->get();

        $offerSession = Session::get('OFFER');

        $buyerQuestionnaire = BuyerQuestionnaire::where('offer_id', $offerSession['offer_id'])
                        ->where('user_id', Auth::id())->first();

        return view('frontend.contract_tools.sale.buyer.question_set_for_buyer', compact('signers', 'buyerQuestionnaire'));
    }

    public function storeQuestionSetForBuyer(BuyerQuestionnaireRequest $request, $id = NULL)
    {
        $offerArray = Session::get('OFFER');
        $data = $request->all();

        $buyerQuestion = BuyerQuestionnaire::where('offer_id', $offerArray['offer_id'])
                        ->where('user_id', Auth::id())->first();

        if (!empty($buyerQuestion)) {
            return $this->_updateQuestionSetForBuyer($data, $buyerQuestion->id);
        } elseif (empty($buyerQuestion) && $id != NULL) {
            return redirect()->back()->withFlashDanger('Invalid Offer.');
        }

        $buyerQuestionnaire = new BuyerQuestionnaire();

        $buyerQuestionnaire->offer_id = $offerArray['offer_id'];
        $buyerQuestionnaire->user_id = Auth::id();
        $buyerQuestionnaire->using_VA_or_FHA = $data['using_VA_or_FHA'];
        $buyerQuestionnaire->set_specific_date = $data['set_specific_date'];
        $buyerQuestionnaire->addendum = $data['addendum'];
        $buyerQuestionnaire->joint_cowners = $data['add_signer'];

        if ($data['addendum'] == config('constant.inverse_common_yes_no.Yes')) {
            $formattedDate = str_replace("/", "-", $data['close_date']);

            $buyerQuestionnaire->close_date = date('Y-m-d', strtotime($formattedDate));
        }
        if ($data['set_specific_date'] == config('constant.inverse_common_yes_no.Yes')) {
            $formattedDate = str_replace("/", "-", $data['date_of_expiry']);

            $buyerQuestionnaire->date_of_expiry = date('Y-m-d', strtotime($formattedDate));
        }

        if ($data['add_signer'] == config('constant.inverse_common_yes_no.Yes')) {
            if (isset($data['select-email']) && count($data['select-email']) > 1) {
                $emailIds = implode(",", $data['select-email']);
                $buyerQuestionnaire->partners = $emailIds;
            } else {
                $buyerQuestionnaire->partners = $data['select-email'][0];
            }
        }
        if ($buyerQuestionnaire->save()) {
            return redirect()->route('frontend.thankYouToBuyerForAnswer');
        }

        return redirect()->back()->withFlashDanger('Failed to update your answers. Please try again.');
    }

    private function _updateQuestionSetForBuyer($data, $id)
    {
        $buyerQuestionnaire['using_VA_or_FHA'] = $data['using_VA_or_FHA'];
        $buyerQuestionnaire['set_specific_date'] = $data['set_specific_date'];
        $buyerQuestionnaire['addendum'] = $data['addendum'];
        $buyerQuestionnaire['joint_cowners'] = $data['add_signer'];
        if ($data['addendum'] == config('constant.inverse_common_yes_no.Yes')) {
            $buyerQuestionnaire['close_date'] = $data['close_date'];
        }
        if ($data['set_specific_date'] == config('constant.inverse_common_yes_no.Yes')) {
            $buyerQuestionnaire['date_of_expiry'] = $data['date_of_expiry'];
        }

        if ($data['add_signer'] == config('constant.inverse_common_yes_no.Yes')) {
            if (isset($data['select-email']) && count($data['select-email']) > 1) {
                $emailIds = implode(",", $data['select-email']);
                $buyerQuestionnaire['partners'] = $emailIds;
            } else {
                $buyerQuestionnaire['partners'] = $data['select-email'][0];
            }
        }
        if (BuyerQuestionnaire::where('id', $id)->update($buyerQuestionnaire)) {
            
            return redirect()->route('frontend.thankYouToBuyerForAnswer');
        }

        return redirect()->back()->withFlashDanger('Failed to update your answers. Please try again.');
    }

    public function thankYouToBuyerForAnswer()
    {
        return view('frontend.contract_tools.sale.buyer.thank_you_to_buyer_for_answer');
    }

    public function summaryKeyTermsForBuyer()
    {
        $offerArray = Session::get('OFFER');

        if ($offerArray['type'] == config('constant.inverse_property_type.Sale')) {
            $offer = SaleOffer::where('id', $offerArray['offer_id'])
                            ->with(['property.architechture', 'property.propertyConditionDisclaimer' => function($propertyCondDis) {
                                    $propertyCondDis->select('property_id', 'best_knowledge_explain', 'partb_details', 'partc_details');
                                }, 'sellerQuestionnaire', 'seller' => function($sellerQuery) {
                                    $sellerQuery->with('user_profile', 'business_profile');
                                }, 'buyer' => function($buyerQuery) {
                                    $buyerQuery->with('user_profile', 'business_profile');
                                }, 'sale_counter_offers' => function($query) {
                                    $query->latest();
                                }, 'saleAgreement'])->first();
        }
        return view('frontend.contract_tools.sale.buyer.summary_key_terms_for_buyer', compact('offer'));
    }

    public function advisoryToBuyersAndSellers()
    {
        $offerArray = Session::get('OFFER');
        if ($offerArray['type'] == config('constant.inverse_property_type.Sale')) {
            $offer = SaleOffer::where('id', $offerArray['offer_id'])
                            ->with(['buyer.user_profile', 'buyer.business_profile', 'seller.user_profile',
                                'seller.business_profile', 'property'])->first();
        }
//        if ($offer->property->architechture->year_built < config('constant.year_built')) {
//            return view('frontend.contract_tools.lead_based_paint_hazards');
//        }
        return view('frontend.contract_tools.sale.buyer.advisory_to_buyers_and_sellers', compact('offer'));
    }

    public function advisoryToBuyersAndSellersThankYouBuyer()
    {
        return view('frontend.contract_tools.sale.buyer.advisory_to_buyers_and_sellers_thank_you_buyer');
    }

    public function vaThankYouForBuyer()
    {
        $propertyId = Session::get('PROPERTY');
        $property = Property::where('id', $propertyId)->with('architechture')->first();
        if ($property->architechture['year_built'] < config('constant.year_built')) {
            return redirect()->route('frontend.thankYouLeadBasedBuyer');
        }

        return redirect()->route('frontend.checkVaFhaBuyer');
    }
    public function checkVaFhaBuyer()
    {
        $offerData = Session::get('OFFER');
        $buyerQues = BuyerQuestionnaire::where('offer_id', $offerData['offer_id'])->first();
        if ($buyerQues->using_VA_or_FHA == 1 ) {
            return view('frontend.contract_tools.sale.buyer.thankyou_pd_buyer');
        }
        return redirect()->route('frontend.checkPostClosing');
    }
    public function thankYouLeadBasedBuyer()
    {
        return view('frontend.contract_tools.thank_you_lead_based_buyer');
    }

    public function checkPostClosing()
    {
        $offerData = Session::get('OFFER');
        $postClosingQuestion = QuestionSellerPostClosing::where('offer_id', $offerData['offer_id'])->first();
        if($postClosingQuestion){
            return view('frontend.contract_tools.sale.buyer.va_fha_thank_you_for_buyer');
        }
        return view('frontend.contract_tools.sale.buyer.va_thank_you_for_buyer');
    }
    public function leadBasedPaintHazardsBuyer($id = null)
    {
        $offerData = Session::get('OFFER');
        if ($id && Property::where('id', $id)->where('user_id', Auth::id())->where('property_type', 1)) {
            $property = true;
            $offer = Property::where('id', $id)
                    ->select('id', 'lead_based', 'lead_based_report', 'user_id')
                    ->first();
            return view('frontend.contract_tools.lead_based_paint_hazards_buyer', compact('offer', 'property'));
        } elseif (Session::get('PROPERTY') && Property::where('id', Session::get('PROPERTY'))
                        ->where('user_id', Auth::id())
                        ->where('property_type', 2)) {
            $offer = SaleOffer::where('id', $offerData['offer_id'])
                            ->with(['property' => function($query) {
                                    $query->select('id', 'lead_based', 'lead_based_report', 'user_id');
                                }])->first();
            return view('frontend.contract_tools.lead_based_paint_hazards_buyer', compact('offer'));
        }
        return redirect()->back()->with(['flash_danger' => 'Something went wrong']);
    }
    public function saveLeadBasedPaintHazardsBuyer(Request $request)
    {
        $epa = [1, 2];
        $this->validate($request, [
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
        if (SaleOffer::where('id', Session::get('OFFER.offer_id'))->where('sender_id', Auth::id())->update($input)) {
            Session::put('leadBased', true);

            return redirect()->route('frontend.thankyouPdBuyer');
        }
        return redirect()->back();
    }

    public function postClosingOccupancyAgreementByBuyer()
    {
        $offerData = Session::get('OFFER');
        $savedQuestionSellerPostClosing = QuestionSellerPostClosing::where('offer_id', $offerData['offer_id'])
                        ->with('saleOffer')->first();

        $sellerQuestionnaire = SellerQuestionnaire::where('offer_id', $offerData['offer_id'])
                        ->with(['saleOffer.seller.user_profile', 'saleOffer.seller.business_profile',
                            'saleOffer.buyer.user_profile', 'saleOffer.buyer.business_profile',
                            'saleOffer.property'])->first();
        $currentDate = date('Y-m-d');
        $days = null;
        $currentMortgage = null;
        if ($sellerQuestionnaire) {
            $days = (strtotime($sellerQuestionnaire->property_vacant_date) - strtotime($currentDate)) / (60 * 60 * 24);
            $days = $days - 30;
        }
        if ($savedQuestionSellerPostClosing) {
            $currentMortgage = $savedQuestionSellerPostClosing->current_mortgage / 30;
        }
        return view('frontend.contract_tools.sale.buyer.post_closing_occupancy_agreement_by_buyer', compact('savedQuestionSellerPostClosing', 'sellerQuestionnaire', 'days', 'currentMortgage'));
    }

    public function postClosingThankyouByBuyer()
    {
        return view('frontend.contract_tools.sale.buyer.post_closing_thankyou_by_buyer');
    }

    public function updateSaleAgreementBybuyer()
    {
        Session::forget('leadBased');
        $offerArray = Session::get('OFFER');

        if ($offerArray['type'] == config('constant.inverse_property_type.Sale')) {
            $offer = SaleOffer::where('id', $offerArray['offer_id'])
                            ->with(['property.propertyConditionDisclaimer' => function($propertyCondDis) {
                                    $propertyCondDis->select('property_id', 'best_knowledge_explain', 'partb_details', 'partc_details');
                                }, 'sellerQuestionnaire', 'buyerQuestionnaire', 'seller' => function($sellerQuery) {
                                    $sellerQuery->with('user_profile', 'business_profile');
                                }, 'buyer' => function($buyerQuery) {
                                    $buyerQuery->with('user_profile', 'business_profile');
                                }, 'sale_counter_offers' => function($query) {
                                    $query->latest();
                                }, 'saleAgreement'])->first();
            return view('frontend.contract_tools.sale.buyer.update_sale_agreement_by_buyer', compact('offer'));
        }
        return redirect()->back();
    }

    public function purchaseAgreementByBuyer()
    {
        return view('frontend.contract_tools.sale.buyer.va_thank_you_for_buyer');
    }

    public function thankyouPurchaseAgreementByBuyer()
    {
        $input['buyer_contract_tool_status'] = 1;
        UpdateSaleAgreementBysellerContract::where('offer_id', Session::get('OFFER.offer_id'))->update($input);


        $offerArray = Session::get('OFFER');
        $offer = SaleOffer::where('id', $offerArray['offer_id'])->first();

        $to = $offer->seller->email;
        $emailSubject = "Freezylist : Submitted the Sale Agreement by buyer";
        $userName = getFullName($offer->seller);
        $sender = getFullName($offer->buyer);
        $emailBody = "Hello" . $userName . ", " . $sender . " submitted the sale agreement. Contracts are completed and ready to sign.";
        $view = "frontend.offer.buyer_sale_agreement_mail";
        $emailLinks = $this->_generateEmailLink($offer);

        Mail::send(new SaleAgreementLandlordMailing($to, $userName, $sender, $emailSubject, $emailBody, $emailLinks['viewOfferLink'], $emailLinks['propertyLink'], $view));

        $saveLog = new EmailLogService();
        $saveLog->saveLog($offer->property->id, $offer->sender_id, $offer->owner_id, $emailSubject, $emailBody, config('constant.property_type.' . $offer->property->property_type), url()->previous());

        return view('frontend.contract_tools.sale.buyer.thankyou_purchase_agreement_by_buyer');
    }

    private function _generateEmailLink($offer)
    {
        $viewOfferLink = route('frontend.sent.view.offer', ['offer_id' => $offer->id,
            'type' => $offer->property->property_type,
            'property_id' => $offer->property->id,
            'owner_id' => $offer->owner_id]);
        $propertyLink = route('frontend.propertyDetails', $offer->property->id);
        return ['propertyLink' => $propertyLink, 'viewOfferLink' => $viewOfferLink];
    }

    public function disclosureByBuyerUpdate($id = null)
    {
        $propertyData = Session::get('PROPERTY');

        if (!$propertyData && !$id) {
            return redirect()->route('frontend.sent.offers');
        }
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
            $now = Carbon::now()->year;
            $from = $property->architechture->year_built;
            $diffInYears = $now - $from;

            return view('frontend.contract_tools.sale.buyer.disclosure_by_buyer_update', compact('diffInYears', 'property'));
        }
        return view('frontend.contract_tools.sale.buyer.disclosure_by_buyer_update');
    }

    public function thankyouPdBuyer()
    {
        $offerData = Session::get('OFFER');
        $buyerQuestionnaire = BuyerQuestionnaire::where('offer_id', $offerData['offer_id'])->first();
        if($buyerQuestionnaire->using_VA_or_FHA == 1){
            return view('frontend.contract_tools.sale.buyer.thankyou_pd_buyer');
        }
        if(QuestionSellerPostClosing::where('offer_id', $offerData['offer_id'])->exists()){
            return view('frontend.contract_tools.sale.buyer.va_fha_thank_you_for_buyer');
        }
        return view('frontend.contract_tools.sale.buyer.va_thank_you_for_buyer');
    }


    public function vaFhaloanAddendumByBuyer()
    {
        $offerArray = Session::get('OFFER');

        if ($offerArray['type'] == config('constant.inverse_property_type.Sale')) {
            $offer = SaleOffer::where('id', $offerArray['offer_id'])
                            ->with(['buyer', 'seller', 'buyerQuestionnaire',
                                'property', 'signatures' => function($query) use($offerArray) {
                                    $query->where('offer_id', $offerArray['offer_id'])
                                    ->where('signature_type', config('constant.inverse_signature_type.VA FHA loan addendum'));
                                }])->first();
        }

        return view('frontend.contract_tools.sale.buyer.VA_FHA_loan_addendum_by_buyer', compact('offer'));
    }

    public function sdThankYouBuyerNecessaryForms()
    {
        $offerData = Session::get('OFFER');
        $buyerQues = BuyerQuestionnaire::where('offer_id', $offerData['offer_id'])->first();
        if ($buyerQues->using_VA_or_FHA == 1 ) {
            return view('frontend.contract_tools.sale.sign_documents.sd_thank_you_buyer_necessary_forms');
        }

        return redirect()->route('frontend.sdCheckSignaturePostClosingBuyer');
    }
    public function sdCheckSignaturePostClosingBuyer()
    {
        Session::forget('lead');
        $offerData = Session::get('OFFER');
        $postClosingQuestion = QuestionSellerPostClosing::where('offer_id', $offerData['offer_id'])->first();
        if($postClosingQuestion){
            return view('frontend.contract_tools.sale.sign_documents.sd_va_fha_thank_you_for_buyer');
        }
        return view('frontend.contract_tools.sale.sign_documents.sd_post_closing_thankyou_by_buyer');
    }

    public function sdVaFhaloanAddendumByBuyer()
    {
        $offerArray = Session::get('OFFER');

        if ($offerArray['type'] == config('constant.inverse_property_type.Sale')) {
            $offer = SaleOffer::where('id', $offerArray['offer_id'])
                            ->with(['buyer', 'seller', 'buyerQuestionnaire',
                                'property', 'signatures' => function($query) use($offerArray) {
                                    $query->where('offer_id', $offerArray['offer_id'])->where('signature_type', config('constant.inverse_signature_type.VA FHA loan addendum'));
                                }])->first();
        }
        if ($offer->buyerQuestionnaire->using_VA_or_FHA == 1) {
            return view('frontend.contract_tools.sale.sign_documents.sd_VA_FHA_loan_addendum_by_buyer', compact('offer'));
        }
        return redirect()->route('frontend.sdPostClosingThankyouBySeller');
    }

    public function thankYouBuyerNecessaryForms()
    {
        return view('frontend.contract_tools.sale.buyer.thank_you_buyer_necessary_forms');
    }

    public function sdThankyouPdBuyer()
    {
        $offerData = Session::get('OFFER');
        $buyerQuestionnaire = BuyerQuestionnaire::where('offer_id', $offerData['offer_id'])->first();
        if($buyerQuestionnaire->using_VA_or_FHA == 1){
            return view('frontend.contract_tools.sale.buyer.thankyou_pd_buyer');
        }
        if(QuestionSellerPostClosing::where('offer_id', $offerData['offer_id'])->exists()){
            return view('frontend.contract_tools.sale.sign_documents.sd_va_fha_thank_you_for_buyer');
        }
        return view('frontend.contract_tools.sale.sign_documents.sd_va_thank_you_for_buyer');
    }

    public function thankYouAcceptOffer()
    {
        return view('frontend.contract_tools.sale.buyer.thank_you_accept_offer');
    }

    // Sign Documents
    public function sdSaleAgreementReviewByBuyer()
    {
        $offerData = Session::get('OFFER');

        if(QuestionSellerPostClosing::where('offer_id', $offerData['offer_id'])->exists()){
            return view('frontend.contract_tools.sale.sign_documents.sd_va_fha_thank_you_for_buyer');
        }
        
        return view('frontend.contract_tools.sale.sign_documents.sd_va_thank_you_for_buyer');
    }

    public function sdThankYouBuyerForPd()
    {
        $offerData = Session::get('OFFER');
        $property = Property::where('id', Session::get('PROPERTY'))->with('architechture')->first();
        if ($property->architechture['year_built'] < config('constant.year_built') ) {
            return view('frontend.contract_tools.sale.sign_documents.sd-thank_you_buyer_for_pd', compact('property'));
        }

        return redirect()->route('frontend.sdCheckVaFha');

//            return view('frontend.contract_tools.sale.sign_documents.sd-thank_you_buyer_for_pd', compact('property'));
    }
    public function sdCheckVaFha(){
        $offerData = Session::get('OFFER');
        $buyerQues = BuyerQuestionnaire::where('offer_id', $offerData['offer_id'])->first();
        if ($buyerQues->using_VA_or_FHA == 1 ) {
            return view('frontend.contract_tools.sale.sign_documents.sd_thank_you_buyer_necessary_forms');
        }

        return redirect()->route('frontend.sdCheckSignaturePostClosingBuyer');
    }

    public function sdPostClosingOccupancyAgreementByBuyer()
    {
        $offerData = Session::get('OFFER');
        $offer = SaleOffer::where('id', $offerData['offer_id'])
                        ->with(['property' => function($query) {
                                $query->select('id', 'lead_based', 'lead_based_report', 'user_id');
                            }, 'signatures' => function($query) use($offerData) {
                                $query->where('offer_id', $offerData['offer_id'])
                                ->where('signature_type', config('constant.inverse_signature_type.post closing occupancy agreement'));
                            }])->first();
        $savedQuestionSellerPostClosing = QuestionSellerPostClosing::where('offer_id', $offerData['offer_id'])
                        ->with('saleOffer')->first();
        $sellerQuestionnaire = SellerQuestionnaire::where('offer_id', $offerData['offer_id'])
                        ->with(['saleOffer.seller.user_profile', 'saleOffer.seller.business_profile',
                            'saleOffer.buyer.user_profile', 'saleOffer.buyer.business_profile',
                            'saleOffer.property'])->first();
        $currentDate = date('Y-m-d');
        $days = $currentMortgage = null;
        if ($sellerQuestionnaire) {
            $days = (strtotime($sellerQuestionnaire->property_vacant_date) - strtotime($currentDate)) / (60 * 60 * 24);
            $days = $days - 30;
        }
        if ($savedQuestionSellerPostClosing) {
            $currentMortgage = $savedQuestionSellerPostClosing->current_mortgage / 30;
        }
        return view('frontend.contract_tools.sale.sign_documents.sd_post_closing_occupancy_agreement_by_buyer', compact('savedQuestionSellerPostClosing', 'sellerQuestionnaire', 'days', 'currentMortgage', 'offer'));
    }

    public function sdLeadBasedPaintHazardsUpdateByBuyer()
    {
        $offerData = Session::get('OFFER');
        $offer = SaleOffer::where('id', $offerData['offer_id'])
                        ->with(['property' => function($query) {
                                $query->select('id', 'lead_based', 'lead_based_report', 'user_id');
                            }, 'signatures' => function($query) use($offerData) {
                                $query->where('offer_id', $offerData['offer_id'])
                                ->where('signature_type', config('constant.inverse_signature_type.lead based'));
                            }])->first();
        return view('frontend.contract_tools.sale.sign_documents.sd_lead_based_paint_hazards_update_by_buyer', compact('offer'));
    }

    public function sdPostClosingThankyouByBuyer()
    {
        return view('frontend.contract_tools.sale.sign_documents.sd_post_closing_thankyou_by_buyer');
    }

    public function sdThankyouPurchaseAgreementByBuyer()
    {
        $offerData = Session::get('OFFER');

        $offer = SaleOffer::where('id', $offerData['offer_id'])->with(['property',
                    'sellerQuestionnaire', 'buyerQuestionnaire', 'seller', 'buyer', 'signatures'])->first();
        $sender = getFullName(Auth::user());
        if (!empty($offer->buyerQuestionnaire->partners)) {
//            $completed   = $incompleted = 0;
            $partners = explode(',', $offer->buyerQuestionnaire->partners);

            $count = 0;
            foreach ($partners as $partner) {
                $partnerProfile = getPartnerProfile($partner);
//                $incomplete     = false;
                $signed = false;
                foreach ($offer->signatures as $signature) {
                    if ($signature->user_id == $partner &&
                            $signature->signature_type == config('constant.inverse_signature_type.sale agreement')) {
                        $count++;
                        $signed = true;
                    }
                }

                if (($partnerProfile->user_profile || $partnerProfile->business_profile) && !$signed) {
                    $to = $partnerProfile->email;
                    $userName = getFullName($partnerProfile);
                    $emailSubject = "Freezylist : Buyer completed the sign document process";
                    $emailBody = "Hello " . $userName . ', ' . $sender . " has signed property sale agreement. Please view and sign the documents. Thank You";
                    $view = "frontend.offer.partner_contract_tool_sale_agreement_mail";
                    $emailLinks = $this->_generatePartnersEmailLink($offer);
                    Mail::send(new SaleAgreementLandlordMailing($to, $userName, $sender, $emailSubject, $emailBody, $emailLinks['viewOfferLink'], $emailLinks['propertyLink'], $view));
                } else {
                    if ($partnerProfile->roles->first()->name == config('constant.user_type.3')) {
                        $signupLink = route('frontend.userCreate') . '?code=' . $partnerProfile->confirmation_code . '&time=' . $partnerProfile->created_at;
                    } else {
                        $signupLink = route('frontend.businessCreate') . '?code=' . $partnerProfile->confirmation_code . '&time=' . $partnerProfile->created_at;
                    }
                    $to = $partnerProfile->email;
                    $userName = getFullName($partnerProfile);
                    $emailSubject = "Freezylist : Buyer completed the sign document process";
                    $emailBody = "Hello " . $userName . ', ' . $sender . " has signed property sale agreement. Please complete your signup process and proceed with sign document process. Thank You";
                    $view = "frontend.offer.partner_contract_tool_sale_agreement_mail";
                    $emailLinks = $this->_generatePartnersEmailLink($offer);
                    Mail::send(new SaleAgreementLandlordMailing($to, $userName, $sender, $emailSubject, $emailBody, $emailLinks['viewOfferLink'], $emailLinks['propertyLink'], $view, $signupLink));
                }

                $saveLog = new EmailLogService();
                $saveLog->saveLog($offer->property->id, $offer->sender_id, $offer->owner_id, $emailSubject, $emailBody, config('constant.property_type.' . $offer->property->property_type), url()->previous());

                if ($count == count($partners)) {
                    //mail send to landlord.
                    $to = $offer->seller->email;
                    $userName = getFullName($offer->seller);
                    $emailSubject = "Freezylist : Buyer's completed the sign document process";
                    $emailBody = "Hello " . $userName . ', ' . $sender . " and their partner signed property sale agreement. Thank You";
                    $view = "frontend.offer.buyer_completed_sale_agreement";
                    $emailLinks = $this->_generatePartnersEmailLink($offer);

                    $viewOfferLink = route('frontend.recieved.view.offer', ['offer_id' => $offer->id,
                        'type' => config('constant.property_type.' . $offer->property->property_type),
                        'property_id' => $offer->property->id,
                        'owner_id' => $offer->owner_id]);
                    $emailLinks['viewOfferLink'] = $viewOfferLink;
                    $partner=true;
                    Mail::send(new SaleAgreementLandlordMailing($to, $userName, $sender, $emailSubject, $emailBody, $emailLinks['viewOfferLink'], $emailLinks['propertyLink'], $view,$partner));

                    $saveLog = new EmailLogService();
                    $saveLog->saveLog($offer->property->id, $offer->sender_id, $offer->owner_id, $emailSubject, $emailBody, config('constant.property_type.' . $offer->property->property_type), url()->previous());
                }
            }
            return view('frontend.contract_tools.sale.sign_documents.sd-thankyou_purchase_agreement_by_buyer');
        } else {
            // mail to tenant for sign
            $to = $offer->seller->email;
            $userName = getFullName($offer->seller);
            $emailSubject = "Freezylist : Buyer completed the sign document process";
            $emailBody = "Hello " . $userName . ', ' . $sender . " has signed property sale agreement. Thank You";
            $view = "frontend.offer.buyer_completed_sale_agreement";
            $emailLinks = $this->_generateEmailLink($offer);

            Mail::send(new SaleAgreementLandlordMailing($to, $userName, $sender, $emailSubject, $emailBody, $emailLinks['viewOfferLink'], $emailLinks['propertyLink'], $view));

            $saveLog = new EmailLogService();
            $saveLog->saveLog($offer->property->id, $offer->sender_id, $offer->owner_id, $emailSubject, $emailBody, config('constant.property_type.' . $offer->property->property_type), url()->previous());
        }

        return view('frontend.contract_tools.sale.sign_documents.sd-thankyou_purchase_agreement_by_buyer');
    }

    private function _generatePartnersEmailLink($offer)
    {
        $viewOfferLink = route('frontend.sent.view.offer', ['offer_id' => $offer->id,
            'type' => $offer->property->property_type,
            'property_id' => $offer->property->id,
            'owner_id' => $offer->owner_id]);
        $propertyLink = route('frontend.propertyDetails', $offer->property->id);
        return ['propertyLink' => $propertyLink, 'viewOfferLink' => $viewOfferLink];
    }

    public function sdUpdateSaleAgreementBuyer()
    {
        $offerArray = Session::get('OFFER');
        $offer = null;
        if ($offerArray['type'] == config('constant.inverse_property_type.Sale')) {
            $offer = SaleOffer::where('id', $offerArray['offer_id'])
                            ->with(['property.propertyConditionDisclaimer' => function($propertyCondDis) {
                                    $propertyCondDis->select('property_id', 'best_knowledge_explain', 'partb_details', 'partc_details');
                                }, 'sellerQuestionnaire', 'seller' => function($sellerQuery) {
                                    $sellerQuery->with('user_profile', 'business_profile');
                                }, 'buyerQuestionnaire', 'buyer' => function($buyerQuery) {
                                    $buyerQuery->with('user_profile', 'business_profile');
                                }, 'buyer' => function($buyerQuery) {
                                    $buyerQuery->with('user_profile', 'business_profile');
                                }, 'sale_counter_offers' => function($query) {
                                    $query->latest();
                                }, 'saleAgreement', 'signatures' => function($query) use($offerArray) {
                                    $query->where('offer_id', $offerArray['offer_id'])
                                    ->where('signature_type', config('constant.inverse_signature_type.sale agreement'));
                                }])->first();
        }
//        dd($offer->toArray());
        return view('frontend.contract_tools.sale.sign_documents.sd-update_sale_agreement_by_buyer', compact('offer'));
    }

    public function sdAdvisoryToBuyersAndSellers()
    {
        $offerArray = Session::get('OFFER');
        Session::forget('lead');
        if ($offerArray['type'] == config('constant.inverse_property_type.Sale')) {
            $offer = SaleOffer::where('id', $offerArray['offer_id'])
                            ->with(['buyer.user_profile', 'buyer.business_profile', 'seller.user_profile',
                                'seller.business_profile', 'property', 'signatures' => function($query) use($offerArray) {
                                    $query->where('offer_id', $offerArray['offer_id'])->where('signature_type', config('constant.inverse_signature_type.advisory to buyers and sellers'));
                                }])->first();
//                                echo'<pre>';print_R($offer);die;
            if (!empty($offer)) {
                return view('frontend.contract_tools.sale.sign_documents.sd_advisory_to_buyers_and_sellers', compact('offer'));
            }
        }
        return redirect()->back()->withFlashDanger('Invalid Offer.');
    }

    public function sdVaFhaThankYouForBuyer()
    {
        return view('frontend.contract_tools.sale.sign_documents.sd_va_fha_thank_you_for_buyer');
    }

    public function sdAdvisoryToBuyersAndSellersThankYouBuyer()
    {
        $propertyData = Session::get('PROPERTY');
        $property = Property::where('id', $propertyData)
                ->where('user_id', Auth::id())
                ->with('architechture')
                ->first();
//            dd($property->architechture->year_built);
//        if ($property->architechture->year_built < config('constant.year_built')) {
//            return redirect()->route('frontend.thankYouLeadBased');
//        }
        return view('frontend.contract_tools.sale.sign_documents.sd_advisory_to_buyers_and_sellers_thank_you_buyer');
    }

    public function sdDisclosureByBuyerUpdate($id = null)
    {
        if (Session::get('PROPERTY') && Session::get('OFFER')) {

            $propertyData = Session::get('PROPERTY');
            $offerArray = Session::get('OFFER');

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
                $now = Carbon::now()->year;
                $from = $property->architechture->year_built;
                $diffInYears = $now - $from;

                $offer = null;
                if (!empty($offerArray)) {
                    $offer = SaleOffer::where('id', $offerArray['offer_id'])
                                    ->with(['buyer.user_profile', 'buyer.business_profile',
                                        'seller.user_profile',
                                        'seller.business_profile', 'property', 'signatures' => function($query) use($offerArray) {
                                            $query->where('offer_id', $offerArray['offer_id'])
                                            ->where('signature_type', config('constant.inverse_signature_type.property disclaimer'));
                                        }])->first();
                }
                return view('frontend.contract_tools.sale.sign_documents.sd_disclosure_by_buyer_update', compact('diffInYears', 'property', 'offer'));
            }

            return view('frontend.contract_tools.sale.sign_documents.sd_disclosure_by_buyer_update');
        }
        return redirect()->route('frontend.sent.offers');
    }

    public function sdSummaryKeyTermsForBuyer()
    {
        $offerArray = Session::get('OFFER');

        if ($offerArray['type'] == config('constant.inverse_property_type.Sale')) {
            $offer = SaleOffer::where('id', $offerArray['offer_id'])
                            ->with(['property.architechture', 'property.propertyConditionDisclaimer' => function($propertyCondDis) {
                                    $propertyCondDis->select('property_id', 'best_knowledge_explain', 'partb_details', 'partc_details');
                                }, 'sellerQuestionnaire', 'seller' => function($sellerQuery) {
                                    $sellerQuery->with('user_profile', 'business_profile');
                                }, 'buyer' => function($buyerQuery) {
                                    $buyerQuery->with('user_profile', 'business_profile');
                                }, 'sale_counter_offers' => function($query) {
                                    $query->latest();
                                }, 'saleAgreement'])->first();
        }

        return view('frontend.contract_tools.sale.sign_documents.sd_summary_key_terms_for_buyer', compact('offer'));
    }

    public function signOffersSaleBuyerPartner($id)
    {
        $buyerDetails = BuyerQuestionnaire::where('id', $id)->whereHas('saleOffer')->with(['saleOffer' => function($query) {
                        $query->with(['property', 'saleAgreement', 'property_owner_user' => function($subquery) {
                                $subquery->with(['business_profile', 'user_profile']);
                            }, 'sale_counter_offers' => function($query) {
                                $query->latest();
                            }, 'signatures' => function($signQuery) {
                                $signQuery->where('signature_type', config('constant.inverse_signature_type.sale agreement'));
                            }, 'seller' => function($sellerQuery) {
                                $sellerQuery->select('id', 'email')
                                        ->with(['user_profile', 'business_profile']);
                            }]);
                    }])->first();

        if (empty($buyerDetails)) {
            return redirect()->back()->withFlashDanger('Invalid Offer.');
        }
        $partners = explode(",", $buyerDetails->partners);
        $partners = array_filter($partners);
        if (!in_array(Auth::id(), $partners) && $buyerDetails->saleOffer->sender_id != Auth::id()) {
            return redirect()->back()->withFlashDanger('Unauthorized.');
        }

        $signButton = FALSE;
        $message = NULL;
        $downloadBtn = FALSE;
        //if main buyer has signed
        if ($buyerDetails->saleOffer->signatures->contains('user_id', $buyerDetails->user_id)) {
            //if current logged in user has signed
            if ($buyerDetails->saleOffer->signatures->contains('user_id', Auth::id())) {
                //if contract documents are ready
                if ($buyerDetails->saleOffer->buyer_signature == config('constant.offer_signature.true') && $buyerDetails->saleOffer->seller_signature == config('constant.offer_signature.true')) {
                    $downloadBtn = TRUE;
                } else if ($buyerDetails->saleOffer->buyer_signature == config('constant.offer_signature.true') && $buyerDetails->saleOffer->seller_signature == config('constant.offer_signature.false')) {
                    //if all buyers have signed but not seller or his partner
                    $message = "Please wait for property owner's to sign the documents. ";
                } else if ($buyerDetails->saleOffer->buyer_signature == config('constant.offer_signature.false')) {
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
            'offer_id' => $buyerDetails->saleOffer->id,
            'type' => $buyerDetails->saleOffer->property->property_type
        ];

        $this->_forgetPropertyOffer();
        $this->_setPropertyOffer($offerArray, $buyerDetails->saleOffer->property_id);

        return view('frontend.contract_tools.sale.sign_documents.sign_offers_sale_buyer_partner', compact('signButton', 'message', 'downloadBtn'))->with(['offer' => $buyerDetails->saleOffer]);
    }

    public function saleAgreementSignatureSeller(Request $request)
    {
        $offerArray = Session::get('OFFER');
        $ip = \Request::ip();
        $signature = Signature::where('user_id', Auth::id())
                ->where('offer_id', $offerArray['offer_id'])
                ->where('signature_type', config('constant.inverse_signature_type.sale agreement'))
                ->first();
        if ($signature) {
            return response(['success' => true, 'signature' => $signature], 200);
        }
        $type = config('constant.inverse_signature_type.sale agreement');

        $signatureNew = new Signature;
        $signatureNew->offer_id = $offerArray['offer_id'];
        $signatureNew->user_id = Auth::id();
        $signatureNew->signature_type = $type;
        $signatureNew->ip = $ip;
        $signatureNew->signature = Auth::user()->user_profile->electronic_signature;

        if ($signatureNew->save()) {
            $offer = SaleOffer::where('id', $offerArray['offer_id'])
                            ->where('seller_signature', config('constant.offer_signature.false'))
                            ->whereHas('property', function($query) {
                                $query->where('property_type', config('constant.inverse_property_type.Sale'));
                            })->with(['sellerQuestionnaire' => function($sellerQuestionnaireQuery) {
                            $sellerQuestionnaireQuery->select('id', 'offer_id', 'joint_cowners', 'partners');
                        }, 'signatures' => function($signQuery) {
                            $signQuery->where('signature_type', config('constant.inverse_signature_type.sale agreement'));
                        }])->first(['id', 'property_id', 'sender_id', 'owner_id', 'seller_signature']);
            if (!empty($offer)) {
                $totalBuyers = 1;
                $totalSellers = 1;
                if ($offer->sellerQuestionnaire->joint_cowners == config('constant.joint_coowner.No')) {
                    $this->_updateAgrementStatusSeller($offer->id);
                } else {
                    if ($offer->sellerQuestionnaire->joint_cowners == config('constant.joint_coowner.Yes') && !empty($offer->sellerQuestionnaire->partners)) {
                        $partners = explode(",", $offer->sellerQuestionnaire->partners);
                        $partners = array_filter($partners);
                        $totalSellers = count($partners) + $totalSellers;

                    }
                    if ($offer->buyerQuestionnaire->joint_cowners == config('constant.joint_coowner.Yes') && !empty($offer->buyerQuestionnaire->partners)) {
                        $buyerPartners = explode(",", $offer->buyerQuestionnaire->partners);
                        $buyerPartners = array_filter($buyerPartners);
                        $totalBuyers = count($buyerPartners) + $totalBuyers;
                    }

                    if (($totalSellers + $totalBuyers) == $offer->signatures->count()) {
                        $this->_updateAgrementStatusSeller($offer->id);
                    }
                }
            }

            return response(['success' => true, 'signature' => $signatureNew], 200);
        }

        return response(['success' => false], 500);
    }

    private function _updateAgrementStatusSeller($offerId)
    {
        SaleOffer::where('id', $offerId)->update(['seller_signature' => config('constant.offer_signature.true'), 'closed' => config('constant.offer_open_close.close')]);
        Property::where('id', $offerId)->update(['status'=> config('constant.inverse_property_status.Sold')]);
        return true;
    }

    private function _forgetPropertyOffer()
    {
        SESSION::forget('PROPERTY');
        SESSION::forget('OFFER');
    }

    private function _setPropertyOffer($offerArray, $propertyId = null)
    {
        Session::put('OFFER', $offerArray);
        Session::put('PROPERTY', $propertyId);
    }

    private function _savesignature($request, $offerArray, $ip, $signature, $type, $agrementSigned = FALSE)
    {
       
        $offer = SaleOffer::where('id',$offerArray['offer_id'])
                        ->whereHas('property', function($query) {
                            $query->where('property_type', config('constant.inverse_property_type.Sale'));
                        })->with(['property', 'saleAgreement', 'sellerQuestionnaire','sale_counter_offers' => function($query) {
                        $query->latest();
                    }, 'signatures' => function($signQuery) {
                        $signQuery->where('user_id', Auth::id())
                                ->where('signature_type', config('constant.inverse_signature_type.sale agreement'));
                    }, 'seller' => function($sellerQuery) {
                        $sellerQuery->select('id', 'email')
                                ->with(['user_profile', 'business_profile']);
                    }
//                                            ->where('user_id', Auth::id())
//                                             ->where('offfer_id', $offerArray['offer_id']);
                    ])->first();
                    dd($offer);
//              $getPartners = DB::table('SellerQuestionnaire')->select('id', 'partners')->where('user_id', Auth::id())->where('offfer_id',$offerArray['offer_id'])->first();
      

              //get architecture data and images using property id for taking the backup
              $getPropertyData = Property::with(array('architechture'=>function($query)
                                {
                                $query->select('property_id','school_district_id','school_id','home_type','beds','baths','plot_size','home_size','describe_your_home','year_built','HOA_dues','total_rooms','stories','garage_capacity','additional_features','basement');
                                },'images'=>function($query)
                                {
                                 $query->select('property_id','image');
                                },'additional_information','saleOffer'
                                ))->where(['id'=>$offer->property->id])->first();
               dd($getPropertyData);
        $signatureNew = new Signature;
        $signatureNew->offer_id = $offerArray['offer_id'];
        $signatureNew->user_id = Auth::id();
        $signatureNew->signature_type = $type;
        $signatureNew->ip = $ip;
        $signatureNew->signature = $signature;

        if ($signatureNew->save()) {
//        dd($SignatureExist);
         // check if property id already exist in backup tables then no need to take backups.
        if(!(UsersConditionalData()::where('offer_id', '=', $offerArray['offer_id'])->exists())){
        $customsignature = new \App\Models\UsersConditionalData();
        $customsignature->offer_id = $offerArray['offer_id'];
        $customsignature->sender_id = Auth::id();
        $customsignature->owner_id = $offer->owner_id;
        $customsignature->buyer_fullname = $signature;
        $customsignature->seller_fullname = $offer->seller->user_profile->electronic_signature;
        $customsignature->buyer_signature = $signature;
        $customsignature->seller_signature = $offer->seller->user_profile->electronic_signature;
        
        if($customsignature->save()){
//            save data in property conditional data table for backup purpose
            $propertyData = new \App\Models\PropertyConditionalData();
            $propertyData->user_id = $offer->property->user_id;
            $propertyData->property_id = $offer->property->id;
            $propertyData->state_id = $offer->property->state_id;
            $propertyData->property_name = $offer->property->property_name;
            $propertyData->property_type= $offer->property->property_type;
            $propertyData->street_address = $offer->property->street_address;
            $propertyData->city_id = $offer->property->city_id;
            $propertyData->county_id = $offer->property->county_id;
            $propertyData->zip_code_id = $offer->property->zip_code_id;
            $propertyData->townhouse_apt = $offer->property->townhouse_apt;
            $propertyData->latitude = $offer->property->latitude;
            $propertyData->longitude = $offer->property->longitude;
            $propertyData->price = $offer->property->price;
            $propertyData->virtual_tour_url = $offer->property->virtual_tour_url;
            $propertyData->pets = $offer->property->pets;
            $propertyData->lease_term = $offer->property->lease_term;
            $propertyData->display_phone = $offer->property->display_phone;
            $propertyData->agree = $offer->property->agree;
            $propertyData->status = $offer->property->status;
            $propertyData->lead_based = $offer->property->lead_based;
            $propertyData->lead_based_report = $offer->property->lead_based_report;
            $propertyData->back_to_market_date = $offer->property->back_to_market_date;
            if($propertyData->save()){
            $getArchitectureData = $getPropertyData->architechture;
//            dd($getArchitectureData['school_district_id']);
            $getImagesData=$getPropertyData->images;
            $getAdditionalData=$getPropertyData->additional_information;
          
            // save data in property architecture and property images conditional data table for backup purpose
                $propertyArchitecture = new \App\Models\PropertyArchitectureConditionalData();
                $propertyArchitecture->property_id = $offer->property->id;
                $propertyArchitecture->school_district_id = $getArchitectureData['school_district_id']; 
                $propertyArchitecture->school_id = $getArchitectureData['school_id'];
                $propertyArchitecture->home_type = $getArchitectureData['home_type'];
                $propertyArchitecture->beds = $getArchitectureData['beds'];
                $propertyArchitecture->baths = $getArchitectureData['baths'];
                $propertyArchitecture->plot_size = $getArchitectureData['plot_size'];
                $propertyArchitecture->home_size = $getArchitectureData['home_size'];
                $propertyArchitecture->describe_your_home = $getArchitectureData['describe_your_home'];
                $propertyArchitecture->year_built = $getArchitectureData['year_built'];
                $propertyArchitecture->year_updated = $getArchitectureData['year_updated'];
                $propertyArchitecture->HOA_dues = $getArchitectureData['HOA_dues'];
                $propertyArchitecture->total_rooms = $getArchitectureData['total_rooms'];
                $propertyArchitecture->stories = $getArchitectureData['stories'];
                $propertyArchitecture->basement = $getArchitectureData['basement'];
                $propertyArchitecture->garage_capacity = $getArchitectureData['garage_capacity'];
                $propertyArchitecture->additional_features = $getArchitectureData['additional_features'];
                if($propertyArchitecture->save()){
                   if (isset($getAdditionalData)) {
                        foreach ($getAdditionalData as $information) {
                            //Save additional information into property additional conditional table for backup
                            $additionalInfo = new \App\Models\PropertyAdditionalConditionalData();
                            $additionalInfo->additional_information_id = $information['pivot']['additional_information_id'];
                            $additionalInfo->property_id = $offer->property->id;
                            $additionalInfo->save();
                        }
                    }
                }
            }
        }
            if ($agrementSigned == TRUE) {
                $offer = SaleOffer::where('id', $offerArray['offer_id'])
                                ->where('buyer_signature', config('constant.offer_signature.false'))
                                ->whereHas('property', function($query) {
                                    $query->where('property_type', config('constant.inverse_property_type.Sale'));
                                })->with(['buyerQuestionnaire' => function($buyerQuestionnaireQuery) {
                                $buyerQuestionnaireQuery->select('id', 'offer_id', 'joint_cowners', 'partners');
                            }, 'signatures' => function($signQuery) {
                                $signQuery->where('signature_type', config('constant.inverse_signature_type.sale agreement'));
                            }])->first(['id', 'property_id', 'sender_id', 'owner_id', 'buyer_signature']);
//dd($offer);
                if (!empty($offer)) {
                    if ($offer->buyerQuestionnaire->joint_cowners == config('constant.joint_coowner.No')) {
                        $this->_updateAgrementStatus($offer->id);
                    } else if ($offer->buyerQuestionnaire->joint_cowners == config('constant.joint_coowner.Yes') && !empty($offer->buyerQuestionnaire->partners)) {

                        $partners = explode(",", $offer->buyerQuestionnaire->partners);
                        $partners = array_filter($partners);
                        $total = count($partners) + 1;

                        if ($total == $offer->signatures->count()) {
                            $this->_updateAgrementStatus($offer->id);
                        }
                    }
                }
            }
            return response(['success' => true, 'signature' => $signatureNew], 200);
        }

        return response(['success' => false], 500);
    }
    }

    private function _updateAgrementStatus($offerId)
    {
        return SaleOffer::where('id', $offerId)->update(['buyer_signature' => config('constant.offer_signature.true')]);
    }

    public function advisorySignature(Request $request)
    {
        $offerArray = Session::get('OFFER');
        $ip = \Request::ip();
        $signature = Signature::where('user_id', Auth::id())
                ->where('offer_id', $offerArray['offer_id'])
                ->where('signature_type', config('constant.inverse_signature_type.advisory to buyers and sellers'))
                ->first();

        if ($signature) {
            return response(['success' => true, 'signature' => $signature], 200);
        }
        $type = config('constant.inverse_signature_type.advisory to buyers and sellers');

        return $this->_savesignature($request, $offerArray, $ip, Auth::user()->user_profile->electronic_signature, $type);
    }

    public function disclaimerSignature(Request $request)
    {
        $offerArray = Session::get('OFFER');
        $ip = \Request::ip();
        $signature = Signature::where('user_id', Auth::id())
                ->where('offer_id', $offerArray['offer_id'])
                ->where('signature_type', config('constant.inverse_signature_type.property disclaimer'))
                ->first();
        if ($signature) {
            return response(['success' => true, 'signature' => $signature], 200);
        }
        $type = config('constant.inverse_signature_type.property disclaimer');

        return $this->_savesignature($request, $offerArray, $ip, Auth::user()->user_profile->electronic_signature, $type);
    }

    public function saleAgreementSignature(Request $request)
    {
        $offerArray = Session::get('OFFER');
        $ip = \Request::ip();
        $signature = Signature::where('user_id', Auth::id())
                ->where('offer_id', $offerArray['offer_id'])
                ->where('signature_type', config('constant.inverse_signature_type.sale agreement'))
                ->first();
        if ($signature) {
            return response(['success' => true, 'signature' => $signature], 200);
        }
        $type = config('constant.inverse_signature_type.sale agreement');

        return $this->_savesignature($request, $offerArray, $ip, Auth::user()->user_profile->electronic_signature, $type, TRUE);
    }

    public function leadBasedSignature(Request $request)
    {
        $offerArray = Session::get('OFFER');
        $ip = \Request::ip();
        $signature = Signature::where('user_id', Auth::id())
                ->where('offer_id', $offerArray['offer_id'])
                ->where('signature_type', config('constant.inverse_signature_type.lead based'))
                ->first();
        if ($signature) {
            return response(['success' => true, 'signature' => $signature], 200);
        }
        $type = config('constant.inverse_signature_type.lead based');

        return $this->_savesignature($request, $offerArray, $ip, Auth::user()->user_profile->electronic_signature, $type);
    }

    public function vaFhaSignature(Request $request)
    {
        $offerArray = Session::get('OFFER');
        $ip = \Request::ip();
        $signature = Signature::where('user_id', Auth::id())
                ->where('offer_id', $offerArray['offer_id'])
                ->where('signature_type', config('constant.inverse_signature_type.VA FHA loan addendum'))
                ->first();
        if ($signature) {
            return response(['success' => true, 'signature' => $signature], 200);
        }
        $type = config('constant.inverse_signature_type.VA FHA loan addendum');

        return $this->_savesignature($request, $offerArray, $ip, Auth::user()->user_profile->electronic_signature, $type);
    }

    public function postClosingSignature(Request $request)
    {
        $offerArray = Session::get('OFFER');
        $ip = \Request::ip();
        $signature = Signature::where('user_id', Auth::id())
                ->where('offer_id', $offerArray['offer_id'])
                ->where('signature_type', config('constant.inverse_signature_type.post closing occupancy agreement'))
                ->first();
        if ($signature) {
            return response(['success' => true, 'signature' => $signature], 200);
        }
        $type = config('constant.inverse_signature_type.post closing occupancy agreement');

        return $this->_savesignature($request, $offerArray, $ip, Auth::user()->user_profile->electronic_signature, $type);
    }

}
