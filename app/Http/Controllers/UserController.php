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
        return "form Submitted Successfully";
    }
}
