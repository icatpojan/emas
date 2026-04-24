<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\MyTestMail;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{

    public function index()
    {

        $details = [
            'title' => 'WOI ANJG',
            'body' => '<h1>anjim bet lu</h1>'
        ];

        Mail::to('irsyad.fzn7@gmail.com')->send(new MyTestMail($details));

        dd("Email sudah terkirim.");
    }
}
