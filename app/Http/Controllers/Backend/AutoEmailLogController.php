<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//use Illuminate\Support\Facades\Storage;



class AutoEmailLogController extends Controller
{
    public function autoEmailLogs()
    {
        return view('backend.mail.auto_email_logs');
    }
}