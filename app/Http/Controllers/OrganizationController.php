<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Department;
use App\Models\Plant;
use App\Models\ProblemCategory;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    public function index(Request $request)
    {
        $activeTab = $request->query('tab', 'plants');

        $plants = Plant::withCount('machines')->get();
        $departments = Department::withCount('users')->get();
        $problemCategories = ProblemCategory::withCount('tickets')->get();

        return view('organization.index', compact('activeTab', 'plants', 'departments', 'problemCategories'));
    }

    // Plant Management
    public function storePlant(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:20|unique:plants,code',
            'name' => 'required|string|max:100',
            'address' => 'nullable|string',
        ]);

        $plant = Plant::create([
            'code' => strtoupper($request->code),
            'name' => $request->name,
            'address' => $request->address,
            'is_active' => true,
        ]);

        AuditLog::log('create_plant', $plant, null, $plant->toArray(), "Menambahkan Plant {$plant->name}");

        return redirect()->route('organization.index', ['tab' => 'plants'])->with('success', "Plant {$plant->name} berhasil ditambahkan!");
    }

    public function togglePlant(Plant $plant)
    {
        $plant->update(['is_active' => ! $plant->is_active]);

        AuditLog::log('toggle_plant', $plant, null, ['is_active' => $plant->is_active], "Status plant {$plant->name} diubah");

        return redirect()->route('organization.index', ['tab' => 'plants'])->with('success', "Status Plant {$plant->name} diperbarui.");
    }

    // Department Management
    public function storeDepartment(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:20|unique:departments,code',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        $dept = Department::create([
            'code' => strtoupper($request->code),
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => true,
        ]);

        AuditLog::log('create_department', $dept, null, $dept->toArray(), "Menambahkan Departemen {$dept->name}");

        return redirect()->route('organization.index', ['tab' => 'departments'])->with('success', "Departemen {$dept->name} berhasil ditambahkan!");
    }

    public function toggleDepartment(Department $department)
    {
        $department->update(['is_active' => ! $department->is_active]);

        AuditLog::log('toggle_department', $department, null, ['is_active' => $department->is_active], "Status departemen {$department->name} diubah");

        return redirect()->route('organization.index', ['tab' => 'departments'])->with('success', "Status Departemen {$department->name} diperbarui.");
    }

    // Problem Category Management
    public function storeProblemCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        $category = ProblemCategory::create([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => true,
        ]);

        AuditLog::log('create_problem_category', $category, null, $category->toArray(), "Menambahkan Kategori Masalah {$category->name}");

        return redirect()->route('organization.index', ['tab' => 'categories'])->with('success', "Kategori Masalah {$category->name} berhasil ditambahkan!");
    }

    public function toggleProblemCategory(ProblemCategory $category)
    {
        $category->update(['is_active' => ! $category->is_active]);

        AuditLog::log('toggle_problem_category', $category, null, ['is_active' => $category->is_active], "Status kategori masalah {$category->name} diubah");

        return redirect()->route('organization.index', ['tab' => 'categories'])->with('success', "Status Kategori {$category->name} diperbarui.");
    }
}
