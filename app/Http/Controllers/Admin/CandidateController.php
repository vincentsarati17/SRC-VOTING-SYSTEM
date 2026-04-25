<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Election;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CandidateController extends Controller
{
    public function index()
    {
        $candidates = Candidate::with('election')->get();
        $elections = Election::all();
        return view('admin.candidate', compact('candidates', 'elections'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'election_id' => 'required|exists:elections,id',
            'position' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'gender' => 'nullable|string',
            'year_of_study' => 'nullable|integer',
            'course_name' => 'nullable|string',
        ]);

        $path = null;
        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')->store('profile_images', 'public');
        }

        Candidate::create([
            'name' => $request->name,
            'election_id' => $request->election_id,
            'position' => $request->position,
            'bio' => $request->bio,
            'profile_image_path' => $path,
            'gender' => $request->gender,
            'year_of_study' => $request->year_of_study,
            'course_name' => $request->course_name,
        ]);

        return redirect()->route('admin.candidate.index')->with('success', 'Candidate created successfully.');
    }

    public function update(Request $request, Candidate $candidate)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'election_id' => 'required|exists:elections,id',
            'position' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'gender' => 'nullable|string',
            'year_of_study' => 'nullable|integer',
            'course_name' => 'nullable|string',
        ]);

        $path = $candidate->profile_image_path;
        if ($request->hasFile('profile_image')) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            $path = $request->file('profile_image')->store('profile_images', 'public');
        }

        $candidate->update([
            'name' => $request->name,
            'election_id' => $request->election_id,
            'position' => $request->position,
            'bio' => $request->bio,
            'profile_image_path' => $path,
            'gender' => $request->gender,
            'year_of_study' => $request->year_of_study,
            'course_name' => $request->course_name,
        ]);

        return redirect()->route('admin.candidate.index')->with('success', 'Candidate updated successfully.');
    }

    public function destroy(Candidate $candidate)
    {
        if ($candidate->profile_image_path) {
            Storage::disk('public')->delete($candidate->profile_image_path);
        }

        $candidate->delete();

        return redirect()->route('admin.candidate.index')->with('success', 'Candidate deleted successfully.');
    }
}
