<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MyDocumentsController extends Controller
{

    public function receivedDocuments()
    {
        return view('frontend.my_documents.my-received-document');
    }

    public function sentDocuments()
    {
        return view('frontend.my_documents.my-send-document');
    }

    public function receivedDocumentDetails()
    {
        return view('frontend.my_documents.documents-for-review-update');
    }

    public function receivedDocumentDetailsRent()
    {
        return view('frontend.my_documents.documents-for-review-update-rent');
    }

    public function sentDocumentDetails()
    {
        return view('frontend.my_documents.documents-for-download-by-owner');
    }

    public function downloadDocument()
    {
        return view('frontend.my_documents.documents-for-review-update-by-owner');
    }
    public function myDocuments()
    {
        return view('frontend.my_documents.documents-for-review-update-by-owner');
    }
}