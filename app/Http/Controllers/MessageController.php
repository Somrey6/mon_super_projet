<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;

class MessageController extends Controller
{

    public function store(Request $request)
    {

        Message::create([

            'name'=>$request->name,
            'email'=>$request->email,
            'message'=>$request->message

        ]);

        return redirect('/');

    }


    public function index()
    {

        $messages = Message::all();

        return view('messages', compact('messages'));

    }

}
