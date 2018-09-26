<?php

namespace App\Http\Controllers\Frontend\ContractTools;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BuyerQuestionnaire;
use Auth;

class SignDocumentsController extends Controller
{

    public function partnersSignDocuments()
    {
        return view('frontend.partners_sign_documents.choose_role');
    }

    public function signDocumentsBuyer()
    {
        $buyers = BuyerQuestionnaire::where('partners', Auth::id())
                ->whereHas('saleOffer')->whereHas('user')->with(['saleOffer' => function($query) {
                    $query->where('closed', 0);
                },'user'])->get();
//                dd($buyers);
        return view('frontend.partners_sign_documents.sign_documents_buyer',
            compact('buyers'));
    }

    public function signDocumentsSeller()
    {
        return view('frontend.partners_sign_documents.sign_documents_seller');
    }

    public function signDocumentsLandlord()
    {
        return view('frontend.partners_sign_documents.sign_documents_landlord');
    }

    public function signDocumentsTenant()
    {
        return view('frontend.partners_sign_documents.sign_documents_tenant');
    }
}