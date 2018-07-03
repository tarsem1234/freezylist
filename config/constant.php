<?php
return[
    'property_image_path' => '/uploads/',
    'document_path' => '/documents/',
    'interests' => [
        0 => 'Buying',
        1 => 'Selling',
        2 => 'Renting',
        3 => 'Leasing',
        4 => 'Timeshare rentals',
    ],
    'inverse_interests' => [
        'Buying' => 0,
        'Selling' => 1,
        'Renting' => 2,
        'Leasing' => 3,
        'Timeshare rentals' => 4,
    ],
    'share_profile' => [
        1 => 'Yes',
        0 => 'No',
    ],
    'inverse_share_profile' => [
        'Yes' => 1,
        'No' => 0,
    ],
    'loan_status' => [
        0 => 'Not Approved',
        1 => 'Pre-approved',
        2 => 'Pre-qualified',
    ],
    'inverse_loan_status' => [
        'Not Approved' => 0,
        'Pre-approved' => 1,
        'Pre-qualified' => 2,
    ],
    'user_type' => [
        1 => 'Administrator',
        2 => 'Business',
        3 => 'User',
    ],
    'inverse_user_type' => [
        'Administrator' => 1,
        'Business' => 2,
        'User' => 3,
    ],
    'industry' => [
        0 => 'Title & Settlement (Closing)',
        1 => 'Attorney',
        2 => 'Consultants & Administrative',
        3 => 'Transaction Coordinator',
        4 => 'Inspection',
        5 => 'Surveyors',
        6 => 'Engineering',
        7 => 'Insurance',
        8 => 'Warranty',
        9 => 'Landscaping',
        10 => 'Arborist (Tree Service)',
        11 => 'Accounting & Tax',
        12 => 'Marketing',
        13 => 'Home Contractor',
        14 => 'Property Management',
        15 => 'Background/Credit Check',
        16 => 'Appraiser',
        17 => 'Mortgage and Lending',
    ],
    'area_of_service' => [
        1 => '10 Miles',
        2 => '25 Miles',
        3 => '50 Miles',
        4 => '100 Miles',
    ],
    'inverse_area_of_service' => [
        '10 Miles' => 1,
        '25 Miles' => 2,
        '50 Miles' => 3,
        '100 Miles' => 4,
    ],
    'property_type' => [
        1 => 'Rent',
        2 => 'Sale',
        3 => 'Vacation',
    ],
    'inverse_property_type' => [
        'Rent' => 1,
        'Sale' => 2,
        'Vacation' => 3,
    ],
    'pets_welcome' => [
        1 => 'Yes',
        0 => 'No',
    ],
    'inverse_pets_welcome' => [
        'Yes' => 1,
        'No' => 0,
    ],
    'display_phone' => [
        1 => 'Yes',
        0 => 'No',
    ],
    'inverse_display_phone' => [
        'Yes' => 1,
        'No' => 0,
    ],
    'agree' => [
        1 => 'Yes',
        0 => 'No',
    ],
    'inverse_agree' => [
        'Yes' => 1,
        'No' => 0,
    ],
    'point_based_timeshare' => [
        1 => 'Yes',
        0 => 'No',
    ],
    'inverse_point_based_timeshare' => [
        'Yes' => 1,
        'No' => 0,
    ],
    'lock_out_unit' => [
        1 => 'Yes',
        0 => 'No',
    ],
    'inverse_lock_out_unit' => [
        'Yes' => 1,
        'No' => 0,
    ],
    'variable' => [
        1 => 'Yes',
        0 => 'No',
    ],
    'inverse_variable' => [
        'Yes' => 1,
        'No' => 0,
    ],
    'exchange_timeshare' => [
        1 => 'Yes',
        0 => 'No',
    ],
    'inverse_exchange_timeshare' => [
        'Yes' => 1,
        'No' => 0,
    ],
    'rental_price_negotiable' => [
        1 => 'Yes',
        0 => 'No',
    ],
    'inverse_rental_price_negotiable' => [
        'Yes' => 1,
        'No' => 0,
    ],
    'is_available_for_sale' => [
        1 => 'Yes',
        0 => 'No',
    ],
    'inverse_is_available_for_sale' => [
        'Yes' => 1,
        'No' => 0,
    ],
    'vacation_property_type' => [
        1 => 'Timeshare',
        2 => 'Owner Property',
    ],
    'inverse_vacation_property_type' => [
        'Timeshare' => 1,
        'Owner Property' => 2,
    ],
    'ownership_type' => [
        1 => 'Deed',
        2 => 'Lease',
        3 => 'Points',
    ],
    'inverse_ownership_type' => [
        'Deed' => 1,
        'Lease' => 2,
        'Points' => 3,
    ],
    'basement' => [
        1 => 'Finished',
        2 => 'Partially finished',
        3 => 'Unfinished',
        4 => 'None',
    ],
    'inverse_basement' => [
        'Finished' => 1,
        'Partially finished' => 2,
        'Unfinished' => 3,
        'None' => 4,
    ],
    'available_weeks' => [
        1 => 'Sunday',
        2 => 'Monday',
        3 => 'Tuesday',
        4 => 'Wednesday',
        5 => 'Thursday',
        6 => 'Friday',
        7 => 'Saturday',
    ],
    'inverse_available_weeks' => [
        'Sunday' => 1,
        'Monday' => 2,
        'Tuesday' => 3,
        'Wednesday' => 4,
        'Thursday' => 5,
        'Friday' => 6,
        'Saturday' => 7,
    ],
    'home_type' => [
        1 => 'Single Family Home',
        2 => 'Condominium',
        3 => 'Modular',
        4 => 'Townhouse',
        5 => 'Multi-Family',
        6 => 'Coop Unit',
        7 => 'Vacant Land',
        7 => 'Other',
    ],
    'inverse_home_type' => [
        'Single Family Home' => 1,
        'Condominium' => 2,
        'Modular' => 3,
        'Townhouse' => 4,
        'Multi-Family' => 5,
        'Coop Unit' => 6,
        'Vacant Land' => 7,
        'Other' => 7,
    ],
    'lease_terms_available' => [
        1 => 'Month-To-Month',
        2 => '< 6 Months',
        3 => '6 - 12 Months',
        4 => '> 1 Year',
    ],
    'inverse_lease_terms_available' => [
        'Month-To-Month' => 1,
        '< 6 Months' => 2,
        '6 - 12 Months' => 3,
        '> 1 Year' => 4,
    ],
    'session_question_type' => [
        1 => 'Radio',
        2 => 'Checkbox',
    ],
    'inverse_session_question_type' => [
        'Radio' => 1,
        'Checkbox' => 2,
    ],
    'closing_cost_requested' => [
        1 => 'Yes',
        0 => 'NO',
    ],
    'inverse_closing_cost_requested' => [
        'Yes' => 1,
        'No' => 0,
    ],
    'any_contingencies' => [
        1 => 'Yes',
        0 => 'NO',
    ],
    'inverse_any_contingencies' => [
        'Yes' => 1,
        'No' => 0,
    ],
    'qualification_documents' => [
        1 => 'Pre Qualified',
        2 => 'Pre Approved',
        3 => 'Not Approved',
        4 => 'Cash Buyer',
    ],
    'inverse_qualification_documents' => [
        'Pre Qualified' => 1,
        'Pre Approved' => 2,
        'Not Approved' => 3,
        'Cash Buyer' => 4,
    ],
    'offer_status' => [
        0 => 'pending',
        1 => 'accepted',
    ],
    'inverse_offer_status' => [
        'pending' => 0,
        'accepted' => 1,
    ],
    'network_request' => [
        0 => 'pending',
        1 => 'accepted',
    ],
    'inverse_network_request' => [
        'pending' => 0,
        'accepted' => 1,
    ],
    'signer_status' => [
        0 => 'Inactive',
        1 => 'Active',
    ],
    'inverse_signer_status' => [
        'Inactive' => 0,
        'Active' => 1,
    ],
];

