<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class BenefitController extends Controller
{
    public function index()
    {
        $order = [
            'UNEMPLOYMENT',
            'SICKNESS',
            'MATERNITY',
            'CHILD_ALLOWANCE',
            'OLD_AGE',
            'DISABILITY',
            'DEATH',
        ];

        $benefits = DB::table('benefits')
            ->where('is_active', 1)
            ->get()
            ->sortBy(function ($benefit) use ($order) {
                return array_search($benefit->benefit_code, $order);
            })
            ->values();

        return view('benefits.index', compact('benefits'));
    }
}