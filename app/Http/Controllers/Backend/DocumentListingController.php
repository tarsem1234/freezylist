<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\State;
use App\Models\DocumentListing;

class DocumentListingController extends Controller {

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index() {
        $documents = DocumentListing::with('state')->latest()->get();

        return view('backend.document-listing.index', ['documents' => $documents]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create() {
        $states = State::get();

        return view('backend.document-listing.create', ['states' => $states]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request) {
        $this->validate($request, [
            'state' => 'required',
            'document' => 'required|mimes:pdf',
        ]);
        if(isset($request->timeshare_calender) && ($request->timeshare_calender == 1)
            && DocumentListing::where('state_id',config('constant.instructions'))->where('status',1)->exists()){
            return redirect()->back()->with('flash_danger','You have already uploaded timeshare document. If you want to add a new, please remove previous timeshare document first.');
        }
        $checkState = State::where('id', $request->state)->first();

        if ($checkState || config('constant.instructions')) {

            $state = new DocumentListing();
            $document = $request->document;
            $name   = $document->getClientOriginalName();
            $ifExists = DocumentListing::where('state_id',$request->state)->where('document',$name)->first();
            if($ifExists){

                $without_extension = pathinfo($name, PATHINFO_FILENAME);
                $ext = pathinfo($name, PATHINFO_EXTENSION);
                $name   = $without_extension.date('-Y-m-d-h-i-s.').$ext;
            }else{
                $name   = $document->getClientOriginalName();
            }
            $destinationPath = storage_path(config('constant.document_path'));

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            $document->move($destinationPath, $name);

            if($request->timeshare_calender){
                $state->status = $request->timeshare_calender;
            }
            $state->state_id = $request->state;
            $state->document = $name;
            if ($state->save()) {
                return redirect()->route('admin.document-listing.index')->with('flash_success', 'Document saved successfully.');
            }

            return redirect()->route('backend.industries.create')->with('flash_danger', 'Document not saved.');
        }

        return redirect()->back()->with('flash_warning', 'Please enter valid state.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id) {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id) {
//        if ($id) {
//            $states = State::get();
//            $document = DocumentListing::where('id', $id)->with('state')->first();
//
//            return view('backend.document-listing.create', ['document' => $document, 'states' => $states]);
//        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id) {
//        $this->validate($request, [
//            'state' => 'required',
//        ]);
//        if ($request->document) {
//            $this->validate($request, [
//                'document' => 'required|mimes:pdf',
//            ]);
//        }
//        $checkState = State::where('id', $request->state)->first();
//
//        if ($checkState) {
//            if ($request->document) {
//                $document = document_store($request->document);
//                $input['document'] = $document;
//            }
////        dd($request->all());
//            $input['state_id'] = $request->state;
//            if (DocumentListing::where('id', $id)->update($input)) {
//
//                return redirect()->route('admin.document-listing.index')->with('flash_success', 'Document listing updated successfully.');
//            }
//            return redirect()->back()->with('flash_warning', 'Document listing updation failed.');
//        }
//        return redirect()->back()->with('flash_warning', 'Please enter valid state.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id) {
        if (DocumentListing::where('id', $id)->delete()) {

            return response()->json(['success' => true, 'message' => 'Document listing deleted successfully'], 200);
        }

        return response()->json(['success' => true, 'message' => 'Document listing deletion failed'], 500);
//        return response(['success'=>false],500)->with('flash_danger', 'Document listing Deletion Failed.');
    }

}
