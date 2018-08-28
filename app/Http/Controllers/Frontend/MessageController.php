<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Network;
use Illuminate\Http\Request;
use Auth;
use App\Models\Access\User\User;

class MessageController extends Controller {

    public function index() {
        $messages = Auth::User()->messages()->with('fromUser')->orderBy('created_at', 'desc')->get()->groupBy('user_id');
        return view('frontend.messages.index', compact('messages'));
    }

    public function conversation(Request $request, $id) {
        $id = decrypt($id);
        if ($this->areFriends($id, Auth::id())) {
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
                    })->with('fromUser')->get();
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
        dd($request->all());
    }

}
