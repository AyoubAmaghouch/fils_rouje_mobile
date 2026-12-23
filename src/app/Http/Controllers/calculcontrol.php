<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class calculcontrol extends Controller
{
    public function index()
    {
        return view('calculator', ['result' => null]);
    }

    public function sum(float $a, float $b): float
    {
        return $a + $b;
    }

    public function calculate(Request $request)
    {
        $validated = $request->validate([
            'first_number' => 'required|numeric',
            'second_number' => 'required|numeric',
        ]);

        $result = $this->sum(
            $validated['first_number'],
            $validated['second_number']
        );

        return view('calculator', compact('result'));
    }
}