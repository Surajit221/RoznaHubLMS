<?php

namespace App\Http\Controllers;

use App\Mail\CourseMail;
use App\Mail\InviteMail;
use App\Mail\PasswordMail;
use App\Mail\PasswordSend;
use App\Models\Course;
use App\Models\CourseStudent;
use App\Models\HtmlBookKey;
use App\Models\HubCollection;
use App\Models\HubUser;
use App\Models\LiveActivity;
use App\Models\MediaContent;
use App\Models\PresentationKey;
use App\Models\ProductKey;
use App\Models\Resource;
use App\Models\ResourceLike;
use App\Models\Space;
use App\Models\SpaceUsers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


class MainController extends Controller
{
    public function load_media(Request $request)
    {
        $m = MediaContent::where('type', 1)->get();
        foreach ($m as $r) {
            echo '<div class="col-md-3">
        <img class="media-item" data-src="' . asset($r->content) . '" src="' . asset($r->content) . '" alt="' . $r->id . '" width="100%" style="cursor: pointer;">
    </div>';
        }
    }

    public function file_upload(Request $request)
    {
        $file = '';
        $uid = Auth::user()->uid;
        if ($request->file) {
            $file = 'storage/' . $request->file->store('media', 'public');
            $m = new MediaContent();
            $m->content = $file;
            $m->type = 1;
            $m->uid = $uid;
            $m->save();
        }
        if ($request->upload) {

            if ($request->file_type) {
                $size = filesize($request->upload);
                if ($size < 10288327) {
                    $file = 'storage/' . $request->upload->store('media', 'public');
                } else {
                    $file = 'Please upload file under 10MB';
                }
            } else {

                $file = 'storage/' . $request->upload->store('media', 'public');
            }
        }
        return $file;
    }

    public function generateQRCode(Request $request)
    {
        $size = 200;
        if ($request->size) {
            $size = $request->size;
        }

        return QrCode::size($size)
            ->merge('/storage/app/favicon.png')
            ->generate($request->data);
    }

    public function qr_download(Request $request)
    {
        return response()->streamDownload(
            function () {
                echo QrCode::size(200)
                    ->format('png')
                    ->merge('/storage/app/favicon.png')
                    ->generate('https://lms.roznahub.com/space_view?id=' . $_GET['id']);
            },
            'space-invitaion-qr-code.png',
            [
                'Content-Type' => 'image/png',
            ]
        );
    }

    public function qr_data_download(Request $request)
    {
        return response()->streamDownload(
            function () {
                echo QrCode::size(200)
                    ->format('png')
                    ->merge('/storage/app/favicon.png')
                    ->generate('https://lms.roznahub.com/space_view?id=' . $_GET['data']);
            },
            'space-invitaion-qr-code.png',
            [
                'Content-Type' => 'image/png',
            ]
        );
    }

    public function space_view(Request $request)
    {

        $output = shell_exec('getmac');
        preg_match('/([0-9A-Fa-f-]{17})/', $output, $matches);
        $ip = $_SERVER['REMOTE_ADDR'];
        $mac = isset($matches[1]) ? $matches[1] : $ip;
        // return "MAC Address: " . $mac;
        // if(Auth::check()){
        //     $s = Space::find($request->id);

        //     if ($s->layout == 2) {
        //         return redirect('/teacher/content_space_view/' . $request->id);
        //     } else {
        //         return redirect('/teacher/wall_space_view/' . $request->id);
        //     }
        // }

        // $mac = exec('getmac');
        if ($mac != 0) {
            $s = Space::where('skey', $request->id)->first();
            $j = SpaceUsers::where('mac_address', $mac)->where('sid', $s->id)->first();
            if ($j != null) {
                $jj = User::where('uid', $j->uid)->first();
                Auth::login($jj);

                if ($s->layout == 2) {
                    return redirect('/teacher/content_space_view/' . $s->skey);
                } else {
                    return redirect('/teacher/wall_space_view/' . $s->skey);
                }
            }
        }

        $c = DB::table('hub_space')
            ->join('hub_users', 'hub_space.thr_id', 'hub_users.id')
            ->where('hub_space.skey', $request->id)
            ->select('hub_space.*', 'hub_users.name as user', 'hub_users.profile')
            ->first();
        return view('join_space', compact('c'));
        $name = 'Guest' . time();

        $hu = new HubUser();
        $hu->name = $name;
        $hu->email = $name;
        $hu->phone = rand(111111, 99999);
        $hu->password = rand(111111, 99999);
        $hu->ins_id = 1;
        $hu->guest = 1;
        $hu->save();

        $u = new User();
        $u->name = $name;
        $u->email = $name;
        $u->phone = rand(111111, 99999);
        $u->password = rand(111111, 99999);
        $u->ins_id = 1;
        $u->guest = 1;
        $u->uid = $hu->id;
        $u->save();

        Auth::login($u);

        $s = Space::where('skey', $request->id)->first();

        if ($s->layout == 2) {
            return redirect('/teacher/content_space_view/' . $request->id);
        } else {
            return redirect('/teacher/wall_space_view/' . $request->id);
        }
    }

    public function space_join(Request $request)
    {
        $name = $request->name;
        $output = shell_exec('getmac');
        preg_match('/([0-9A-Fa-f-]{17})/', $output, $matches);
        $ip = $_SERVER['REMOTE_ADDR'];
        $mac = isset($matches[1]) ? $matches[1] : $ip;

        $hu = new HubUser();
        $hu->name = $name;
        $hu->email = $name;
        $hu->phone = rand(111111, 99999);
        $hu->password = rand(111111, 99999);
        $hu->ins_id = 1;
        $hu->guest = 1;
        $hu->mac_address = $mac;
        $hu->save();

        $u = new User();
        $u->name = $name;
        $u->email = $name;
        $u->phone = rand(111111, 99999);
        $u->password = rand(111111, 99999);
        $u->ins_id = 1;
        $u->guest = 1;
        $u->mac_address = $mac;
        $u->uid = $hu->id;
        $u->save();

        $ss = Space::where('skey', $request->id)->first();
        $s = new SpaceUsers();
        $s->uid = $hu->id;
        $s->sid = $ss->id;
        $s->guest = 1;
        $s->mac_address = $mac;
        $s->save();

        Auth::login($u, true);


        if ($ss->layout == 2) {
            return redirect('/teacher/content_space_view/' . $ss->skey);
        } else {
            return redirect('/teacher/wall_space_view/' . $ss->skey);
        }
    }

    public function rozna_space_check()
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        $guest = Auth::user()->guest;

        if ($guest == 0) {
            return redirect('/teacher/rozna_space');
        } else {
            Auth::logout();
            return redirect('/');
        }
    }

    public function send_cursor()
    {
        return view('cursor_send');
    }

    public function send_data(Request $request)
    {
        $u = HubUser::find($request->uid);
        $u->cursor_x = $request->x;
        $u->cursor_y = $request->y;
        $u->update();
    }

    public function received_cursor()
    {
        return view('cursor_rec');
    }

    public function rec_data(Request $request)
    {
        $u = HubUser::find($request->uid);
        $x = $u->cursor_x;
        $y = $u->cursor_y;
        return compact('x', 'y');
    }

    public function course_invitation(Request $request)
    {
        $c = Course::find($request->id);
        $std = HubUser::find($request->std);
        $u = HubUser::find($c->thr_id);
        $uu = HubUser::find($c->ins_id);

        $thr = '';
        $ins = '';
        $email = '';

        if ($u != null) {
            $thr = $u->name;
            $email = $u->email;
        }

        if ($uu != null) {
            $ins = $uu->name;
        }

        $data = [
            'std' => $std->name,
            'thr' => $thr,
            'ins' => $ins,
            'email' => $email,
            'course' => $c->name,
            'start' => $c->start,
            'category' => $c->category,
            'ckey' => $c->ckey,
            'icon' => asset($c->icon),
            'end' => $c->end,
            'title' => 'Course Invitation',
        ];

        $sub = 'Course Invitation';
        //return $c;
        Mail::to($std->email)->send(new InviteMail($data, $sub));
        //return view('mail.course');
    }

    public function std_join($id)
    {
        if (Auth::check()) {
            $c = DB::table('hub_course')
                ->join('hub_users', 'hub_users.id', 'hub_course.thr_id')
                ->where('hub_course.ckey', $id)
                ->select('hub_course.*', 'hub_users.name as user', 'hub_users.profile')
                ->first();
            if ($c != null) {
                return view('join_course', compact('c'));
            } else {
                return back();
            }
        } else {
            return redirect('/signin?key=' . $id);
        }
    }

    public function std_course_join($id)
    {
        if (Auth::user()->type == 1) {
            $s = DB::table('course_students')->where('std_id', Auth::user()->uid)
                ->where('cid', $id)
                ->count();
            if ($s == 0) {
                $cc = new CourseStudent();
                $cc->cid = $id;
                $cc->std_id = Auth::user()->uid;
                $cc->ins_id = Auth::user()->ins_id;
                $cc->save();

                $c = Course::find($id);
                $u = DB::table('hub_users')->where('id', $c->thr_id)->first();
                $uu = DB::table('hub_users')->where('id', $c->ins_id)->first();

                $thr = '';
                $ins = '';
                $email = '';

                if ($u != null) {
                    $thr = $u->name;
                    $email = $u->email;
                }

                if ($uu != null) {
                    $ins = $uu->name;
                }

                $data = [
                    'std' => Auth::user()->name,
                    'thr' => $thr,
                    'ins' => $ins,
                    'email' => $email,
                    'course' => $c->name,
                    'start' => $c->start,
                    'end' => $c->end,
                    'title' => 'Course Enrollment Confirmation',
                ];

                $sub = 'Course Enrollment Confirmation';
                Mail::to(Auth::user()->email)->send(new CourseMail($data, $sub));
            }
            if (env('APP_ENV') == 'local') {
                return redirect('http://192.168.29.191/elevate_courses_view?id=1&cid=' . $id . '&uid=' . Auth::user()->uid);
            } else {
                return redirect('https://new.roznahub.com/elevate_courses_view?id=6&cid=' . $id . '&uid=' . Auth::user()->uid);
            }
        }
    }

    public function live_activity($id)
    {
        $l = LiveActivity::find($id);
        $uid = '';
        if ($l->login == 0 || Auth::check()) {
            $c = DB::table('live_activities')
                ->join('hub_users', 'hub_users.id', 'live_activities.thr_id')
                ->join('presentation', 'presentation.id', 'live_activities.pid')
                ->leftJoin('presentation_content_map', 'presentation_content_map.id', 'live_activities.mid')
                ->leftJoin('presentation_content_page', 'presentation_content_page.id', 'presentation_content_map.page')
                ->where('live_activities.id', $id)
                ->select('live_activities.*', 'presentation.name', 'presentation.icon', 'hub_users.name as user', 'hub_users.profile', 'presentation_content_page.indexing')
                ->first();
            if ($c != null) {
                if (Auth::check()) {
                    $uid = Auth::user()->uid;
                }
                return view('live_activity_join', compact('c', 'uid'));
            } else {
                return back();
            }
        } else {
            return redirect('/signin?live=' . $id);
            // if($l->login){
            // }else{
            //     return redirect('/guest?live=' . $id);
            // }
        }
    }

    public function live_activity_save(Request $request)
    {
        $name = $request->name;
        $output = shell_exec('getmac');
        preg_match('/([0-9A-Fa-f-]{17})/', $output, $matches);
        $ip = $_SERVER['REMOTE_ADDR'];
        $mac = isset($matches[1]) ? $matches[1] : $ip;

        $hu = new HubUser();
        $hu->name = $name;
        $hu->email = $name;
        $hu->phone = rand(111111, 99999);
        $hu->password = rand(111111, 99999);
        $hu->ins_id = 1;
        $hu->guest = 1;
        $hu->mac_address = $mac;
        $hu->save();

        $u = new User();
        $u->name = $name;
        $u->email = $name;
        $u->phone = rand(111111, 99999);
        $u->password = rand(111111, 99999);
        $u->ins_id = 1;
        $u->guest = 1;
        $u->mac_address = $mac;
        $u->uid = $hu->id;
        $u->save();

        Auth::login($u);

        $ll = LiveActivity::find($request->id);

        $s = LiveActivity::where('live_id', $request->id)
            ->where('std_id', Auth::user()->uid)->count();

        if ($ll->status == 0) {
            if ($s == 0) {
                $l = new LiveActivity();
                $l->mid = $ll->mid;
                $l->pid = $ll->pid;
                $l->thr_id = $ll->thr_id;
                $l->std_id = Auth::user()->uid;
                $l->live_id = $ll->id;
                $l->save();
            }
            return redirect('/live_activity/' . $request->id . '?guest=' . $hu->id);
        } else {
            return redirect('/live_activity/' . $request->id);
        }

        //return redirect('/live_activity/' . $request->id . '?guest=' . $hu->id);
    }

    public function live_activity_join(Request $request)
    {

        if ($request->status == 1) {
            $l = LiveActivity::find($request->id);

            $s = LiveActivity::where('live_id', $request->id)
                ->where('std_id', Auth::user()->uid)->count();
            if ($l->status == 1 && $s > 0) {

                // if (env('APP_ENV') == 'local') {
                //     return redirect('http://192.168.29.191:5000/elevate_live_view?id=1&lid=' . $request->id . '&uid=' . Auth::user()->uid);
                // } else {
                //     return redirect('https://new.roznahub.com/elevate_live_view?id=6&lid=' . $request->id . '&uid=' . Auth::user()->uid);
                // }
                return 1;
            } else {
                return 0;
            }
        } else {
            $ll = LiveActivity::find($request->id);

            $s = LiveActivity::where('live_id', $request->id)
                ->where('std_id', Auth::user()->uid)->count();

            if ($ll->status == 0) {
                if ($s == 0) {
                    $l = new LiveActivity();
                    $l->mid = $ll->mid;
                    $l->pid = $ll->pid;
                    $l->thr_id = $ll->thr_id;
                    $l->std_id = Auth::user()->uid;
                    $l->live_id = $ll->id;
                    $l->save();
                }
                return 'Joined! Wait for the teacher to start the activity';
            } else {
                return "Can't! live activity already started";
            }
        }
    }

    public function resources_like(Request $request)
    {
        if ($request->action == 1) {

            if ($request->type == 1) {
                $l = Resource::find($request->id);
                $l->total_like += 1;
                $l->update();
            }

            $r = new ResourceLike();
            $r->rid = $request->id;
            $r->uid = Auth::user()->uid;
            $r->type = $request->type;
            $r->save();
        } else {
            if ($request->type == 1) {
                $l = Resource::find($request->id);
                $l->total_like -= 1;
                $l->update();
            }
            $r = DB::table('resource_likes')->where('rid', $request->id)->where('uid', Auth::user()->uid)->where('type', $request->type)->delete();
        }
    }

    public function elevate_Key_check(Request $request)
    {
        $pass = 0;
        $msg = 'Invaild key';
        $key = DB::table('html_book_key')
            ->where('type', 2)
            ->where('pro_key', $request->pin)
            ->first();

        $uid = Auth::user()->uid;

        if ($key != null) {

            if ($key->user_id == '') {
                $date = date('Y-m-d H:i');
                $day = $key->upto;
                $exp = date('Y-m-d H:i', strtotime('+' . $day . 'Days', strtotime($date)));

                if ($key->rozna_shelf_id) {

                    $cc =  DB::table('product_key')
                        ->where('user_id', $uid)
                        ->where('book_id', $key->rozna_shelf_id)
                        ->count();

                    if ($cc > 0) {
                        $p = DB::table('product_key')
                            ->where('user_id', $uid)
                            ->where('book_id', $key->rozna_shelf_id)
                            ->delete();
                    }

                    $p = new ProductKey();
                    $p->book_id = $key->rozna_shelf_id;
                    $p->pro_key = $key->pro_key;
                    $p->user_id = $uid;
                    $p->issu_date = $date;
                    $p->exp_date = $exp;
                    $p->type = $key->type;
                    $p->upto = $key->upto;
                    $p->save();

                    Session::put('has_key', $key->rozna_shelf_id);
                    //Session::forget('html_need_key');
                    $msg = "";
                    $pass = 1;
                }

                if ($key->pre_id) {


                    $cc = DB::table('presentation_key')
                        ->where('user_id', $uid)
                        ->where('book_id', $key->pre_id)
                        ->count();

                    if ($cc > 0) {
                        $p = DB::table('presentation_key')
                            ->where('user_id', $uid)
                            ->where('book_id', $key->pre_id)
                            ->delete();
                    }

                    $p = new PresentationKey();
                    $p->book_id = $key->pre_id;
                    $p->pro_key = $key->pro_key;
                    $p->user_id = $uid;
                    $p->issu_date = $date;
                    $p->exp_date = $exp;
                    $p->type = $key->type;
                    $p->upto = $key->upto;
                    $p->save();
                }

                $cc = DB::table('html_book_key')
                    ->where('user_id', $uid)
                    ->where('book_id', $key->book_id)
                    ->count();

                if ($cc > 0) {
                    $p = DB::table('html_book_key')
                        ->where('user_id', $uid)
                        ->where('book_id', $key->book_id)
                        ->delete();
                }

                $p = HtmlBookKey::find($key->id);
                $p->user_id = $uid;
                $p->issu_date = $date;
                $p->exp_date = $exp;
                $p->status = 1;
                $p->save();

                $msg = "Added";
                $pass = 1;
            } else {
                $msg = "This key already used";
            }
        }

        return compact('pass', 'msg');
    }

    public function test()
    {
        // $s = Space::all();
        // foreach($s as $r){
        //     $ss = Space::find($r->id);
        //     $ss->skey = 'RS'. rand(1111111,9999999);
        //     $ss->update();
        // }
        $r = DB::table('hub_collection')->get();
        foreach ($r as $a) {
            $aa = HubCollection::find($a->id);
            $aa->name = trim($a->name);
            $aa->update();
        }
    }

    public function guest(Request $request)
    {
        return view('auth.guest');
    }

    public function guest_login(Request $request)
    {
        $request->validate([
            'first' => 'required',
            'last' => 'required',
            'email' => 'required|email|unique:users,email'
        ]);

        $uu = new HubUser();
        $uu->name = $request->first . ' ' . $request->last;
        $uu->email = $request->email;
        $uu->password = Hash::make(rand(1111, 9999));
        $uu->ins_id = 1;
        $uu->guest = 1;
        $uu->save();

        //return $uu;

        $u = new User();
        $u->name = $request->first . ' ' . $request->last;
        $u->email = $request->email;
        $u->password = Hash::make(rand(1111, 9999));
        $u->ins_id = 1;
        $u->guest = 1;
        $u->uid = $uu->id;
        $u->save();

        Auth::login($u);
        return redirect('/live_activity/' . $request->live);
    }

    public function login(Request $request)
    {
        if ($request->token == env('API_TOKEN')) {
            $error = true;
            $user = HubUser::where('email', $request->email)->first();
            if ($user != null) {
                if (Hash::check($request->password, $user->password)) {
                    $error = false;
                    $msg = 'Login success';
                    return compact('user', 'error', 'msg');
                } else {
                    $msg = 'Incorrect Password';
                }
            } else {
                $msg = 'User not found';
            }

            return compact('error', 'msg');
        }
    }

    public function register(Request $request)
    {
        if ($request->token == env('API_TOKEN')) {
            $error = true;
            $msg = '';
            $user = HubUser::where('email', $request->email)->first();
            if ($user == null) {
                $h = new HubUser();
                $h->name = $request->name;
                $h->email = $request->email;
                $h->gender = $request->gender;
                $h->password = Hash::make($request->password);
                $h->type = 1;
                $h->save();

                $msg = 'Register successfull';
            } else {
                $msg = 'Email address already exists';
            }

            return compact('error', 'msg');
        }
    }

    public function imageUpload(Request $request)
    {
        $path = 'storage/' . $request->file->store('media', 'public');
        return asset($path);
    }

    public function institite_list(Request $request)
    {
        $data = DB::table('hub_users')->where('type', 3)->where('status', 1)->get();
        return compact('data');
    }

    public function rcVerification(Request $request)
    {

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.quickekyc.com/api/v1/rc/rc-full',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{
            "id_number": "' . $request->id_number . '",
            "key": "c5d2c150-e975-4653-9f64-204d781a177c"
        }',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        return $response;
    }

    public function text()
    {
        $u = User::where('uid', 1)->first();
        Auth::login($u);
        return redirect('/teacher/dashboard');
    }

    public function password_resend(Request $request)
    {
        $user = HubUser::find($request->id);
        if ($user == null) {
            return "No user";
        }
        $user->password = Hash::make($request->password);
        $user->update();
        $data = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'password' => $request->password,
        ];

        $sub = 'Welcome to RoznaHub';
        //return $c;
        Mail::to($user->email)->send(new PasswordSend($data, $sub));
    }

    public function space_present(Request $request)
    {
        $data = '';
        if ($request->cid) {
            $con = DB::table('space_content')
                ->leftJoin('hub_users', 'hub_users.id', '=', 'space_content.uid')
                ->leftJoin('hub_space', 'hub_space.id', '=', 'space_content.sid')
                ->where('space_content.id', $request->cid)
                ->select('space_content.*', 'hub_users.name', 'hub_users.profile', 'hub_space.like_btn', 'hub_space.comment', 'hub_space.rating', 'hub_space.check_btn', 'hub_space.check_value', 'hub_space.thr_id')
                ->orderBy('indexing', 'asc')
                ->get();
        } else {
            $con = DB::table('space_content')
                ->leftJoin('hub_users', 'hub_users.id', '=', 'space_content.uid')
                ->leftJoin('hub_space', 'hub_space.id', '=', 'space_content.sid')
                ->where('sid', $request->id)
                ->select('space_content.*', 'hub_users.name', 'hub_users.profile', 'hub_space.like_btn', 'hub_space.comment', 'hub_space.rating', 'hub_space.check_btn', 'hub_space.check_value', 'hub_space.thr_id')
                ->orderBy('indexing', 'asc')
                ->get();
        }
        $s = Space::find($request->id);
        foreach ($con as $c) {
            $data .= ' <a href="https://your-link-here.com" class="content-card d-block">';
            if($c->type==1){
                $data .= '<img src="' . $c->content . '" class="img-fluid rounded w-100 content-img" alt="explore image">';
            }else if($c->type==2){
                $data .= '<iframe class="youtube_player" src="https://www.youtube.com/embed/' . $c->content . '" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen=""></iframe>';
            }

            $data .= '<div class="content-text">
            ' . $c->description . '
            </div>
        </a>';
        }

        return compact('data');
    }
}
