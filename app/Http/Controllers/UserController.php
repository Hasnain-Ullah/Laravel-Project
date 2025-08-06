<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return "This is my first function in controller";
    }
    public function saveData(Request $request)
    {
        // $token = $request->input("_token");
        // return $token;
        //return "form Submitted Successfully";
        $username = $request->input("username");
        $email = $request->input("email");
        $courses = implode(" , ",$request->input("courses"));
        $program = $request->input("program");
        $admission_criteria = $request->input("admission_criteria");
        // dd([$username,$email,$courses,$program,$class_position]);
        return view("formData",compact(['username','email','courses','program','admission_criteria']));
    }
}
