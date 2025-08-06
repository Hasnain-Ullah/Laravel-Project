<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FacultyRecord;
use App\Models\Department; // Assuming you have a Department model
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


class FacultyRecordsController extends Controller
{
    public function fetchFacultyRecord()
    {
        $faculty_data_show = FacultyRecord::all();
        // dd($faculty_data_show);
        return view("ORM_project.viewFaculty",compact("faculty_data_show"));
    }
    public function insertFacultyRecord(Request $req)
    {
        $valid_data = $req->validate([
            'faculty_name' => 'required|max:20',
            'faculty_gender' => 'required|max:12',
            'faculty_email' => 'required|email|max:25',
            'password' => 'required|max:15',
            'confirm_password' => 'required',
            'faculty_contact_number' => 'required',
            'assign_courses' => 'required',
            'faculty_level' => 'required'
        ]);
        $obj_faculty = new FacultyRecord($valid_data);
        $obj_faculty->faculty_name = $req->input('faculty_name');
        $obj_faculty->faculty_gender = $req->input('faculty_gender');
        $obj_faculty->deptt_id = $req->input('faculty_department');
        $obj_faculty->faculty_email = $req->input('faculty_email');
        $obj_faculty->password = Hash::make($req->input('password'));
        $obj_faculty->faculty_contact_number = $req->input('faculty_contact_number');
        $faculty_courses = implode(',',$req->assign_courses);
        $obj_faculty->assign_courses = $faculty_courses;
        $obj_faculty->faculty_level = $req->input('faculty_level');
        $obj_faculty->save();
        if($obj_faculty)
        {
            return redirect()->route('fetch.faculty')->with('success', 'Faculty record added successfully!');
        }
        else
        {
            return redirect()->back();
        }
    }
    public function deleteFacultyRecord($id)
    {
        $faculty_data_record = FacultyRecord::find($id);
        if($faculty_data_record)
        {
            $faculty_data_record->delete();
            return redirect()->route("fetch.faculty");
        }
        else
        {
            echo "No Record id Deleted";
        }
    }
    public function editFacultyRecord($id)
    {
        $fetch_record = FacultyRecord::find($id);
        if($fetch_record)
        {
            return view("ORM_Project.updateFaculty",compact("fetch_record"));
        }
        else
        {
            echo "No Record Is Found";
        }
    }
    public function updateFacultyRecord(Request $request,$id)
    {
        $update_record = FacultyRecord::find($id);
        $update_record->faculty_name = $request->input('faculty_name');
        $update_record->faculty_gender = $request->input('faculty_gender');
        $update_record->faculty_email = $request->input('faculty_email');
        $update_record->password = $request->filled('password') ? Hash::make($request->password) : $update_record->password;
        $update_record->faculty_contact_number = $request->input('faculty_contact_number');
        $update_course_record = implode(',',$request->assign_courses);
        $update_record->assign_courses = $update_course_record;
        $update_record->faculty_level = $request->input('faculty_level');
        $update_record->update();
        if($update_record)
        {
            return redirect()->route('fetch.faculty')->with('success', 'Faculty record updated successfully!');
        }
    }
}





    