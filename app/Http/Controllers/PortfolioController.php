<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\Portfolio;

class PortfolioController extends Controller
{
    public function index()
    {
        // Ambil user utama (id=1)
        $user = User::find(1);

        // Ambil data lain yang berelasi dengan user ini
        $educations = Education::where('user_id', 1)->get();
        $experiences = Experience::where('user_id', 1)->get();
        $skills = Skill::where('user_id', 1)->get();
        $portfolios = Portfolio::where('user_id', 1)->get();

        return view('cv', compact(
            'user',
            'educations',
            'experiences',
            'skills',
            'portfolios'
        ));
    }
}