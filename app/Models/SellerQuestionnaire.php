<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SellerQuestionnaire extends Model
{
    use SoftDeletes;
    
    protected $table = "questions_seller";

    protected $fillable = [
        'user_id',
        'offer_id',
        'earnest_money',
        'amount_for_earnest_money',
        'where_funds_deposited',
        'household_items',
        'real_estate_agent',
        'real_estate_firm_name',
        'commission',
        'agent_name',
        'agent_phone',
        'houseowners_associations',
        'date_of_occupancy',
        'require_time',
        'property_vacant_date',
        'joint_cowners',
        'partners'
        ];
    
    public function saleOffer() {
        return $this->belongsTo('App\Models\SaleOffer');
    }
    public function rentOffer() {
        return $this->belongsTo('App\Models\RentOffer');
    }
}
