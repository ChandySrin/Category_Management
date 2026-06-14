<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        return view('user');

    }
    public function show($id){
        return "The user with ID:". $id;
    }
    public function getUsername($userName, $email){
        return "The username is: ". $userName . " and the email is: ". $email;
    }
}
