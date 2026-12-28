<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contacts;

class ContactController extends Controller
{
    // お問い合わせ入力画面
    public function index()
    {
        return view('contact.index');
    }

    // お問い合わせ確認画面
    public function confirm(ContactRequest $request)
    {
        $validated = $request->validated();
        
        return view('contact.confirm',compact('validated'));

    }

    // お問い合わせ送信処理
    public function send(ContactRequest $request)
    {
        $contact = Contacts::create($request->validated());
        
        return view('contact.send',compact('contact'));
    }

}
