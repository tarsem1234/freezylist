<?php

namespace App\Http\Middleware;

use Closure;
use Session;

class CheckSessionHasOfferValues
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if(!Session::get('OFFER')){
            return redirect()->route('frontend.recieved.offers');
        }
//	else{
////	$property  = Session::get('PROPERTY');
//        $offerSession = Session::get('OFFER');
////	Property::where('id', Session::get('PROPERTY'))
////                        ->where('user_id', Auth::id());
////	$property = \App\Models\Property:: where('id',$offerSession['offer_id']);
//        $Signatures = \App\Models\Signature::where('offer_id', $offerSession['offer_id']);
//	if(!empty($Signatures)){
//	    return redirect()->route('frontend.index');
//	}
//	}
        return $next($request);
    }
}
