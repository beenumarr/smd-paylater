<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Support\TeacherJsonStore;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $user = $request->user();
            if (!$user || !data_get($user, 'is_admin')) {
                abort(403);
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $teachers = TeacherJsonStore::paginate(20, $request->input('search'));
        return view('admin.teachers.index', compact('teachers'));
    }

    public function create()
    {
        $schools = School::orderBy('name')->get();
        return view('admin.teachers.create', compact('schools'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'external_id' => 'nullable|string|max:100',
            'school_id' => 'required|exists:schools,id',
            'name' => 'required|string|max:255',
            'staff_id' => 'required|string|max:100',
            'phone_number' => 'nullable|string|max:50',
            'email' => 'required|email|max:255',
            'notes' => 'nullable|string',
        ]);

        if (!empty($data['external_id']) && TeacherJsonStore::externalIdExists($data['external_id'])) {
            return back()->withInput()->withErrors(['external_id' => 'External ID already exists.']);
        }
        if (TeacherJsonStore::staffIdExists($data['staff_id'])) {
            return back()->withInput()->withErrors(['staff_id' => 'Staff ID already exists.']);
        }

        TeacherJsonStore::create($data);
        return redirect()->route('admin.teachers.index')->with('success', 'Teacher added successfully.');
    }

    public function edit(int $teacher)
    {
        $teacher = TeacherJsonStore::find($teacher);
        abort_if(!$teacher, 404);

        $schools = School::orderBy('name')->get();
        return view('admin.teachers.edit', compact('teacher', 'schools'));
    }

    public function show(int $teacher)
    {
        $teacher = TeacherJsonStore::find($teacher);
        abort_if(!$teacher, 404);

        return view('admin.teachers.show', compact('teacher'));
    }

    public function update(Request $request, int $teacher)
    {
        $existingTeacher = TeacherJsonStore::find($teacher);
        abort_if(!$existingTeacher, 404);

        $data = $request->validate([
            'external_id' => 'nullable|string|max:100',
            'school_id' => 'required|exists:schools,id',
            'name' => 'required|string|max:255',
            'staff_id' => 'required|string|max:100',
            'phone_number' => 'nullable|string|max:50',
            'email' => 'required|email|max:255',
            'notes' => 'nullable|string',
        ]);

        if (!empty($data['external_id']) && TeacherJsonStore::externalIdExists($data['external_id'], $teacher)) {
            return back()->withInput()->withErrors(['external_id' => 'External ID already exists.']);
        }
        if (TeacherJsonStore::staffIdExists($data['staff_id'], $teacher)) {
            return back()->withInput()->withErrors(['staff_id' => 'Staff ID already exists.']);
        }

        TeacherJsonStore::update($teacher, $data);
        return redirect()->route('admin.teachers.index')->with('success', 'Teacher updated successfully.');
    }

    public function destroy(int $teacher)
    {
        TeacherJsonStore::delete($teacher);
        return redirect()->route('admin.teachers.index')->with('success', 'Teacher removed.');
    }
}
