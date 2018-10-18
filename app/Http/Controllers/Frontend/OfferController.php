<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Frontend\OfferRequest;
use App\Models\SaleOffer;
use App\Models\RentOffer;
use App\Models\Property;
use App\Models\CounterSaleOffer;
use App\Models\CounterRentOffer;
use App\Models\Access\User\User;
use App\Models\AutoEmailLog;
use Auth;
use App\Notifications\Frontend\Auth\OfferShowsAcceptance;
use Mail;
use App\Mail\Frontend\SendOffer;
use Log;
use Exception;
use App\Services\EmailLogService;
use Session;

class OfferController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
//        $categories = Category::latest()->get();
//
//        return view('frontend.learning_center.learning_center',
//            ['categories' => $categories]);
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

    public function makeSaleOffer($id)
    {
        return view('frontend.offer.make_sale_offer', compact('id'));
    }

    public function makeRentOffer($id)
    {
        return view('frontend.offer.make_rent_offer', compact('id'));
    }

    public function saveOffer(OfferRequest $request)
    {
        $data = $request->all();
        if ($data['property_id']) {
            $notOwnProperty = Property::where('id', $data['property_id'])->where('user_id', Auth::id())->first();
            $existigProperty = Property::where('id', $data['property_id'])->first();
            $senderData = User::where('id', Auth::id())->with(['user_profile',
                        'business_profile'])->first();                                      //find property sender data
            $ownerData = User::where('id', $existigProperty->user_id)->with([
                        'user_profile', 'business_profile'])->first();                       //find property owner data
// Check property owner
            if ($notOwnProperty && $notOwnProperty->id == $data['property_id']) {
                return redirect()->back()->with(['flash_warning' => 'Something went wrong, please try again.']);
            }

            if ($data['type'] == config('constant.property_type.2') && Auth::id() != $existigProperty->user_id) {
                if (SaleOffer::where('property_id', $existigProperty->id)->where('owner_id', Auth::id())->exists()) {
                    return redirect()->back()->with(['flash_danger' => 'Offer already sent.']);
                }
                $this->_saveSaleOffer($data, $existigProperty, $senderData, $ownerData);                     // Save Sale Offer.
                return redirect()->route('frontend.sent.offers')->with(['flash_success' => 'Offer sent successfully.']);
            } else if ($data['type'] == config('constant.property_type.1') && Auth::id() != $existigProperty->user_id) {
                $pets_type = null;
                if (isset($data['pets_type']) && $data['pets_type'] != config('constant.pets_type.3')) {
                    $pets_type = implode(",", $data['pets_type']);
                }
//                dd($data);
                $offer = $this->_saveRentOffer($data, $existigProperty, $pets_type);                     // Save Rent Offer.
            }
            $sender = getFullName($senderData);
            $ownerName = getFullName($ownerData);
            $owner_id = $existigProperty->user_id;
//                    $sender        = Auth::id();
//                $to            = $data['email'];
            $profile = getPartnerProfile($existigProperty->user_id);
            $to = $profile->email;
            $viewOfferLink = route('frontend.recieved.view.offer', ['offer_id' => $offer->id,
                'type' => config('constant.property_type.' . $existigProperty->property_type),
                'property_id' => $existigProperty->id,
                'owner_id' => $owner_id]);
            $propertyLink = route('frontend.propertyDetails', $existigProperty->id);

            $emailBody = "You have recieved rent offer from" . $sender . "on your" . $propertyLink . " property. Please take appropriate action. To view offer click here." . $viewOfferLink;
            $emailSubject = "Freezylist : Offer Email For Your Property";
            try {
                Mail::send('frontend.offer.rent_offer_mail', ['viewOfferLink' => $viewOfferLink,
                    'propertyLink' => $propertyLink,
                    'ownerName' => $ownerName,
                    'sender' => $sender], function($mg) use($to, $emailSubject) {
                    $mg->to($to)
                            ->subject($emailSubject);
                });
            } catch (Exception $e) {
                Log::error('failed yto send email on offer id having error message' . $e->getMessage());
            }
            $saveLog = new EmailLogService();

            $saveLog->saveLog($existigProperty->id, $owner_id, Auth::id(), $emailSubject, $emailBody, config('constant.property_type.' . $existigProperty->property_type), url()->previous());                                                 //Save auto email logs.

            return redirect()->route('frontend.sent.offers')->with([
                        'flash_success' => 'Offer sent successfully.']);
        }

        return redirect()->back()->with(['flash_danger' => 'Offer not sent.']);
    }

    private function _saveSaleOffer($data, $existigProperty, $senderData, $ownerData)
    {
        $offer = new SaleOffer();

        $offer->tentative_offer_price = $data['tentative_offer_price'];
        $offer->property_id = $data['property_id'];
        $offer->sender_id = Auth::id();
        $offer->owner_id = $existigProperty->user_id;
        $offer->agree = 1;
        $offer->percentage_of_price = $data['percentage_of_price'];
        $offer->fixed_amount = $data['fixed_amount'];
        $offer->contingencies_explain = $data['contingencies_explain'];
        $offer->source_of_cash = $data['source_of_cash'];
        $offer->optional_message = $data['optional_message'];

        if (isset($data['any_contingencies'])) {
            $offer->any_contingencies = config('constant.inverse_any_contingencies.' . $data['any_contingencies']);
//            $offer->any_contingencies = $data['any_contingencies'];
        }

        if (isset($data['closing_cost_requested'])) {
            $offer->closing_cost_requested = config('constant.inverse_closing_cost_requested.' . $data['closing_cost_requested']);
        }
        if (isset($data['qualification_documents'])) {
            $offer->qualification_document = config('constant.inverse_qualification_documents.' . $data['qualification_documents']);
        }
        if ($data['qualification_documents'] == "Pre Qualified" || $data['qualification_documents'] == "Pre-Approved") {
            if (isset($data['userfile'])) {
                $docPath = document_store($data['userfile']);
                $offer->doc_path = $docPath;
            }
        }
        if ($offer->save()) {

            $sender = getFullName($senderData);
            $ownerName = getFullName($ownerData);
            $owner_id = $existigProperty->user_id;
            $profile = getPartnerProfile($existigProperty->user_id);
            $to = $profile->email;
            $viewOfferLink = route('frontend.recieved.view.offer', ['offer_id' => $offer->id,
                'type' => config('constant.property_type.' . $existigProperty->property_type),
                'property_id' => $existigProperty->id,
                'owner_id' => $owner_id]);
            $propertyLink = route('frontend.propertyDetails', $existigProperty->id);

            $emailBody = "Congratulations " . $ownerName . "!You have recieved an offer on your sale property from" . $sender . "on your" . $propertyLink . " property. Time to take the next steps -> View your Offer Details and Negotiate. To view offer click here." . $viewOfferLink;
            $emailSubject = "Freezylist : Email Offer For Your Property";
            try {
                Mail::send('frontend.offer.sale_offer_mail', ['viewOfferLink' => $viewOfferLink,
                    'propertyLink' => $propertyLink,
                    'ownerName' => $ownerName,
                    'sender' => $sender], function($mg) use($to, $emailSubject) {
                    $mg->to($to)
                            ->subject($emailSubject);
                });
            } catch (Exception $e) {
                Log::error('failed yto send email on offer id having error message' . $e->getMessage());
            }
            $saveLog = new EmailLogService();

            $saveLog->saveLog($existigProperty->id, $owner_id, Auth::id(), $emailSubject, $emailBody, config('constant.property_type.' . $existigProperty->property_type), url()->previous());

            return true;
        }
        return false;
    }

    private function _saveRentOffer($data, $existigProperty, $pets_type)
    {
        $offer = new RentOffer();
        $offer->rent_price = $data['rent_price'];
        $offer->property_id = $data['property_id'];
        $offer->buyer_id = Auth::id();
        $offer->owner_id = $existigProperty->user_id;
        $offer->name = $data['name'];
        $offer->email = $data['email'];
        $offer->phone = $data['phone'];
        $offer->lease_term = config('constant.inverse_lease_terms_available.' . $data['lease_term']);
        $offer->date_of_occupancy = $data['date_of_occupancy'];
        $offer->month_count = $data['month_count'];
        $offer->pets_welcome = config('constant.inverse_pets_welcome.' . $data['pets_welcome']);
        if (isset($pets_type)) {
            $offer->pets_type = $pets_type;
        }
        $offer->pet_other_explanation = $data['pet_other_explanation'];
        $offer->agree = 1;
        $offer->status = config('constant.inverse_offer_status.pending');
        $offer->save();

        return $offer;
    }

    public function sentOffers()
    {
        SESSION::forget('PROPERTY');
        SESSION::forget('OFFER');
        $saleOffers = SaleOffer::where('sender_id', Auth::id())
                        ->with(['property', 'sale_counter_offers' => function($query) {
                                $query->latest();
                            }, 'property_sender_user' => function($query) {
                                $query->with('user_profile')->with('business_profile');
                            }])->latest()->get();
        $rentOffers = RentOffer::where('buyer_id', Auth::id())
                        ->with(['property', 'rent_counter_offers' => function($query) {
                                $query->latest();
                            }, 'sent_offer_user' => function($query) {
                                $query->with('user_profile')->with('business_profile');
                            }])->get();

        return view('frontend.offer.offer_send_details', ['rentOffers' => $rentOffers, 'saleOffers' => $saleOffers]);
    }

    public function recievedOffers()
    {
        SESSION::forget('PROPERTY');
        SESSION::forget('OFFER');
        $saleOffers = SaleOffer::where('owner_id', Auth::id())
                        ->whereHas('property')
                        ->with(['property', 'sale_counter_offers' => function($query) {
                                $query->latest();
                            }, 'property_sender_user' => function($query) {
                                $query->with('user_profile')->with('business_profile');
                            }])->latest()->get();
        $rentOffers = RentOffer::where('owner_id', Auth::id())
                        ->whereHas('property')
                        ->with(['property', 'rent_counter_offers' => function($query) {
                                $query->latest();
                            }, 'sent_offer_user' => function($query) {
                                $query->with('user_profile')->with('business_profile');
                            }])->latest()->get();
//        dd($saleOffers->toArray());
        return view('frontend.offer.offer_recieved_details', ['rentOffers' => $rentOffers, 'saleOffers' => $saleOffers]);
    }

    public function sentViewOfferRent(Request $request)
    {
        $offer = null;
        if ($request->type == config('constant.inverse_property_type.Rent')) {
            $offer = RentOffer::where('id', $request->offer_id)->with([
                        'property',
                        'rentAgreement', 'signatures' => function($signQuery) use($request) {
                            $signQuery->where('offer_id', $request->offer_id);
                        }, 'rent_counter_offers' => function($query) {
                            $query->latest();
                        }])->first();
            if (isset($offer->rentSignatures) && count($offer->rentSignatures) > 0) {
                foreach ($offer->rentSignatures as $sign) {
                    if ($sign->user_id == $offer->owner_id) {
                        $isLandlordSigned = true;
                    }
                }
                foreach ($offer->rentSignatures as $sign) {
                    if ($sign->user_id == $offer->buyer_id) {
                        $isTenantSigned = true;
                    }
                }
            }
        }
        dd($offer);
    }

    public function sentViewOffer(Request $request)
    {
        $owner = User::where('id', $request->owner_id)->with('user_profile')->with('business_profile')->first();

        $isSellerSigned = null;
        $isBuyerSigned = null;
        $isLandlordSigned = null;
        $isTenantSigned = null;
        if ($request->type == config('constant.inverse_property_type.Rent')) {
            $offer = RentOffer::where('id', $request->offer_id)->with([
                        'property',
                        'rentAgreement', 'signatures' => function($signQuery) use($request) {
                            $signQuery->where('offer_id', $request->offer_id);
                        }, 'rent_counter_offers' => function($query) {
                            $query->latest();
                        }])->first();
            if (isset($offer->rentSignatures) && count($offer->rentSignatures) > 0) {
                foreach ($offer->rentSignatures as $sign) {
                    if ($sign->user_id == $offer->owner_id) {
                        $isLandlordSigned = true;
                    }
                }
                foreach ($offer->rentSignatures as $sign) {
                    if ($sign->user_id == $offer->buyer_id) {
                        $isTenantSigned = true;
                    }
                }
            }
        } elseif ($request->type == config('constant.inverse_property_type.Sale')) {
            $offer = SaleOffer::where('id', $request->offer_id)->with([
                        'property',
                        'saleAgreement', 'signatures' => function($signQuery) use($request) {
                            $signQuery->where('offer_id', $request->offer_id);
                        },
                        'sale_counter_offers' => function($query) {
                            $query->latest();
                        }])->first();
            if (isset($offer->signatures) && count($offer->signatures) > 0) {
                foreach ($offer->signatures as $sign) {
                    if ($sign->user_id == $offer->owner_id && $sign->signature_type == config('constant.inverse_signature_type.sale agreement')) {
                        $isSellerSigned = true;
                    }
                }
                foreach ($offer->signatures as $sign) {
                    if ($sign->user_id == $offer->sender_id && $sign->signature_type == config('constant.inverse_signature_type.sale agreement')) {
                        $isBuyerSigned = true;
                    }
                }
            }

//            dump($offer);
//            dump($isSellerSigned);
//            dump($isBuyerSigned);
//
//            $msgToSeller = NULL;
//            $msgToBuyer = NUll;
//            $contractToolsBtn = False;
//            $sellerSignDocBtn = False;
//
//            if (isset($offer->saleAgreement)) {
//                if ($offer->saleAgreement->seller_contract_tool_status == 1 && Auth::id() == $offer->owner_id) {
//                    if($isSellerSigned == true){
//                        // sign processs complete
//                    }elseif($offer->saleAgreement->seller_contract_tool_status == 1 && $isSellerSigned == false ){
//
//                        $sellerSignDocBtn = TRUE;
//                    }
//                    $msgToSeller = "Please wait for Buyer's to review & Complete the Contract Documents.";
//                }else if($offer->saleAgreement->buyer_contract_tool_status == 1 && Auth::id() == $offer->sender_id){
//
//                }
//            }else{
//                $msgToBuyer = "Please wait for Seller's to Complete the Contract Documents.";
//            }
//
//
//
//            die('dead');
        }
        $isBothAgreement = false;
        $isAgreement = false;
        $userType = false;

        if (isset($offer->saleAgreement) && $offer->saleAgreement->seller_contract_tool_status != 0 && Auth::id() == $offer->owner_id) {
            $isAgreement = true;
            $userType = true;
        } elseif (isset($offer->saleAgreement) && $offer->saleAgreement->buyer_contract_tool_status != 0 && Auth::id() == $offer->sender_id) {
            $isBuyerAgreement = true;
        } elseif (isset($offer->rentAgreement) && $offer->rentAgreement->landlord_contract_tool_status != 0 && Auth::id() == $offer->owner_id) {
            $isLandlordAgreement = true;
        } elseif (isset($offer->rentAgreement) && $offer->rentAgreement->landlord_contract_tool_status != 0 && Auth::id() == $offer->buyer_id) {
            $isTenantAgreement = true;
        }
        if (isset($offer->saleAgreement) && $offer->saleAgreement->seller_contract_tool_status != 0 && $offer->saleAgreement->buyer_contract_tool_status != 0) {
            $isBothAgreement = true;
        } elseif (isset($offer->rentAgreement) && $offer->rentAgreement->seller_contract_tool_status != 0 && $offer->rentAgreement->buyer_contract_tool_status != 0) {
            $isBothAgreement = true;
        }

        $offerArray = [
            'offer_id' => $offer->id,
            'type' => $offer->property->property_type
        ];
//        dd($offer->toArray());
        $this->_forgetPropertyOffer();
        $this->_setPropertyOffer($offerArray, $offer->property_id);

        return view('frontend.offer.sent_offer_view', ['offer' => $offer, 'owner' => $owner, 'isSellerSigned' => $isSellerSigned,
            'isTenantSigned' => $isTenantSigned,
            'isBuyerSigned' => $isBuyerSigned, 'isAgreement' => $isAgreement, 'isLandlordSigned' => $isLandlordSigned,
            'isBothAgreement' => $isBothAgreement]);
    }

    // seller side sale offer
    public function viewRecievedOffer(Request $request)
    {
        $isSellerSigned = null;
        $isBuyerSigned = null;
        $isAgreement = false;
        $isPartnerSigned = false;
//        //remove owner
        $owner = User::where('id', Auth::id())->select('id', 'email')->with(['user_profile', 'business_profile'])->first();
        $isBothAgreement = false;

        $partners = [];
        $message = NULL;
        $downloadButton = FALSE;
        $signButton = FALSE;
        $showContractToolsButton = FALSE;
        $showNegotiationButton = FALSE;
        $offer = SaleOffer::where('id', $request->offer_id)
                        ->whereHas('property', function($query) {
                            $query->where('property_type', config('constant.inverse_property_type.Sale'));
                        })->with(['property', 'sellerQuestionnaire', 'saleAgreement', 'sale_counter_offers' => function($query) {
                        $query->latest();
                    }, 'signatures' => function($signQuery) {
                        $signQuery->where('user_id', Auth::id())
                                ->where('signature_type', config('constant.inverse_signature_type.sale agreement'));
                    }, 'seller' => function($sellerQuery) {
                        $sellerQuery->select('id', 'email')
                                ->with(['user_profile', 'business_profile']);
                    }])->first();
        if (empty($offer)) {
            return redirect()->back()->withFlashDanger('Invalid Offer.');
        } elseif (!empty($offer)) {
            if (isset($offer->sellerQuestionnaire->partners) && !empty($offer->sellerQuestionnaire->partners)) {
                $partners = explode(",", $offer->sellerQuestionnaire->partners);
                $partners = array_filter($partners);
            }
            if (($offer->owner_id != Auth::id() && !in_array(Auth::id(), $partners)) || $offer->owner_id != Auth::id()) {

                return redirect()->back()->withFlashDanger('Unauthorized.');
            }
        }

        if ($offer->status == config('constant.inverse_offer_status.rejected_by_seller')) {
            $message = "Offer Rejected by Seller";
        } elseif ($offer->status == config('constant.inverse_offer_status.rejected_by_buyer')) {
            $message = "Offer Rejected by Buyer";
        } elseif ($offer->status == config('constant.inverse_offer_status.accepted')) {
            //if offer is accepted by any of parties
            if ($offer->buyer_signature == config('constant.offer_signature.true') && $offer->seller_signature == config('constant.offer_signature.true')) {
                //if both parties have signed the documents show download button 
                $downloadButton = TRUE;
            } else if ($offer->buyer_signature == config('constant.offer_signature.true') && $offer->seller_signature == config('constant.offer_signature.false')) {
                //if buyer has signed documnets but not all seller parties   

                if ($offer->signatures->isNotEmpty()) {
                    //if logged in seller has signed the document but not his parties
                    $message = "Please wait for your co-singer's to sign the documents.";
                } else {
//                    if logged in user have not signed
                    if ($offer->signatures->isEmpty() && $offer->owner_id != Auth::id()) {
//                        if logged in user have not signed and is a cosigner
                        $message = 'Please wait until property contract documents are prepared';
                    } else {
                        //show signature to seller if he has not signed all the documnets
                        $signButton = TRUE;
                    }
                }
            } elseif ($offer->buyer_signature == config('constant.offer_signature.false') && !empty($offer->saleAgreement)) {
                //if sale agrement exists and all buyers has not signed the documents

                $message = "Please wait for buyer's to review & sign the contract documents.";
            } else {
                if ($offer->owner_id == Auth::id()) {
                    //agrement does not exist show contrat Tools button to seller
                    $showContractToolsButton = TRUE;
                } else {
                    $message = 'Please wait until property contract documents are prepared';
                }
            }
        } else {
            if ($offer->owner_id == Auth::id()) {
                //shoW offer accept reject negotiation
                $showNegotiationButton = TRUE;
            }
        }




        $isTenantSigned = NULL;

//        dd('dead');
        if (isset($offer->signatures) && count($offer->signatures) > 0) {
            foreach ($offer->signatures as $sign) {
                if ($sign->user_id == $offer->owner_id && $sign->signature_type == config('constant.inverse_signature_type.sale agreement')) {
                    $isSellerSigned = true;
                }
            }
            foreach ($offer->signatures as $sign) {
                if ($sign->user_id == $offer->sender_id) {
                    $isBuyerSigned = true;
                }
            }
        }
        if (isset($offer->saleAgreement) && $offer->saleAgreement->seller_contract_tool_status != 0) {
            $isAgreement = true;
        }
        if (isset($offer->saleAgreement) && $offer->saleAgreement->seller_contract_tool_status != 0 && $offer->saleAgreement->buyer_contract_tool_status != 0) {
            $isBothAgreement = true;
        }

//        dd($offer->toArray());
        $offerArray = [
            'offer_id' => $offer->id,
            'type' => $offer->property->property_type
        ];
        $this->_forgetPropertyOffer();                              //destroy session
        $this->_setPropertyOffer($offerArray, $offer->property_id);  //set session

        return view('frontend.offer.recieved_offer_view', ['offer' => $offer, 'owner' => $owner, 'isSellerSigned' => $isSellerSigned,
            'isTenantSigned' => $isTenantSigned,
            'isBuyerSigned' => $isBuyerSigned, 'isAgreement' => $isAgreement, 'isBothAgreement' => $isBothAgreement]);
    }

    public function viewRecievedOfferRent(Request $request)
    {
        $isLandlordSigned = false;
        $offer = null;
        $isTenantSigned = false;
        $isAgreement = false;
        $isPartnerSigned = false;
        $owner = User::where('id', Auth::id())->with('user_profile')->with('business_profile')->first();
        $isBothAgreement = false;
        if ($request->type == config('constant.property_type.1')) {
            $offer = RentOffer::where('id', $request->offer_id)->with(['property',
                        'rentAgreement', 'tenantQuestionnaire', 'landlordQuestionnaire',
                        'rent_counter_offers' => function($query) {
                            $query->latest();
                        }])->first();
            if (isset($offer->rentSignatures) && count($offer->rentSignatures) > 0) {
                foreach ($offer->rentSignatures as $sign) {
                    if ($sign->user_id == $offer->owner_id) {
                        $isLandlordSigned = true;
                    }
                }
                foreach ($offer->rentSignatures as $sign) {
                    if ($sign->user_id == $offer->buyer_id) {
                        $isTenantSigned = true;
                    }
                }
            }
            if (isset($offer->rentAgreement) && $offer->rentAgreement->landlord_contract_tool_status != 0) {
                $isAgreement = true;
            }
            if (isset($offer->rentAgreement) && $offer->rentAgreement->landlord_contract_tool_status != 0 && $offer->rentAgreement->tenant_contract_tool_status != 0) {
                $isBothAgreement = true;
            }
        }
        dd($offer->toArray());
        $offerArray = [
            'offer_id' => $offer->id,
            'type' => $offer->property->property_type
        ];
        $this->_forgetPropertyOffer();                              //destroy session
        $this->_setPropertyOffer($offerArray, $offer->property_id);  //set session

        return view('frontend.offer.recieved_offer_view_rent', ['offer' => $offer, 'owner' => $owner, 'isSellerSigned' => $isSellerSigned,
            'isTenantSigned' => $isTenantSigned,
            'isBuyerSigned' => $isBuyerSigned, 'isAgreement' => $isAgreement, 'isBothAgreement' => $isBothAgreement]);
    }

    public function viewOffers(Request $request)
    {
        $owner = User::where('id', $request->owner_id)->with('user_profile')->with('business_profile')->first();
        $offer = SaleOffer::where('id', $request->offer_id)->with('sale_counter_offers')->first();

        return view('frontend.offer.offer_view', ['offer' => $offer, 'owner' => $owner]);
    }

    public function acceptOffer($id)
    {
        if ($id) {
            $rentOffer = $this->_getRentOffer($id);
            $saleOffer = $this->_getSaleOffer($id);

            if (isset($rentOffer) && $rentOffer->property->property_type == config('constant.inverse_property_type.Rent')) {
                if (RentOffer::where('id', $id)->update(['status' => config('constant.inverse_offer_status.accepted')])) {
                    $rentOffer->seller->notify(new OfferShowsAcceptance($rentOffer->buyer));

                    return redirect()->route('frontend.contractToolsRent')->withFlashMessage('Offer has been accepted.');
                }
                return redirect()->back()->withFlashMessage('Offer not accepted.');
//                }
            } elseif (isset($saleOffer) && $saleOffer->property->property_type == config('constant.inverse_property_type.Sale')) {
                dd('$id');
                if (SaleOffer::where('id', $id)->update(['status' => config('constant.inverse_offer_status.accepted')])) {

                    $saleOffer->buyer->notify(new OfferShowsAcceptance($saleOffer->buyer));

                    return redirect()->route('frontend.contractTools')->withFlashMessage('Offer has been accepted.');
                }
            }
            return redirect()->back()->withFlashMessage('Offer not accepted.');
        }
        return redirect()->back()->withFlashMessage('Something went wrong.');
    }

    private function _getSaleOffer($id)
    {
        $saleOffer = SaleOffer::where('id', $id)
                ->where(function($query) {
                    $query->where('owner_id', Auth::id())->orWhere('sender_id', Auth::id());
                })
                ->whereHas('property')
                ->with('property', 'buyer', 'seller')
                ->first();
        return $saleOffer;
    }

    private function _getRentOffer($id)
    {
        $rentOffer = RentOffer::where('id', $id)
                ->where(function($query) {
                    $query->where('owner_id', Auth::id())->orWhere('buyer_id', Auth::id());
                })
                ->whereHas('property')
                ->with('property', 'buyer', 'seller')
                ->first();
        return $rentOffer;
    }

    public function rejectOffer($id)
    {
        if ($id) {
            $rentOffer = $this->_getRentOffer($id);
            $saleOffer = $this->_getSaleOffer($id);

            if (isset($saleOffer) && $saleOffer->property->property_type == config('constant.inverse_property_type.Sale')) {
                SaleOffer::where('id', $id)->update(['status' => config('constant.inverse_offer_status.rejected')]);

                return redirect()->route('frontend.recieved.offers')->withFlashMessage('Offer has been rejected.');
            }
            if (isset($rentOffer) && $rentOffer->property->property_type == config('constant.inverse_property_type.Rent')) {
                RentOffer::where('id', $id)->update(['status' => config('constant.inverse_offer_status.rejected')]);

                return redirect()->route('frontend.recieved.offers')->withFlashMessage('Offer has been rejected.');
            }
            return redirect()->back()->withFlashMessage('Offer not rejected.');
        }
        return redirect()->back()->withFlashMessage('Something wentwrong.');



        if ($id) {
            if (SaleOffer::where('id', $id)->delete()) {

                return redirect()->route('frontend.recieved.offers')->withFlashMessage('Offer has been rejected.');
            }
            return redirect()->back()->withFlashMessage('Offer not rejected.');
        }
    }

    public function counterOffer(Request $request)
    {
        if ($request->property_type == config('constant.inverse_property_type.Rent')) {
            $offer = RentOffer::where('id', $request->offer_id)->whereHas('property')->first();
            if ($offer) {
                $counterOffer = new CounterRentOffer();
                $counterOffer->rent_offer_id = $request->offer_id;

                return $this->_counterOfferData($counterOffer, $request, $offer->property_id);
            }
        }
        if ($request->property_type == config('constant.inverse_property_type.Sale')) {
            $offer = SaleOffer::where('id', $request->offer_id)->whereHas('property')->first();
            if ($offer) {

                $counterOffer = new CounterSaleOffer();
                $counterOffer->sale_offer_id = $request->offer_id;
                return $this->_counterOfferData($counterOffer, $request, $offer->property_id);
            }
        }
    }

    private function _counterOfferData($counterOffer, $request, $propertyId)
    {
        $counterOffer->property_id = $propertyId;
        $counterOffer->counter_offer_price = $request->offer_price;
        $counterOffer->user_id = Auth::id();
        $counterOffer->status = config('constant.inverse_counter_offer_status.counter');
        if ($counterOffer->save()) {

            return redirect()->back()->withFlashMessage('Your offer has been sent.');
        }
        return redirect()->back()->withFlashMessage('Failed to send your offer.');
    }

    public function acceptCounterOffer($id)
    {
        if ($id) {
            $rentOffer = $this->_findRentCounterOffer($id);
            $saleOffer = $this->_findSaleCounterOffer($id);

            if (isset($rentOffer->property) && isset($rentOffer->rent_counter_offers[0]) && $rentOffer->property->property_type == config('constant.inverse_property_type.Rent')) {
                RentOffer::where('id', $id)
                        ->update(['status' => config('constant.inverse_offer_status.accepted')]);
                CounterRentOffer::where('id', $rentOffer->rent_counter_offers[0]->id)
                        ->update(['status' => config('constant.inverse_counter_offer_status.accepted')]);

                return redirect()->route('frontend.contractTools')->withFlashMessage('Offer has been accepted.');
            }
            if (isset($saleOffer->property) && isset($saleOffer->sale_counter_offers[0]) && $saleOffer->property->property_type == config('constant.inverse_property_type.Sale')) {
                SaleOffer::where('id', $id)
                        ->update(['status' => config('constant.inverse_offer_status.accepted')]);
                CounterSaleOffer::where('id', $saleOffer->sale_counter_offers[0]->id)
                        ->update(['status' => config('constant.inverse_counter_offer_status.accepted')]);

                $sender = getFullName(Auth::user());
                if ($saleOffer->owner_id == $saleOffer->sale_counter_offers->first()->user_id) {
                    $profile = getPartnerProfile($saleOffer->owner_id);
                    $to = $profile->email;
                } else {
                    $profile = getPartnerProfile($saleOffer->sender_id);
                    $to = $profile->email;
                }
                $ownerName = getFullName($profile);
                $viewOfferLink = route('frontend.recieved.view.offer', ['offer_id' => $saleOffer->id,
                    'type' => config('constant.property_type.' . $saleOffer->property->property_type),
                    'property_id' => $saleOffer->id,
                    'owner_id' => $saleOffer->owner_id]);
                $propertyLink = route('frontend.propertyDetails', $saleOffer->id);

                $emailBody = "Hello " . $ownerName . "! Your Counter offer has accepted on sale property from" . $sender . "on your" . $propertyLink . " To view offer click here." . $viewOfferLink;
                $emailSubject = "Freezylist : Counter Offer Acceptance.";
                try {
                    Mail::send('frontend.offer.counter_offer_acceptance_mail', ['viewOfferLink' => $viewOfferLink,
                        'propertyLink' => $propertyLink,
                        'ownerName' => $ownerName,
                        'sender' => $sender], function($mg) use($to, $emailSubject) {
                        $mg->to($to)
                                ->subject($emailSubject);
                    });
                } catch (Exception $e) {
                    Log::error('failed yto send email on offer id having error message' . $e->getMessage());
                }
                $saveLog = new EmailLogService();

                $saveLog->saveLog($saleOffer->property->id, $saleOffer->owner_id, Auth::id(), $emailSubject, $emailBody, config('constant.property_type.' . $saleOffer->property->property_type), url()->previous());
                if ($saleOffer->owner_id == Auth::id()) {
                    return redirect()->route('frontend.contractTools')->withFlashMessage('Offer has been accepted.');
                }
                return redirect()->route('frontend.sent.offers')->withFlashMessage('Offer has been accepted.');
            }
            return redirect()->back()->withFlashMessage('Offer not accepted.');
        }
    }

    public function rejectCounterOffer($id)
    {
        if ($id) {
            $rentOffer = $this->_findRentCounterOffer($id);
            $saleOffer = $this->_findSaleCounterOffer($id);

            if (isset($rentOffer->property) && isset($rentOffer->rent_counter_offers[0]) && $rentOffer->property->property_type == config('constant.inverse_property_type.Rent')) {
                RentOffer::where('id', $id)
                        ->update(['status' => config('constant.inverse_offer_status.rejected')]);
                CounterRentOffer::where('id', $rentOffer->rent_counter_offers[0]->id)
                        ->update(['status' => config('constant.inverse_counter_offer_status.declined')]);

                return redirect()->route('frontend.recieved.offers')->withFlashMessage('Offer has been rejected.');
            }
            if (isset($saleOffer->property) && isset($saleOffer->sale_counter_offers[0]) && $saleOffer->property->property_type == config('constant.inverse_property_type.Sale')) {

                SaleOffer::where('id', $id)
                        ->update(['status' => config('constant.inverse_offer_status.rejected')]);
                CounterSaleOffer::where('id', $saleOffer->sale_counter_offers[0]->id)
                        ->update(['status' => config('constant.inverse_counter_offer_status.declined')]);

                return redirect()->route('frontend.recieved.offers')->withFlashMessage('Offer has been rejected.');
            }
            return redirect()->back()->withFlashMessage('Offer not rejected.');
        }
    }

    private function _findRentCounterOffer($id)
    {
        $rentOffer = RentOffer::where('id', $id)
                ->whereHas('property')
                ->with('property')
                ->with(['rent_counter_offers' => function($query) {
                        $query->latest();
                    }])
                ->first();

        return $rentOffer;
    }

    private function _findSaleCounterOffer($id)
    {
        $saleOffer = SaleOffer::where('id', $id)
                ->whereHas('property')
                ->with('property')
                ->with(['sale_counter_offers' => function($query) {
                        $query->latest();
                    }])
                ->first();

        return $saleOffer;
    }

}
