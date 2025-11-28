<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Programmertowheed\BdCourierFraudChecker\Courier\{Pathao, Steadfast, Redx};

Route::get('/' , function (Request $request) {
    $request->validate([
        'phone' => 'sometimes|regex:/^(01)[0-9]{9}$/'
    ], [
        'phone.regex' => 'Please enter a valid Bangladeshi phone number (11 digits, starting with 01).'
    ]);
    
    $results = [];
    if(!empty($request->phone)) {
        $steadfast = (new Steadfast())->steadfast($request->phone);
        $pathao = (new Pathao)->pathao($request->phone);
        $redx = (new Redx())->redx($request->phone);
        
        $results = [
            'Steadfast' => $steadfast,
            'Pathao' => $pathao,
            'RedX' => $redx
        ];
    }

    return response()->view('welcome', compact('results'));
});