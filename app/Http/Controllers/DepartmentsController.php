<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentsController extends Controller
{
    public function fetchDeptData()
    {
        $dept_data = Department::get();
        //dd($dept_data);
        return view("ORM_Project.viewDepartment",["single_dept_data" => $dept_data]);
    }
     public function insertDeptData(Request $request)
    {
        $validated = $request->validate([
            
            "dept_name" => "required",
            "dept_head" => "required",
            "dept_faculty" => "required",
            "dept_email" => "required|email|unique:departments,dept_email",
            "dept_contact" => "required",
            "dept_description" => "required|string|max:25|min:5"
        ],
        [
            "dept_name.required" => "Department name is required",
            "dept_head.required" => "Department head is required",
            "dept_faculty.required" => "Faculty is required",
            "dept_email.required" => "Email is required",
            "dept_email.email" => "Invalid email format",
            "dept_email.unique" => "Email already exists",
            "dept_contact.required" => "Contact number is required"
        ]);
        $dept = new Department($validated);
        $dept->dept_name = $request->input("dept_name");
        $dept->dept_head = $request->input("dept_head");
        $dept->dept_faculty = $request->input("dept_faculty");
        $dept->dept_email = $request->input("dept_email");
        $dept->dept_contact = $request->input("dept_contact");
        $dept->dept_description = $request->input("dept_description");
        $dept->save();
        if ($dept->save()) {
            return redirect()->route("fetch.dept")->with('success', 'Department added successfully!');
        } else {
            return redirect()->back();
        }
    }
    public function deleteDeptData($id)
    {
        $dept = Department::find($id);
        if ($dept) {
            $dept->delete();
            return redirect()->route("fetch.dept");
        } else {
            return redirect()->route("fetch.dept");
        }
    }
    public function editDeptData($id)
    {
        $dept = Department::find($id);
        if ($dept) {
            return view("ORM_Project.updateDepartment",["single_dept_data" => $dept]);
        } else {
            return redirect()->route("fetch.dept");
        }
    }
    public function updateDeptData(Request $request, $id)
    {
        $dept = Department::find($id);
        if ($dept) {
            $dept->dept_name = $request->input("dept_name");
            $dept->dept_head = $request->input("dept_head");
            $dept->dept_faculty = $request->input("dept_faculty");
            $dept->dept_email = $request->input("dept_email");
            $dept->dept_contact = $request->input("dept_contact");
            $dept->dept_description = $request->input("dept_description");
            $dept->update();
            return redirect()->route("fetch.dept")->with('success', 'Department updated successfully!');
        }
    }
}
