<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Access\User\User;
use App\Models\Signer;
use App\Notifications\Frontend\Auth\SenderNeedsConfirmation;
use Auth;

class SignerController extends Controller
{

    public function index()
    {
        $signers = Signer::where('from_user_id', Auth::id())->with(['invited_users' => function($query) {
                    $query->with('user_profile', 'business_profile');
                }])->get();

//        dd($signers->toArray());
        return view('frontend.signer.index', compact('signers'));
    }

    public function create()
    {

        return view('frontend.signer.create');
    }

    public function store(Request $request)
    {

        $this->validate($request,
            [
            'name' => 'required',
            'email' => 'required|email',
        ]);

        $exists = User::where('email', $request->email)->first();

        if ($exists && $exists->id != Auth::id()) {
            $signer                    = new Signer();
            $signer->from_user_id      = Auth::id();
            $signer->invited_user_id   = $exists->id;
            $signer->name              = $request->name;
            $signer->status            = config('constant.inverse_signer_status.Inactive');
            $signer->email             = $request->email;
            $signer->confirmation_code = md5(uniqid(mt_rand(), true));

            if ($signer->save()) {

                $signer->notify(new SenderNeedsConfirmation($signer->confirmation_code));

                return redirect()->route('frontend.signer.index')->with('flash_success',
                        'Signer saved successfully.');
            }

            return redirect()->route('frontend.signer.index')->with('flash_warning',
                    'Signer did not saved.');
        }

        return redirect()->back()->with('flash_warning',
                'Please enter a valid Email Address.');

        dd($exists);
    }

    public function resendActivation($id)
    {
        dd($id);
    }

    public function accountConfirm($token)
    {
        if (Auth::check()) {
            $isConfirmed = Signer::where('confirmation_code', $token)->first();

            if ($isConfirmed) {
                $input['status'] = config('constant.inverse_signer_status.Active');
                Signer::where('id', $isConfirmed->id)->update($input);

                return redirect()->route('frontend.signer.index')->with('flash_success',
                        'Signer activation successfully.');
            }
            
            return redirect()->route('frontend.signer.index')->with('flash_success',
                    'Signer activation failed.');
        }
            return redirect()->route('frontend.index')->with('flash_success',
                    'Something went wrong, please try later.');
    }

    public function deleteSigner($id)
    {
        if (Signer::where('id', $id)->delete()) {

            return response()->json(['success' => true, 'message' => 'Signer deleted successfully'],
                    200);
//            return redirect()->route('admin.industries.index')->with('flash_success',
//                    'Industry deleted successfully.');
        }

        return response()->json(['success' => true, 'message' => 'Signer Deletion Failed'],
                500);
    }
}