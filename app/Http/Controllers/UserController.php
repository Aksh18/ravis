<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class UserController extends Controller
{
    //
    // function userHome($name) {
    //     if(View::exists('home')) {
    //         return view('home',['user'=>$name]); 
    //     }else {
    //         echo "no view";
    //     }
    // }
    function userHome($name) {
        $name = "Ravi";
        $users = ['ashu ','sam'];
        return view('home',['user'=>$name,"users"=>$users]); 
    }
}
