<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Support\TeacherJsonStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TeacherImportController extends Controller
{
    public function __construct()
    {
        // Require authentication for all routes in this controller
        $this->middleware('auth');

        // Only enforce admin check for modifying actions (POST/import).
        // Allow any authenticated user to view the import form (index) so admins
        // can collaborate when testing. The POST store action remains restricted.
        $this->middleware(function ($request, $next) {
            if ($request->isMethod('post')) {
                $user = $request->user();
                if (! $user || ! data_get($user, 'is_admin')) {
                    abort(403, 'Access denied');
                }
            }
            return $next($request);
        });
    }
    public function index()
    {
        return view('admin.teachers.import');
    }

    public function store(Request $request)
    {
        $request->validate([
            'csv' => 'required|file|mimes:csv,txt',
        ]);

        $path = $request->file('csv')->getRealPath();
        $handle = fopen($path, 'r');
        if ($handle === false) {
            return back()->with('error', 'Unable to open file');
        }

        $header = null;
        $rowCount = 0;
        $created = 0;
        try {
            while (($row = fgetcsv($handle, 0, ',')) !== false) {
                if (!$header) {
                    $header = array_map('trim', $row);
                    continue;
                }

                $data = array_combine($header, $row);
                if (!$data) continue;

                // Map fields
                $external_id = $data['external_id'] ?? null;
                $name = $data['name'] ?? null;
                $staff_id = $data['staff_id'] ?? null;
                $phone = $data['phone'] ?? null;
                $email = $data['email'] ?? null;
                $school_code = $data['school_code'] ?? null;

                if (!$name || (!$external_id && !$staff_id)) {
                    continue; // skip invalid rows
                }

                $school = null;
                if ($school_code) {
                    $school = School::where('code', $school_code)->first();
                }

                $payload = [
                    'external_id' => $external_id,
                    'school_id' => $school?->id,
                    'name' => $name,
                    'staff_id' => $staff_id,
                    'phone_number' => $phone,
                    'email' => $email,
                ];

                [, $wasCreated] = TeacherJsonStore::upsertByIdentity($staff_id, $external_id, $payload);
                if ($wasCreated) {
                    $created++;
                }
                $rowCount++;
            }
            fclose($handle);
            return back()->with('success', "Imported {$created} teachers ({$rowCount} rows processed)");
        } catch (\Throwable $e) {
            Log::error('Teacher import failed: '.$e->getMessage());
            return back()->with('error', 'Import failed: '.$e->getMessage());
        }
    }
}
