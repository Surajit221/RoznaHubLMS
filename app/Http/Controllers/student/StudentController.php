<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\HubUser;
use App\Models\RoznaShelf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class StudentController extends Controller
{
    public function index(){
        $navActive = 'dashboard';
        $teachers = DB::table('hub_users as T')
            ->join('hub_users as I', 'T.ins_id', '=', 'I.id')
            ->select('T.name as teacher_name', 'I.name as ins_name', 'T.profile')
            ->where('T.type', 2)
            ->where('T.ins_id', Auth::user()->ins_id)
            ->get();

        return view('student.dashboard', compact('navActive','teachers'));
    }

    public function my_courses(Request $request){
        $data = $this->myCourses();
        $navActive = 'my_courses';
        return view('student.course', compact('data', 'navActive'));
    }

    public function course_view($id){
        return redirect();
    }

    public function profile(){
        $uid = Auth::user()->uid;
        $navActive = "profile";
        $user = HubUser::find($uid);
        return view('student.profile', compact('navActive', 'user'));
    }

    public function edit_profile()
    {
        $navActive = "profile";
        $user = HubUser::find(Auth::user()->uid);
        return view('student.edit_profile', compact('navActive', 'user'));
    }

    public function myCourses(){
        $data = DB::table('course_students')
        ->join('hub_course', 'hub_course.id', '=', 'course_students.cid')
        ->where('course_students.std_id', Auth::user()->uid)
        ->select('hub_course.*')
        ->orderBy('course_students.id', 'asc')
        ->get();

        $course = array();
        foreach ($data as $r) {
            if (strpos($r->icon, 'https://') !== false) {
                $icon = $r->icon;
            } else {
                $icon = ($r->icon) ? env('ELEVATE_URL') . $r->icon : env('COURSE_IMG');
            }
            $course[] = array(
                'id' => $r->id,
                'name' => $r->name,

                'start' => date('d-M-Y', strtotime($r->start)),
                'end' => date('d-M-Y', strtotime($r->end)),
                'icon' => $icon,
                'ins_id' => $r->ins_id,
                'thr_id' => $r->thr_id,
                'ckey' => $r->ckey,
                'type' => $r->type,
                'description' => $r->description,
                'category' => $r->category,
                'created_by' => $r->created_by,
                'created_at' => $r->created_at,
            );
        }

        return $course;
    }

    public function rozna_space($course_id = null)
    {
        $navActive = "rozna_space";

        $user_id = Auth::user()->uid;

        $search_course_id = '';
        $course = $this->myCourses();
        $couse_count = count($course);
        if ($couse_count > 0) {
            if ($course_id == null) {

                $get_first_course = DB::table('course_students')->where('std_id', $user_id)->orderBy('id', 'asc')->first();
                $search_course_id = $get_first_course->cid;
            } else {
                $search_course_id = $course_id;
            }
        }

        // echo '<pre>';
        // print_r($course);
        // echo '</pre>';
        // die();

        $space_data = DB::table('hub_space')->where('cid', $search_course_id)->where('status', 1)->get();

        // echo '<pre>';
        // print_r($space_data);
        // echo '</pre>';

        return view('student.rozna_space', compact('navActive', 'couse_count', 'course', 'space_data', 'search_course_id'));
    }

    public function elevate()
    {
        $navActive = "elevate";

        $user_id = Auth::user()->uid;



        $pre = DB::table('presentation')->where('thr_id', 0)->where('status', 1)->get();

        return view('student.elevate', compact('navActive', 'pre'));
    }

    public function rozna_shelf()
    {
        $navActive = "rozna_shelf";
        $data = DB::table('db_book')->get();

        return view('student.rozna_shelf', compact('navActive', 'data'));
    }

    public function rozna_shelf_view($id)
    {
        $data = DB::table('db_book')->where('id', $id)->first();
        $key = DB::table('product_key')->where('book_id', $id)->where('user_id', Auth::user()->uid)->where('status', 1)->first();
        //return $key;
        if (Session::has('has_key')) {
            Session::forget('has_key');
        }
        if ($key != null) {
            $today = date('Y-m-d');
            if (strtotime($key->exp_date) >= strtotime($today)) {
                Session::put('has_key', $id);
                $b = RoznaShelf::find($id);
                $b->views += 1;
                $b->update();
            }
        }
        return view('student.shelf_view', compact('data'));
    }

    public function product()
    {
        $navActive = "product";
        $shelf = DB::table('product_key')
            ->leftJoin('db_book', 'db_book.id', 'product_key.book_id')
            ->where('product_key.user_id', Auth::user()->uid)
            ->where('product_key.status', 1)
            ->select('db_book.*', 'product_key.exp_date')
            ->get();

        $html = DB::table('html_book_key')
            ->leftJoin('html_book', 'html_book.id', 'html_book_key.book_id')
            ->where('html_book_key.user_id', Auth::user()->uid)
            ->where('html_book_key.status', 1)
            ->select('html_book.*', 'html_book_key.exp_date')
            ->get();

        $pre = DB::table('presentation_key')
            ->leftJoin('presentation', 'presentation.id', 'presentation_key.book_id')
            ->where('presentation_key.user_id', Auth::user()->uid)
            ->where('presentation_key.status', 1)
            ->select('presentation.*', 'presentation_key.exp_date')
            ->get();

        return view('student.product', compact('navActive', 'shelf', 'html', 'pre'));
    }

}
