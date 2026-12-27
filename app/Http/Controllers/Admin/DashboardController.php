<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Fact;
use App\Models\Hypothesis;
use App\Models\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalFacts' => Fact::count(),
            'totalHypotheses' => Hypothesis::count(),
            'totalRules' => Rule::count(),
            'rulesNeedingValidation' => Rule::where('needs_expert_validation', true)->count(),
            'totalConsultations' => Consultation::count(),
            'recentConsultations' => Consultation::latest()->take(5)->get(),
        ]);
    }
}
