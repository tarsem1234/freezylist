<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContractToolController extends Controller
{

    public function contractTools()
    {

        return view('frontend.contract_tools.contract_tools');
    }
    public function questionsSetForSeller()
    {

        return view('frontend.contract_tools.questions_set_for_seller');
    }
    public function addSignersContractSaleSeller()
    {

        return view('frontend.contract_tools.add_signers_contract_sale_seller');
    }
    public function thankYouToSellerForAnswer()
    {

        return view('frontend.contract_tools.thank_you_to_seller_for_answer');
    }
    public function sellerPropertyConditionDisclosure()
    {

        return view('frontend.contract_tools.seller_property_condition_disclosure');
    }
    public function disclosureBySellerUpdate()
    {

        return view('frontend.contract_tools.disclosure_by_seller_update');
    }
    public function thankyouPd()
    {

        return view('frontend.contract_tools.thankyou_pd');
    }
}