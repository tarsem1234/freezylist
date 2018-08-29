<?php

namespace App\Http\Controllers\Frontend\ContractTools;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Frontend\BuyerQuestionnaireRequest;
use App\Http\Requests\Frontend\QuestionsSellerPostClosingRequest;
use App\Http\Requests\Frontend\PropertyConditionDisclaimerRequest;
use App\Models\Signer;
use App\Models\LeadBasedPaintHazards;
use App\Models\Property;
use App\Models\PropertyConditionDisclaimer;
use App\Models\SaleOffer;
use App\Models\RentOffer;
use App\Models\UpdateSaleAgreementBysellerContract;
use App\Models\BuyerQuestionnaire;
use App\Models\QuestionSellerPostClosing;
use App\Models\Signature;
use Session;
use Auth;
use Carbon\Carbon;

class ContractToolLandlordController extends Controller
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
        return view('frontend.contract_tools.rent.thankyou_lease_agreement_landlord');
    }
}