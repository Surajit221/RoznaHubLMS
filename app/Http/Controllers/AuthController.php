<?php

namespace App\Http\Controllers;

use App\Mail\PasswordMail;
use App\Models\Course;
use App\Models\CourseStudent;
use App\Models\HubUser;
use App\Models\LiveActivity;
use Illuminate\Http\Request;
use Validator;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function index()
    {
        // return redirect('/signin');
    }

    public function signup(Request $request)
    {

        if ($request->isMethod('post')) {
            //return $request;
            $data = $request->all();
            $request->validate(
                [
                    'email' => 'required|email|unique:hub_users,email',
                    'password' => 'required|min:6',
                    'password_confirmation' => 'required_with:password|same:password|min:6',
                ],
                [
                    'email.required' => 'The email filed is requried',
                    'email.email' => 'The email is not valid',
                ]
            );

            $c = DB::table('hub_users')->where('email', $request->email)->count();
            if($c == 0){
                $u = new HubUser();
                $u->name = $request->first.' '.$request->last;
                $u->email = $request->email;
                $u->phone = $request->phone;
                $u->password = password_hash($request->password, PASSWORD_DEFAULT);
                $u->ins_id = $request->ins;
                $u->type = 1;
                $u->save();

                $uu = new User();
                $uu->name = $request->first.' '.$request->last;
                $uu->email = $request->email;
                $uu->phone = $request->phone;
                $uu->password = password_hash($request->password, PASSWORD_DEFAULT);
                $uu->ins_id = $request->ins;
                $uu->type = 1;
                $uu->uid = $u->id;
                $uu->save();

                Auth::login($uu);

                if($request->cid){
                    return redirect('/std_join/'.$request->cid);
                }else{
                    $route = $this->redirectDashboard();
                    return redirect($route);
                }

            }

            // if (Auth::attempt(['email' => $data['email'], 'password' => $data['password']])) {

            //     $route = $this->redirectDashboard();
            //     return redirect($route);
            // } else {
            //     return back()->with('error', 'Wrong Email/Password!');
            // }
        }

        if (Auth::check()) {
            $route = $this->redirectDashboard();
            return redirect($route);
        } else {

            $ins = '';
            $cid = '';
            $inss = '';
            $cu = Course::where('ckey', $request->key)->first();
            if($cu != null){
                $ins = $cu->ins_id;
                $cid = $request->key;
            }else{
                $inss = DB::table('hub_users')->where('type', 3)->get();
            }

            return view('auth.signup', compact('ins', 'inss', 'cid'));
        }
    }


    public function get_institute(Request $request)
    {
        $data = User::select("name as value", "id")
            ->where('name', 'LIKE', '%' . $request->get('search') . '%')
            ->get();

        return response()->json($data);
    }

    public function signin(Request $request)
    {

        if ($request->isMethod('post')) {
            $data = $request->all();
            $request->validate(
                [
                    'email' => 'required|email',
                    'password' => 'required',
                ],
                [
                    'email.required' => 'The email filed is requried',
                    'email.email' => 'The email is not valid',
                ]
            );

            $us = DB::table('hub_users')
                ->where('email', $data['email'])
                ->first();

            if ($us != null) {
                if (password_verify($data['password'], $us->password)) {

                    if ($us->guest == 0) {
                        $uu = User::where('uid', $us->id)->first();
                        if ($uu == null) {
                            $u = new User();
                            $u->name = $us->name;
                            $u->email = $us->email;
                            $u->profile = $us->profile;
                            $u->phone = $us->phone;
                            $u->password = $us->password;
                            $u->ins_id = $us->ins_id;
                            $u->about = $us->about;
                            $u->type = $us->type;
                            $u->guest = 0;
                            $u->uid = $us->id;
                            $u->save();
                            Auth::login($u);
                            //Auth::guard('user')->login($u);
                        } else {
                            $uu->name = $us->name;
                            //$uu->email = $us->email;
                            $uu->profile = $us->profile;
                            $uu->update();
                            Auth::login($uu);
                            //Auth::guard('user')->login($uu);
                        }

                        $cu = Course::where('ckey', $request->key)->first();

                        if ($cu != null) {
                            $s = DB::table('course_students')->where('std_id', Auth::user()->uid)
                                ->where('cid', $cu->id)
                                ->count();
                            if ($s == 0) {
                                $c = new CourseStudent();
                                $c->cid = $cu->id;
                                $c->std_id = Auth::user()->uid;
                                $c->ins_id = Auth::user()->ins_id;
                                $c->save();
                            }
                        }

                        $l =LiveActivity::find($request->live);
                        if($l != null &&  Auth::check() && Auth::user()->type == 1){
                            return redirect('/live_activity/'.$request->live);
                        }
                        $route = $this->redirectDashboard();
                    } else {
                        return back()->with('error', 'Wrong user!');
                    }
                } else {
                    return back()->with('error', 'Wrong Password!');
                }
            } else {
                return back()->with('error', 'Wrong Email');
            }
            if (Auth::attempt(['email' => $data['email'], 'password' => $data['password']])) {

                $route = $this->redirectDashboard();
                return redirect($route);
            } else {
                return back()->with('error', 'Wrong Email/Password!');
            }
        }

        if (Auth::check()) {
            $route = $this->redirectDashboard();
            return redirect($route);
        } else {
            return view('auth.signin');
        }
    }

    public function forget(Request $request){
        $error = 1;
        $hh = HubUser::where('email', $request->email)->first();
        if($hh != null){
            $password = rand(11111111,99999999);
          //  $h = HubUser::find($hh->id);
            $hh->password = Hash::make($password);
            $hh->update();
            $error = 0;
            $data = [
                'name' => $hh->name,
                'password' => $password,
            ];

            $sub = env('APP_NAME'). ' New Password';
            Mail::to($hh->email)->send(new PasswordMail($data, $sub));
        }
        return compact('error');
    }

    public function redirectDashboard()
    {
        $redirect = '';
        if (Auth::check() && Auth::user()->type == 1) {
            $redirect = '/student/my_courses';
        } else if (Auth::check() && Auth::user()->type == 2) {
            $redirect = '/teacher/dashboard';
        } else if (Auth::check() && Auth::user()->type == 3) {
            $redirect = 'https://institute.roznahub.com/session/'. Auth::user()->uid;
        }
        return $redirect;
    }

    public function signout()
    {
        Auth::logout();
        return redirect('/signin');
    }
}
