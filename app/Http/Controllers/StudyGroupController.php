<?php

namespace App\Http\Controllers;

use App\Models\StudyGroup;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudyGroupController extends Controller
{
    public function index()
    {
        $studyGroups = StudyGroup::with('creator')->where('is_active', true)->get();
        return view('study-groups.index', compact('studyGroups'));
    }

    public function create()
    {
        return view('study-groups.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'subject' => 'required|string|max:255',
            'max_members' => 'required|integer|min:2|max:10',
        ]);

        $studyGroup = StudyGroup::create([
            'name' => $request->name,
            'description' => $request->description,
            'subject' => $request->subject,
            'created_by' => Auth::id(),
            'max_members' => $request->max_members,
        ]);

        $studyGroup->users()->attach(Auth::id(), ['role' => 'admin']);

        return redirect()->route('study-groups.show', $studyGroup)->with('success', 'Study group created successfully!');
    }

    public function show(StudyGroup $studyGroup)
    {
        $studyGroup->load(['users', 'studySessions', 'chatMessages.user']);
        return view('study-groups.show', compact('studyGroup'));
    }

    public function edit(StudyGroup $studyGroup)
    {
        return view('study-groups.edit', compact('studyGroup'));
    }

    public function update(Request $request, StudyGroup $studyGroup)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'subject' => 'required|string|max:255',
            'max_members' => 'required|integer|min:2|max:10',
        ]);

        $studyGroup->update($request->all());
        return redirect()->route('study-groups.show', $studyGroup)->with('success', 'Study group updated successfully!');
    }

    public function destroy(StudyGroup $studyGroup)
    {
        $studyGroup->update(['is_active' => false]);
        return redirect()->route('study-groups.index')->with('success', 'Study group deleted successfully!');
    }

    public function join(StudyGroup $studyGroup)
    {
        if ($studyGroup->users()->count() >= $studyGroup->max_members) {
            return back()->with('error', 'Study group is full!');
        }

        $studyGroup->users()->attach(Auth::id(), ['role' => 'member']);
        return back()->with('success', 'Joined study group successfully!');
    }

    public function leave(StudyGroup $studyGroup)
    {
        $studyGroup->users()->detach(Auth::id());
        return redirect()->route('study-groups.index')->with('success', 'Left study group successfully!');
    }
}
