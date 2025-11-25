<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    //
    // function addUser(Request $request){
    //     $request->validate([
    //         "name"=>"required",
    //         "email"=>"required | email",
    //         "gender"=>"required",
    //         "skill" =>"required",
    //         "city"=>"required | uppercase",
    //     ],[
    //         'email.email' => "Invalid email format.",
    //     ]);
    //     return $request;
    // }

    function index(){
        $users =  DB::select("select * from users");
        return view("user.index",["users"=>$users]);
    }
}
