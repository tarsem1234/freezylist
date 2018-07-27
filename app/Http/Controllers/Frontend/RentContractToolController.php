<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RentContractToolController extends Controller
{
    public function contractToolsRent()
    {

        return view('frontend.contract_tools.rent.contract_tools_rent');
    }
    public function questionsToLandlord()
    {

        return view('frontend.contract_tools.rent.questions_to_landlord');
    }
    public function addSignersContractRentLandlord()
    {
        return view('frontend.contract_tools.rent.add-signers-contract-rent-landlord');
    }
    public function thankYouToLandlordForAnswer()
    {
        return view('frontend.contract_tools.rent.thank_you_to_landlord_for_answer');
    }
    public function disclosuresRentContractTool()
    {
        return view('frontend.contract_tools.rent.disclosures_rent_contract_tool');
    }
    public function thankyouDiscloserTool()
    {
        return view('frontend.contract_tools.rent.thankyou_discloser_tool');
    }
    public function leaseAgreement()
    {
        return view('frontend.contract_tools.rent.lease_agreement');
    }
    public function thankyouLeaseAgreementLandlord()
    {
        return view('frontend.contract_tools.rent.lease-agreement');
    }


    // rent buyer

}
