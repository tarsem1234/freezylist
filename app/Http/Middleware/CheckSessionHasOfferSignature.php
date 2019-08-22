<?php

namespace App\Http\Middleware;

use Closure;
use Session;

class CheckSessionHasOfferSignature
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
        if(Session::get('OFFER')){
         
        $offerSession = Session::get('OFFER');
        $Signatures = \App\Models\Signature::where('offer_id', $offerSession['offer_id'])->where('affix_status',1)->first();
        $rentSignatures = \App\Models\RentSignature::where('offer_id', $offerSession['offer_id'])->where('affix_status',1)->where('state_id','<>',0)->first();
//	dd($Signatures);
	if(!empty($Signatures) || !empty($rentSignatures)){
	    return redirect()->route('frontend.user.dashboard')->with('flash_success', 'You can\'t Access the contract tool.');
	}
	}
        return $next($request);
    }
}
