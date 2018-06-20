<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{

    public function index()
    {
        $messages = Message::where('from_user_id',Auth::id())->latest()->get();
//        dump($messages->toArray());
//        $count = 10;
        return view('frontend.message.index', compact('messages', 'count'));
    }

    public function signleMessage()
    {
        return view('frontend.message.single');
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $data = $request->all();

        $message               = new Message();
        $message->from_user_id = Auth::id();
        $message->to_user_id   = $data['message_to'];
        $message->message      = $data['message'];
        $message->save();
    }

    public function show($id)
    {
//        $message = Message::where('id', $id)->first();
//        dump($message->toArray());
//        return view('frontend.message.show', compact('message'));
    }

    public function edit(Message $message)
    {
        //
    }

    public function update(Request $request, Message $message)
    {
        //
    }

    public function destroy(Message $message)
    {
        //
    }
}