<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Frontend\OfferRequest;
use App\Models\Offer;
use App\Models\Access\User\User;
use Auth;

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

    public function makeOffer()
    {
        return view('frontend.offer.make_offer');
    }

    public function saveOffer(OfferRequest $request)
    {
//        dd($request->all());

        $data = $request->all();

        $offer = new Offer();

        $offer->tentative_offer_price  = $data['tentative_offer_price'];
        $offer->property_id            = 7;
        $offer->sender_id              = 59;
        $offer->owner_id               = 60;
        $offer->type                   = config('constant.inverse_property_type.Sale');
        $offer->agree                  = 1;
        $offer->tentative_offer_price  = $data['tentative_offer_price'];
        $offer->percentage_of_price    = $data['percentage_of_price'];
        $offer->fixed_amount           = $data['fixed_amount'];
        $offer->any_contingencies      = config('constant.inverse_any_contingencies.'.$data['any_contingencies']);
        $offer->contingencies_explain  = $data['contingencies_explain'];
        $offer->qualification_document = config('constant.inverse_qualification_documents.'.$data['qualification_documents']);
        $offer->source_of_cash         = $data['source_of_cash'];
        $offer->optional_message       = $data['optional_message'];

        if ($data['userfile']) {

            $docPath         = document_store($data['userfile']);
            $offer->doc_path = $docPath;
        }

        if ($offer->save()) {
            dd('s');
        }
        dd('f');

//        if ($data['tentative_offer_price']) {
//            $offer->tentative_offer_price = $data['tentative_offer_price'];
//        }
//        if ($data['percentage_of_price']) {
//            $offer->percentage_of_price = $data['percentage_of_price'];
//        }
//        if ($data['fixed_amount']) {
//            $offer->fixed_amount = $data['fixed_amount'];
//        }
//        if ($data['any_contingencies']) {
//            $offer->any_contingencies = $data['any_contingencies'];
//        }
//        if ($data['contingencies_explain']) {
//            $offer->contingencies_explain = $data['contingencies_explain'];
//        }
//        if ($data['percentage_of_price']) {
//            $offer->qualification_documents = $data['qualification_documents'];
//        }
//        if ($data['source_of_cash']) {
//            $offer->source_of_cash = $data['source_of_cash'];
//        }
//        if ($data['optional_message']) {
//            $offer->optional_message = $data['optional_message'];
//        }

        return view('frontend.offer.make_offer');
    }

    public function sentOffers()
    {
        $offers = Offer::where('sender_id',Auth::id())->with(['property','property_owner_user'=>function($query){
            $query->with('user_profile')->with('business_profile');
        }])->get();

//        dd($offered->toArray());
        
        return view('frontend.offer.offer_send_details',['offers'=>$offers]);
    }

    public function viewOffers(Request $request)
    {
//        dd($request->toArray());

        $owner = User::where('id',$request->owner_id)->with('user_profile')->with('business_profile')->first();
//        dump($owner->toArray());
        $offer = Offer::where('id',$request->offer_id)->first();
//        dd($offer->toArray());

        return view('frontend.offer.offer_view',['offer'=>$offer,'owner'=>$owner]);
    }
}