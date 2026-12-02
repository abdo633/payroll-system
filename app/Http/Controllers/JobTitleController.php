<?php

namespace App\Http\Controllers;

use App\Models\JobTitle;
use Illuminate\Http\Request;

class JobTitleController extends Controller
{
    public function index()
    {
        $jobTitles = JobTitle::all();
        return view('job-titles.index', compact('jobTitles'));
    }

    public function create()
    {
        return view('job-titles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        JobTitle::create($request->only('name'));

        return redirect()->route('job-titles.index')->with('success', 'تم إضافة الوظيفة بنجاح');
    }

    public function edit(JobTitle $jobTitle)
    {
        return view('job-titles.edit', compact('jobTitle'));
    }

    public function update(Request $request, JobTitle $jobTitle)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $jobTitle->update($request->only('name'));

        return redirect()->route('job-titles.index')->with('success', 'تم تعديل الوظيفة بنجاح');
    }

    public function destroy(JobTitle $jobTitle)
    {
        $jobTitle->delete();

        return redirect()->route('job-titles.index')->with('success', 'تم حذف الوظيفة بنجاح');
    }
}