<?php

namespace App\Http\Controllers;

use App\Models\kidsUsers;
use App\Models\StoryBook;
use App\Models\StoryBookPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KidsController extends Controller
{
    public function story(Request $request)
    {

        if ($request->token == env('API_TOKEN')) {
            $data = StoryBook::all();
            return compact('data');
        }
    }

    public function story_pages(Request $request)
    {
        if ($request->token == env('API_TOKEN')) {
            $data = StoryBookPage::where('book_id', $request->id)->get();

            return compact('data');
        }
    }

    public function register(Request $request){

        if ($request->token == env('API_TOKEN')) {
            $user = new kidsUsers();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->token = $request->login_token;
            $user->platform = $request->platform;
            $user->gender = $request->gender;
            $user->age = $request->age;
            $user->avater = $request->avater;
            $user->save();

            return compact('user');
        }
    }

    public function login(Request $request){
        if ($request->token == env('API_TOKEN')) {
            $error = true;
            $user = kidsUsers::where('email', $request->email)->first();
            if($user != null){
                if(Hash::check($request->password, $user->password)){
                    $error = false;
                    $msg = 'Login success';
                    return compact('user', 'error', 'msg');
                }else{
                    $msg = 'Incorrect Password';
                }
            }else{
                $msg = 'User not found';
            }

            return compact('error', 'msg');
        }
    }

    public function userDetails(Request $request){

        if ($request->token == env('API_TOKEN')) {
            $user = kidsUsers::find($request->id);

            return compact('user');
        }
    }
}
