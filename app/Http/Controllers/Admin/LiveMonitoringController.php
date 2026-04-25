<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\Student;
use Illuminate\Http\Request;

class LiveMonitoringController extends Controller
{
    public function index()
    {
        $candidates = Candidate::with('votes')->get();
        $positions = $candidates->groupBy('position');

        return view('admin.live-monitoring', compact('positions'));
    }

    public function results()
    {
        $elections = Election::with('candidates.votes')->get();
        $students = Student::all();
        $totalVoters = $students->count();
        $votedCount = $students->where('has_voted', true)->count();

        $voterTurnout = $totalVoters > 0 ? ($votedCount / $totalVoters) * 100 : 0;

        return view('admin.live-results', compact('elections', 'totalVoters', 'votedCount', 'voterTurnout'));
    }

    public function data()
    {
        $candidates = Candidate::with('votes')->get();
        $positions = $candidates->groupBy('position');

        return response()->json($positions);
    }
}
