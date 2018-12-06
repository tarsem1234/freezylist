<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Network;
use Illuminate\Http\Request;
use Auth;
use App\Models\Access\User\User;
use App\Models\ProfileRating;

class MessageController extends Controller {

    public function index() {
        $messages = Message::where('to_user_id', Auth::id())->orWhere('user_id',Auth::id())->with('fromUserInbox')->orderBy('created_at', 'desc')->get()->groupBy('user_id');
        return view('frontend.messages.index', compact('messages'));
    }

    public function conversation(Request $request, $id) {
        $id = decrypt($id);
        if (User::where('id', $id)->exists()) {
            $fromUser = User::find($id);
            if ($request->isMethod('post')) {
                $message = new Message;
                $message->user_id = Auth::id();
                $message->to_user_id = $id;
                $message->message = $request->get('message', '');
                $message->save();
                return redirect()->back()->withFlashSuccess("Message has been sent");
            }
            $messages = Message::where(function ($query) use($id) {
                        $query->where('user_id', $id)->where('to_user_id', Auth::id());
                    })->orWhere(function ($query) use($id) {
                        $query->where('user_id', Auth::id())->where('to_user_id', $id);
                    })->with('fromUser')->orderBy('created_at')->get();
            return view('frontend.messages.conversation', compact('messages', 'fromUser'));
        }
        return redirect()->back()->withFlashDanger('User is not in your network anymore');
    }

    public function areFriends($firstUser, $secondUser) {
        $friends = Network::where(function ($query) use($firstUser, $secondUser) {
                    $query->where('from_user_id', $firstUser)->where('to_user_id', $secondUser);
                })->orWhere(function ($query) use($firstUser, $secondUser) {
                    $query->where('to_user_id', $firstUser)->where('from_user_id', $secondUser);
                })
                ->where('status', 1)
                ->first();
        return $friends ? true : false;
    }

    public function rateUser(Request $request) {
        $rating = ProfileRating::where(['from_user_id' => Auth::id(), 'user_id' => $request->get('user_id')])->first() ?? new ProfileRating;
        $rating->review = $request->get('review', Null);
        $rating->user_id = $request->get('user_id', 0);
        $rating->rating = $request->get('rating', 0);
        $rating->from_user_id = Auth::id();
        $user = User::find($rating->user_id);
        if ($rating->save()) {
            return response(['rating' => $user->rating]);
        }
    }

    public function userReviews($id) {
        $user = User::find($id);
        if ($user) {
            return view('frontend.network_portal.reviews', ['ratings' => $user->ratings]);
        }
        return redirect()->back()->withFlashDanger("User not found");
    }

    public function composeNew(Request $request) {
        $allAssociates = Network::where(function($query) {
                    $query
                    ->where('from_user_id', Auth::id())
                    ->orWhere('to_user_id', Auth::id());
                })
                ->where('status', config('constant.inverse_network_request.accepted'))
                ->get();
        if ($request->isMethod('post')) {
            $message = new Message;
            $message->user_id = Auth::id();
            $message->to_user_id = $request->get('id');
            $message->message = $request->get('message', '');
            $message->save();
            return redirect()->back()->withFlashSuccess("Message has been sent");
        }
        $allAssociates = $allAssociates->map(function($network, $index) {
                    return ['id' => $network->associate->id, 'name' => getFullName($network->associate)];
                })->pluck('name', 'id');
        return view('frontend.messages.new', compact("allAssociates"));
    }

    public function delete($id) {
         $id = decrypt($id);
        if($id){
            Message::where(function($query) use($id){
                $query->where('user_id',Auth::id())->where('to_user_id',$id);
            })->orWhere(function($query) use($id){
                $query->where('user_id',$id)->where('to_user_id',Auth::id());
            })->forcedelete();

            return redirect()->route('frontend.messages.index');
        }
            return redirect()->back()->with(['flash_danger'=>'Something went wrong.']);
    }

}
