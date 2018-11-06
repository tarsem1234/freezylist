<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MyDocumentsController extends Controller
{

    public function receivedDocuments()
    {
        return view('frontend.my_documents.my-received-document');
    }

    public function sentDocuments()
    {
        $offer = SaleOffer::where(function($query) {
            $query->orWhere('sender_id',Auth::id())->orWhere('owner_id',Auth::id());
        })->whereHas('property',function($type) {
            $type->where('property_type',config('constant.inverse_property_type.Sale'));
        })->where('buyer_signature',1)->where('seller_signature',1)->get();

        dd($offer);

        return view('frontend.my_documents.my-send-document');
    }

    public function receivedDocumentDetails()
    {
        return view('frontend.my_documents.documents-for-review-update');
    }

    public function receivedDocumentDetailsRent()
    {
        return view('frontend.my_documents.documents-for-review-update-rent');
    }

    public function sentDocumentDetails(Request $request)
    {
        dd($request->all());

        $offer = SaleOffer::where(function($query) use($request){
            $query->orWhere('sender_id',$request->offer_id)->orWhere('owner_id',$request->offer_id);
        })->whereHas('property',function($type) use($request){
            $type->where('property_type',$request->type);
        })->first();

        if($offer){
            $offer = $offer->where('');
        }

        return view('frontend.my_documents.documents-for-download-by-owner');
    }

    public function downloadDocument()
    {
        return view('frontend.my_documents.documents-for-review-update-by-owner');
    }
    public function myDocuments()
    {
        return view('frontend.my_documents.documents-for-review-update-by-owner');
    }
}