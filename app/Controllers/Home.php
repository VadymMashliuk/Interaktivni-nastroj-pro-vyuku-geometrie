<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('domovskaStranka');
    }

    public function ctverec()
    {
        return view('ctverec');
    }
    public function obdelnik()
    {
        return view('obdelnik');
    }
    public function kruh()
    {
        return view('kruh');
    }
    public function lichobeznik()
    {
        return view('lichobeznik');
    }
    public function rovnobeznik()
    {
        return view('rovnobeznik');
    }
    public function kosoctverec()
    {
        return view('kosoctverec');
    }
    public function pravidelnyMnohouhelnik()
    {
        return view('pravidelnyMnohouhelnik');
    }

    public function krychle()
    {
        return view('krychle');
    }
    public function obdelnikovyRovnobeznosten()
    {
        return view('obdelnikovyRovnobeznosten');
    }
    public function valec()
    {
        return view('valec');
    }
    public function kuzel()
    {
        return view('kuzel');
    }
    public function koule()
    {
        return view('koule');
    }
    public function jehlan()
    {
        return view('jehlan');
    }
    public function hranol()
    {
        return view('hranol');
    }
}
