<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\DepartmentsController;
use App\Http\Controllers\FacultyRecordsController;
use App\Http\Controllers\FoodSystemController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get("/imp" , function(){
    return "<h1>This is my first route</h1>";
});

Route::get('/insert',function(){
    return view('comp_form');
});

Route::get("/user/{id?}/{name?}",function(string $id = null , string $user_name = null){
    if($id){
        return "<h2>User id is ".$id." and user name is ".$user_name."</h2>";
    }
    else{
        return "<h2>No ID and Name is found</h2>";
    }
})->whereNumber("id")->whereAlpha("name");
// ->whereAlphaNumeric("id")->whereIn("name",["Ali","Khuzaima","Basam"])
// ->where("id","[0-9]+")->where("name","[@a-zA-Z]+"); 1st is parameter name & 2nd is Regular expression 

Route::get("/awkum/{id?}/{semister?}" , function(string $value = "12" , string $semister = "Waqar"){
    return "Department Of  " . $value . " and semister is " . $semister;
});

Route::redirect("dashboard","form",302); // 302 is for temporary change and 301 is for permanent change

Route::prefix("welcome")->group(function(){
    Route::get("/contact",function(){
        return view("contact");
    })->name("contact.page");
    
    Route::get("/post",function(){
        return view("post");
    })->name("post.page");
});

Route::view("/demo","demo",["name" => "Ali" , "fathername" => "Dawa Khan"]);

Route::get('/search/{search}', function (string $search) {
    return $search;
})->where('search', '.*');

Route::get("/card",[UserController::class,"index"])->name("card.page");

Route::fallback(function(){
    return view("found");
});

// Student Information Routes
Route::get("/form",function(){
    return view("form");
});
Route::post('/save',[UserController::class,"saveData"])->name("save.page");

// Passing array values from route to a view
Route::get("array/data",function(){
    $student = [
        "Roll No " => "12th",
        "Name" => "Ali Khan",
        "Department" => "Computer Science",
        "Discipline" => "Honour",
        "Speciality" => "Web"
    ];
    $indexed = ["Nokia","Samsung","Iphone","Tecno","Infinix"];
    return view("array_view",compact(["student","indexed"]));
});

// Route for Component
Route::get("/home",function(){
    return view("home");
});

// Route for blade template
Route::get("template/first",function(){
    return view("Blade_template.templateI");
});

Route::get("template/second",function(){
    return view("Blade_template.templateII");
});

// Show login form
Route::get('/login', function () {
    return view('login');
})->name('login');

// Handle login POST
Route::post('/login', function (Request $request) {
    // Very simple login check (no database)
    if ($request->username === 'admin' && $request->password === 'khan') {
        session(['logged_in' => true]);
        return redirect('/dashboard');
    }

    return redirect('/login')->with('error', 'Invalid credentials');
});

// Show dashboard
Route::get('/dashboard', function () {
    if (!session('logged_in')) {
        return redirect('/login');
    }
    return view('dashboard');
});

// Logout
Route::post('/logout', function () {
    session()->flush();
    return redirect('/login');
})->name('logout');

// Route for displaying the faculty page
Route::get("/query",function(){
    $facultyData = DB::table('faculty')
    //->where('id', '<', 100) // Adjust the condition as needed
    ->orderBy('id', 'asc')
    ->paginate(20); // Fetching 20 records per page
    return view("project.faculty",compact("facultyData"));
});
Route::post("/faculty/save",[FacultyController::class,"saveData"])->name("save.data");
Route::get("/query/delete/{id}",[FacultyController::class,"deleteData"])->name("delete.data");
Route::get("/query/edit/{id}",[FacultyController::class,"editData"])->name("edit.data"); // view data in a separate page
Route::post("/query/update/{id}",[FacultyController::class,"updateData"])->name("update.data"); // update data in a separate page


 Route::get("/faculty/search",[FacultyController::class,"searchData"])->name("search.data"); // search data in a separate page
 Route::get("/count",[FacultyController::class,"count"]);


// ORM for departments and faculty projects
Route::get("/main",function(){
    return view("ORM_Project.main");
})->name("main.page");
Route::get("/dept/view",function(){
    return view("ORM_Project.department");
})->name("view.dept");
Route::get("dept/fetch",[DepartmentsController::class,"fetchDeptData"])->name("fetch.dept");
Route::post("dept/insert",[DepartmentsController::class,"insertDeptData"])->name("insert.dept");
Route::get("dept/delete/{id}",[DepartmentsController::class,"deleteDeptData"])->name("delete.dept");
Route::get("dept/edit/{id}",[DepartmentsController::class,"editDeptData"])->name("edit.dept");
Route::post("dept/update/{id}",[DepartmentsController::class,"updateDeptData"])->name("update.dept");
// Routes for faculty in ORM project
Route::get("faculty/view",function(){
    $departments = DB::table('dept_name')->get();
    return view("ORM_Project.faculty",compact("departments"));
})->name("view.faculty");
Route::get("faculty/fetch",[FacultyRecordsController::class,"fetchFacultyRecord"])->name("fetch.faculty");
Route::post("faculty/insert",[FacultyRecordsController::class,"insertFacultyRecord"])->name("insert.faculty");
Route::get("faculty/delete/{id}",[FacultyRecordsController::class,"deleteFacultyRecord"])->name("delete.faculty");
Route::get("faculty/edit/{id}",[FacultyRecordsController::class,"editFacultyRecord"])->name("edit.faculty");
Route::post("faculty/update/{id}",[FacultyRecordsController::class,"updateFacultyRecord"])->name("update.faculty");


// Route for contact form
Route::get("contact",function(){
    return view("contactForm");
});


// Routes for food ordering system
Route::get("food",function(){
    return view("Food_system.food");
})->name("food.page");

// Routes for item management in food system
Route::prefix("food")->group(function(){
    Route::get("item",function(){
        return view("Food_system.item");
    })->name("item.page");
    Route::post("item/save",[FoodSystemController::class,"saveItemData"])->name("save.item");
    Route::get("item/show",[FoodSystemController::class,"showFoodData"])->name("show.item");
    Route::get("item/show/{id}",[FoodSystemController::class,"showItemData"])->name("show.item.data");
    Route::get("item/delete/{id}",[FoodSystemController::class,"deleteItemData"])->name("delete.item");
    Route::get("customer/data/{id}",[FoodSystemController::class,"showCustomerData"])->name("customer.data");
    Route::post("customer/save",[FoodSystemController::class,"saveCustomerData"])->name("save.customer");
    Route::get("order/show",[FoodSystemController::class,"showOrderData"])->name("show.order");
});


// Route for Embeded template
Route::get("template/index",function(){
    return view("template.index");
})->name("embed.page");
