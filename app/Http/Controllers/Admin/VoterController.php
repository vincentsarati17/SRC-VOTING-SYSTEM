<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class VoterController extends Controller
{
    public function index()
    {
        $voters = Student::latest()->paginate(10);
        return view('admin.voter', compact('voters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_number' => 'required|unique:students',
            'first_name' => 'required',
            'last_name' => 'required',
            'gender' => 'required|in:Male,Female,Non-Binary,Other',
            'date_of_birth' => 'required|date',
            'course' => 'required',
            'address' => 'required',
        ]);

        $data = $request->all();
        $data['password'] = Hash::make('password'); // Default password

        Student::create($data);

        return redirect()->route('admin.voter')->with('success', 'Voter added successfully.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:10240',
        ]);

        $file = $request->file('csv_file');
        $fileContents = file($file->getPathname());

        foreach ($fileContents as $key => $line) {
            if ($key == 0) {
                continue;
            } // Skip header row
            $data = str_getcsv($line);

            Student::create([
                'student_number' => $data[0],
                'first_name' => $data[1],
                'last_name' => $data[2],
                'gender' => $data[3],
                'date_of_birth' => $data[4],
                'course' => $data[5],
                'address' => $data[6],
                'password' => Hash::make('password') // Default password
            ]);
        }

        return redirect()->route('admin.voter')->with('success', 'Voters imported successfully.');
    }

    public function update(Request $request, Student $voter)
    {
        $request->validate([
            'student_number' => 'required|unique:students,student_number,' . $voter->id,
            'first_name' => 'required',
            'last_name' => 'required',
            'gender' => 'required',
            'date_of_birth' => 'required|date',
            'course' => 'required',
            'address' => 'required',
        ]);

        $voter->update($request->all());

        return redirect()->route('admin.voter')->with('success', 'Voter updated successfully.');
    }

    public function destroy(Student $voter)
    {
        $voter->delete();

        return redirect()->route('admin.voter')->with('success', 'Voter deleted successfully.');
    }

    public function block(Student $voter)
    {
        $voter->update(['status' => 'blocked']);

        return redirect()->route('admin.voter')->with('success', 'Voter blocked successfully.');
    }

    public function unblock(Student $voter)
    {
        $voter->update(['status' => 'active']);

        return redirect()->route('admin.voter')->with('success', 'Voter unblocked successfully.');
    }

    public function export()
    {
        $voters = Student::all();
        $pdf = Pdf::loadView('admin.voters-pdf', compact('voters'));
        return $pdf->download('voters-list.pdf');
    }
}
