<?php

namespace App\Http\Controllers\Frontend\ContractTools;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BuyerQuestionnaire;
use App\Models\TenantQuestionnaire;
use App\Models\LandlordQuestionnaire;
use App\Models\SellerQuestionnaire;
use Auth;

class SignDocumentsController extends Controller
{

    public function partnersSignDocuments()
    {
        return view('frontend.partners_sign_documents.choose_role');
    }

    public function signDocumentsBuyer()
    {
        $questions = BuyerQuestionnaire::whereHas('saleOffer',
                function($query) {
                $query->where('closed', 0);
            })->whereHas('user')->with('saleOffer')->get();
        $authId           = Auth::id();
        $buyers = [];
        foreach ($questions as $question) {
            $exploded = explode(',', $question->partners);
            if (in_array($authId, $exploded)) {
                $buyers[] = $question;
            }
        }
        return view('frontend.partners_sign_documents.sign_documents_buyer',
            compact('buyers'));
    }

    public function signDocumentsSeller()
    {
        $questions = SellerQuestionnaire::whereHas('saleOffer',
                function($query) {
                $query->where('closed', 0);
            })->whereHas('user')->with('saleOffer')->get();
        $authId           = Auth::id();
        $sellers = [];
        foreach ($questions as $question) {
            $exploded = explode(',', $question->partners);
            if (in_array($authId, $exploded)) {
                $sellers[] = $question;
            }
        }
        return view('frontend.partners_sign_documents.sign_documents_seller',compact('sellers'));
    }

    public function signDocumentsLandlord()
    {
        $questions = LandlordQuestionnaire::whereHas('rentOffer',
                function($query) {
                $query->where('closed', 0);
            })->whereHas('user')->with('rentOffer')->get();
        $authId           = Auth::id();
        $landlords = [];
        foreach ($questions as $question) {
            $exploded = explode(',', $question->partners);
            if (in_array($authId, $exploded)) {
                $landlords[] = $question;
            }
        }
        return view('frontend.partners_sign_documents.sign_documents_landlord',compact('landlords'));
    }

    public function signDocumentsTenant()
    {
        $questions = TenantQuestionnaire::whereHas('rentOffer',
                function($query) {
                $query->where('closed', 0);
            })->whereHas('user')->with('rentOffer')->get();
        $authId           = Auth::id();
        $tenants = [];
        foreach ($questions as $question) {
            $exploded = explode(',', $question->partners);
            if (in_array($authId, $exploded)) {
                $tenants[] = $question;
            }
        }
        return view('frontend.partners_sign_documents.sign_documents_tenant',
            compact('tenants'));
    }
}