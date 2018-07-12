<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Frontend\OfferRequest;
use App\Models\SaleOffer;
use App\Models\CounterSaleOffer;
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

    public function makeSaleOffer()
    {
        return view('frontend.offer.make_sale_offer');
    }
    public function makeRentOffer()
    {
        return view('frontend.offer.make_rent_offer');
    }

    public function saveOffer(OfferRequest $request)
    {
//        dd($request->all());

        $data = $request->all();

        $offer = new Offer();

        $offer->tentative_offer_price = $data['tentative_offer_price'];
        $offer->property_id           = 7;
        $offer->sender_id             = Auth::id();
        $offer->owner_id              = 60;
        $offer->type                  = config('constant.inverse_property_type.Sale');
        $offer->agree                 = 1;
        $offer->percentage_of_price   = $data['percentage_of_price'];
        $offer->fixed_amount          = $data['fixed_amount'];
        $offer->contingencies_explain = $data['contingencies_explain'];
        $offer->source_of_cash        = $data['source_of_cash'];
        $offer->optional_message      = $data['optional_message'];

        if (isset($data['any_contingencies'])) {
            $offer->any_contingencies = config('constant.inverse_any_contingencies.'.$data['any_contingencies']);
//            $offer->any_contingencies = $data['any_contingencies'];
        }

        if (isset($data['closing_cost_requested'])) {
            $offer->closing_cost_requested = config('constant.inverse_closing_cost_requested.'.$data['closing_cost_requested']);
        }
        if (isset($data['qualification_document'])) {
            $offer->qualification_document = config('constant.inverse_qualification_documents.'.$data['qualification_documents']);
        }
        if (isset($data['userfile'])) {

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
//        if ($data['contingencies_explain']) {
//            $offer->contingencies_explain = $data['contingencies_explain'];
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
        if (Auth::check()) {
            $offers = SaleOffer::where('sender_id', Auth::id())->with(['property', 'property_owner_user' => function($query) {
                        $query->with('user_profile')->with('business_profile');
                    }])->get();

//        dd($offered->toArray());

            return view('frontend.offer.offer_send_details',
                ['offers' => $offers]);
        }
    }

    public function sentViewOffer(Request $request)
    {
//        dd($request->toArray());

        if (Auth::check()) {
            $owner = User::where('id', $request->owner_id)->with('user_profile')->with('business_profile')->first();
//        dump($owner->toArray());
            $offer = SaleOffer::where('id', $request->offer_id)->with('sale_counter_offers')->first();
//            dd($offer->toArray());

            return view('frontend.offer.sent_offer_view',
                ['offer' => $offer, 'owner' => $owner]);
        }
    }

    public function recievedViewOffer(Request $request)
    {
//        dd($request->toArray());

        if (Auth::check()) {
            $owner = User::where('id', $request->owner_id)->with('user_profile')->with('business_profile')->first();
//        dump($owner->toArray());
            $offer = SaleOffer::where('id', $request->offer_id)->with('sale_counter_offers')->first();
//            dd($offer->toArray());

            return view('frontend.offer.recieved_offer_view',
                ['offer' => $offer, 'owner' => $owner]);
        }
    }

    public function viewOffers(Request $request)
    {
//        dd($request->toArray());

        if (Auth::check()) {
            $owner = User::where('id', $request->owner_id)->with('user_profile')->with('business_profile')->first();
//        dump($owner->toArray());
            $offer = SaleOffer::where('id', $request->offer_id)->with('sale_counter_offers')->first();
//            dd($offer->toArray());

            return view('frontend.offer.offer_view',
                ['offer' => $offer, 'owner' => $owner]);
        }
    }

    public function recievedOffers()
    {
        if (Auth::check()) {
            $offers = SaleOffer::where('owner_id', Auth::id())->with(['property', 'property_sender_user' => function($query) {
                        $query->with('user_profile')->with('business_profile');
                    }])->get();

//        dd($offers->toArray());

            return view('frontend.offer.offer_recieved_details',
                ['offers' => $offers]);
        }
    }

    public function acceptOffer(Request $request)
    {
//        dd($request->all());
        if (Auth::check()) {
            SaleOffer::where('id', $request->id)->where('owner_id', Auth::id())
                ->update(['status' => config('constant.inverse_offer_status.accepted')]);
//        dd($offers->toArray());
        }
        return redirect()->back()->withFlashMessage('Owner accepts the offer.');
    }

    public function rejectOffer($id)
    {
        if (Auth::check()) {
            if (SaleOffer::where('id', $id)->delete()) {

                return redirect()->route('frontend.recieved.offers')->withFlashMessage('Offer has been rejected.');
            }
            return redirect()->back()->withFlashMessage('Offer not rejected.');
        }
    }

    public function counterOffer(Request $request)
    {
//        dd($request->all());
        if (Auth::check()) {

            $counterOffer = new CounterSaleOffer();

            $counterOffer->property_id         = $request->property_id;
            $counterOffer->offer_id            = $request->offer_id;
            $counterOffer->counter_offer_price = $request->offer_price;
            $counterOffer->owner_id            = $request->owner_id;
            $counterOffer->buyer_id            = Auth::id();
            $counterOffer->status              = config('constant.inverse_counter_offer_status.counter');
            if ($counterOffer->save()) {

                return redirect()->back()->withFlashMessage('Offer has been accepted.');
            }
            return redirect()->back()->withFlashMessage('Offer not accepted.');
//        dd($offers->toArray());
        }
    }

    public function acceptCounterOffer($id)
    {
        if (Auth::check() && $id) {
            if (CounterSaleOffer::where('id', $id)->where('owner_id', Auth::id())
                    ->update(['status' => config('constant.inverse_counter_offer_status.accepted')])) {

                return redirect()->route('frontend.recieved.offers')->withFlashMessage('Offer has been rejected.');
            }
            return redirect()->back()->withFlashMessage('Offer not rejected.');
        }
    }

    public function rejectCounterOffer($id)
    {
        if (Auth::check() && $id) {
            if (CounterSaleOffer::where('id', $id)->delete()) {

                return redirect()->route('frontend.recieved.offers')->withFlashMessage('Offer has been rejected.');
            }
            return redirect()->back()->withFlashMessage('Offer not rejected.');
        }
    }
}