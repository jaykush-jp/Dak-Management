<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Department;


class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::all();
        return view('admin.department.index', compact('departments'));
    }

    public function create()
    {
        return view('admin.department.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            //
        ]);

        $data = $request->all();

        Department::create($data);
        return redirect('/admin/department')->with('success', 'Department created successfully.');
    }

    function delete($id)
    {
        $department = Department::find($id);
        $department->delete();
    }


    public function edit($id)
    {
        $department = Department::findOrFail($id);
        return view('admin.department.edit', compact('department'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            //
        ]);

        $department = Department::findOrFail($id);
        $data = $request->all();

        $department->update($data);
        return redirect('/admin/department')->with('success', 'Department has been successfully updated.');
    }
}
