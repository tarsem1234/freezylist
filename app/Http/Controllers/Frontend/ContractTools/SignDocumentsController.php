<?php

namespace App\Http\Controllers\Frontend\ContractTools;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BuyerQuestionnaire;
use App\Models\TenantQuestionnaire;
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
                }, 'user'])->get();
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