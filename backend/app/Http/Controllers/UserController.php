<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//Use User Model
use App\User;

class UserController extends Controller
{
    public function getAllUsers() {
        $users = User::get()->toJson(JSON_PRETTY_PRINT);
        return response($users, 200);
      }
}
