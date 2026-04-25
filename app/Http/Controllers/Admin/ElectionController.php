<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Election;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ElectionController extends Controller
{
    public function index()
    {
        $elections = Election::all();
        return view('admin.election', compact('elections'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date_date' => 'required|date',
            'start_date_time' => 'required|date_format:H:i',
            'end_date_date' => 'required|date',
            'end_date_time' => 'required|date_format:H:i',
        ]);

        $startDate = Carbon::createFromFormat('Y-m-d H:i', $request->start_date_date . ' ' . $request->start_date_time);
        $endDate = Carbon::createFromFormat('Y-m-d H:i', $request->end_date_date . ' ' . $request->end_date_time);

        Election::create([
            'title' => $request->title,
            'description' => $request->description,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);

        return redirect()->route('admin.election.index')->with('success', 'Election created successfully.');
    }

    public function update(Request $request, Election $election)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date_date' => 'required|date',
            'start_date_time' => 'required|date_format:H:i',
            'end_date_date' => 'required|date',
            'end_date_time' => 'required|date_format:H:i',
            'status' => 'nullable|string|in:pending,active,completed',
        ]);

        $startDate = Carbon::createFromFormat('Y-m-d H:i', $request->start_date_date . ' ' . $request->start_date_time);
        $endDate = Carbon::createFromFormat('Y-m-d H:i', $request->end_date_date . ' ' . $request->end_date_time);

        $election->update([
            'title' => $request->title,
            'description' => $request->description,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $request->status ?? $election->status,
        ]);

        return redirect()->route('admin.election.index')->with('success', 'Election updated successfully.');
    }

    public function destroy(Election $election)
    {
        $election->delete();

        return redirect()->route('admin.election.index')->with('success', 'Election deleted successfully.');
    }
}
