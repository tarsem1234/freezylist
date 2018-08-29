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

class ContractToolTenantController extends Controller
{

    public function thankyouForRentOffer()
    {
        return view('frontend.contract_tools.rent.tenant.thankyou_for_rent_offer');
    }

    public function questionSetForTenant()
    {
        return view('frontend.contract_tools.rent.buyer.question_set_for_tenant');
    }

    public function addSignersContractRentTenant()
    {
        return view('frontend.contract_tools.rent.buyer.add_signers_contract_rent_tenant');
    }

    public function summaryKeyTermsForTenant()
    {
        return view('frontend.contract_tools.rent.buyer.summary_key_terms_for_tenant');
    }

    public function thankYouForReviewSummaryKeyTerms()
    {
        return view('frontend.contract_tools.rent.buyer.thank_you_for_review_summary_key_terms');
    }

    public function disclosuresRentContractToolReviewTenant()
    {
        return view('frontend.contract_tools.rent.buyer.disclosures_rent_contract_tool_review_tenant');
    }

    public function thankyouDiscloserToolTenant()
    {
        return view('frontend.contract_tools.rent.buyer.thankyou_discloser_tool_tenant');
    }

    public function leaseAgreementReviewTenant()
    {
        return view('frontend.contract_tools.rent.buyer.lease_agreement_review_tenant');
    }

    public function thankyouLeaseAgreementTenant()
    {
        return view('frontend.contract_tools.rent.buyer.thankyou_lease_agreement_tenant');
    }
}