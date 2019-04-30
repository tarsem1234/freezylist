<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\AvailabilityConfirmation;
use App\Models\Access\User\User;
use App\Models\PropertyAvailability;

class TestController extends Controller {

    public function index() {
        $from = User::find(1);
        $to = User::find(54);
        $avl = PropertyAvailability::find(1);
        Mail::to($to)->send(new AvailabilityConfirmation($avl, $from));
        die('HERE');
    }

}
