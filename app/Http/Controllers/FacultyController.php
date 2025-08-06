<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class FacultyController extends Controller
{
    public function saveData(Request $request)
    {
        // $validate = $request->validate([
        //     'f_name' => 'required|string|max:35|min:3|alpha|regex:/^[a-zA-Z\s]+$/',
        //     'f_gender' => 'required|string|max:10|',
        //     'f_email' => 'required|email|max:25',
        //     'password' => 'required|min:4|',
        //     'confirm_password' => 'required|min:4|same:password',
        //     'contact_number' => 'required|size:4|numeric',
        //     'courses' => 'required|array|min:1',
        //     'f_level' => 'required',
        // ]);
        $validate = Validator::make($request->all(),
        [
             'f_name' => 'required|string|max:35|min:3|alpha|regex:/^[a-zA-Z\s]+$/',
             'f_gender' => 'required|string|max:10',
             'f_email' => 'required|email|max:25',
             'password' => 'required|min:4',
             'confirm_password' => 'required|same:password',
             'contact_number' => 'required|numeric',
            // 'contact_number' => 'required',
             'courses' => 'required',
             'f_level' => 'required'
        ],
        [
            'f_name.required' => 'Faculty name is required',
            'f_name.alpha' => 'Faculty name must contain only letters',
            'f_name.regex' => 'Faculty name must contain only letters and spaces',
            
            'f_gender.required' => 'Please select your gender.',
            'f_gender.string'   => 'Gender must be a valid string.',
            'f_gender.max'      => 'Gender must not exceed 10 characters.',

            'f_email.required'  => 'Email is required.',
            'f_email.email'     => 'Please enter a valid email address.',
            'f_email.max'       => 'Email must not exceed 25 characters.',

            'password.required' => 'Password is required.',
            'password.min'      => 'Password must be at least 4 characters long.',

            'confirm_password.required' => 'Please confirm your password.',
            'confirm_password.min'      => 'Confirmation must be at least 4 characters long.',
            'confirm_password.same'     => 'Passwords do not match.',

            'contact_number.required' => 'Contact number is required.',
            'contact_number.size'     => 'Contact number must be exactly 4 digits.',
            'contact_number.numeric'  => 'Contact number must be numeric.',

            'courses.required' => 'Please select at least one course.',
            'courses.array'    => 'Courses must be provided as a list.',
            'courses.min'      => 'Please select at least one course.',


        ]);
        //  dd($request->all());
        // $courses = implode(',',$request->courses);
        // dd($courses);
        if($validate->fails()){
            return redirect('/query')
                ->withErrors($validate)
                ->withInput();
        }

            // $count = DB::table('faculty')->count();
            // dd($count);
           $users = DB::table('faculty')->insert([
            'f_name' => $request->f_name,
            'f_gender' => $request->f_gender,
            'f_email' => $request->f_email,
            'password' => Hash::make($request->password),
            'contact_number' => $request->contact_number,
            'courses' => json_encode([$request->courses]), // Save as JSON string
            'f_level' => $request->f_level,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
            if($users)
            {
                return redirect('/query')->with('success', 'Record saved successfully');
            }
            else
            {
                echo "No record is saved";
            }
    }
        public function deleteData($id)
            {
                $delete = DB::table('faculty')->where('id', $id)->delete();
                if($delete)
                {
                    return redirect('/query')->with('success', 'Record deleted successfully');
                }
                else
                {
                    echo "No record is deleted";
                }
            }
        public function editData($id)
            {
            // $single_user = DB::table('faculty')->where('id',$id)->get();
            $single_user = DB::table('faculty')->find($id);
            return view('project.updateFaculty',compact('single_user'));
            }
        public function updateData(Request $req , $id)
            {
            $update_single_user = DB::table('faculty')
            ->where('id', $id)
            ->update([
                'f_name' => $req->f_name,
                'f_gender' => $req->f_gender,
                'f_email' => $req->f_email,
                'password' => $req->password ? Hash::make($req->password) : $existing->password,
                'contact_number' => $req->contact_number,
                'courses' => json_encode([$req->courses]), // Save as JSON string
                'f_level' => $req->f_level,
                'updated_at' => now(),
            ]);
            
            if($update_single_user)
            {
                return redirect('/query')->with('success', 'Record updated successfully');
            }
            else
            {
                echo "No record is updated";
            }
            }
            
        public function searchData(Request $request)
        {
            $search = $request->input('search');
            $facultyData = DB::table('faculty')
                ->where('f_name', 'like', '%' . $search . '%')
                ->orderBy('id', 'asc')
                ->paginate(50); // Fetching 50 records per page
            return view('project.searchFaculty', compact('facultyData', 'search'));
        }

        public function count()
            {
            $count = DB::table('faculty')->count();
            echo "Total records in faculty table: " . $count;
            //DB::table('faculty')->where('id','>',2000)->delete();
        }    
    }
