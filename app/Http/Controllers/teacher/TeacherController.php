<?php

namespace App\Http\Controllers\teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Course;
use App\Models\User;
use App\Models\StudentCourse;
use App\Models\CoTeacherCourse;
use App\Models\Space;
use App\Models\PostLike;
use App\Models\PostRating;
use App\Models\PostComment;
use App\Models\SpacePost;
use App\Models\SpaceContent;
use App\Models\Note;
use App\Models\NoteShare;
use App\Models\Resource;
use App\Models\ResourceQuestion;
use App\Imports\StudentsImport;
use App\Models\CourseStudent;
use App\Models\HubCollection;
use App\Models\HubUser;
use App\Models\PresentationKey;
use App\Models\ProductKey;
use App\Models\ResourcesAssignment;
use App\Models\ResourcesStudent;
use App\Models\ResourcesVideos;
use App\Models\ResourceViews;
use App\Models\RoznaShelf;
use App\Models\SpaceScale;
use App\Models\SubtitleCount;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Http;
use DateInterval;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use PDO;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $navActive = "home";
        $user_id = Auth::user()->uid;

        $category = DB::table('category')->get();
        $teachers = DB::table('hub_users as T')
            ->join('hub_users as I', 'T.ins_id', '=', 'I.id')
            ->select('T.name as teacher_name', 'I.name as ins_name', 'T.profile')
            ->where('T.type', 2)
            ->where('T.ins_id', Auth::user()->ins_id)
            ->get();

        if ($request->ajax()) {
            $data = $request->all();
            if (isset($data['category_id'])) {
                $category_id = $data['category_id'];
                $recommendation_course = DB::table('hub_course')
                    ->join('category', 'hub_course.category', '=', 'category.id')
                    ->join('hub_users', 'hub_users.id', '=', 'hub_course.thr_id')
                    ->select('hub_course.id as course_id', 'hub_course.icon', 'category.name as category_name', 'hub_course.name as course_name', 'hub_users.name as teacher_name', 'hub_users.profile as teacher_image')
                    ->where('hub_course.thr_id', $user_id)
                    ->where('hub_course.category', $data['category_id'])
                    ->orderBy('hub_course.id', 'desc')->take(4)
                    ->get();
            }

            return view('teacher.home_course_record', compact('recommendation_course'))->render();
        } else {
            $recommendation_course = DB::table('hub_course')
                ->join('category', 'hub_course.category', '=', 'category.id')
                ->join('hub_users', 'hub_users.id', '=', 'hub_course.thr_id')
                ->select('hub_course.id as course_id', 'hub_course.icon', 'category.name as category_name', 'hub_course.name as course_name', 'hub_users.name as teacher_name', 'hub_users.profile as teacher_image')
                ->where('hub_course.thr_id', $user_id)
                ->orderBy('hub_course.id', 'desc')->take(4)
                ->get();
        }

        $popular_courses = DB::table('hub_course as C')
            ->join('hub_users as T', 'C.thr_id', '=', 'T.id')
            ->select('C.icon', 'C.name as course_name', 'T.name as teacher_name', 'T.profile')
            ->where('C.thr_id', $user_id)
            ->orderBy('C.id', 'desc')->take(4)
            ->get();
        // echo '<pre>';
        // print_r($recommendation_course);
        return view('teacher.dashboard', compact('navActive', 'category', 'recommendation_course', 'teachers', 'popular_courses'));
    }

    public function profile()
    {
        $uid = Auth::user()->uid;
        $navActive = "profile";
        $user = HubUser::find($uid);
        $c = Course::where('thr_id', $uid)->get();
        $s = Space::where('thr_id', $uid)->get();
        $l = Resource::where('user_id', $uid)->get();
        $n = Note::where('uid', $uid)->get();
        return view('teacher.profile', compact('navActive', 'user', 'c', 's', 'l', 'n'));
    }

    public function edit_profile()
    {
        $navActive = "profile";
        $user = HubUser::find(Auth::user()->uid);
        return view('teacher.edit_profile', compact('navActive', 'user'));
    }

    public function edit_profile_save(Request $request)
    {

        if ($request->ajax()) {

            $data = $request->all();

            $hostwithHttp = request()->getSchemeAndHttpHost();

            $validation_error = false;

            $imageLink = '';
            $imageLink2 = '';
            $current_password = false;
            $ispassword = false;

            $errors = [];

            if ($data['full_name'] == '') {
                $validation_error = true;
                $error_array = ['key' => 'full_name', 'message' => 'Full Name is required.'];
                array_push($errors, $error_array);
            }

            if ($request->hasFile('profile_image')) {
                $profile_image = time() . '.' . $request->profile_image->extension();
                $ext = $request->profile_image->extension();
                $allowed = array('gif', 'png', 'jpg');
                if (!in_array($ext, $allowed)) {
                    $validation_error = true;
                    $error_array = ['key' => 'profile_image', 'message' => 'Profile image allowed (jpg, png, gif).'];
                    array_push($errors, $error_array);
                } else if ($validation_error == false) {
                    $imageLink = $hostwithHttp . '/assets/profile_images/' . $profile_image;
                    $request->profile_image->move(public_path('assets/profile_images'), $profile_image);
                }
            }

            if ($request->hasFile('background_image')) {
                $background_image = time() . '.' . $request->background_image->extension();
                $ext = $request->background_image->extension();
                $allowed = array('gif', 'png', 'jpg');
                if (!in_array($ext, $allowed)) {
                    $validation_error = true;
                    $error_array = ['key' => 'background_image', 'message' => 'Background image allowed (jpg, png, gif).'];
                    array_push($errors, $error_array);
                } else if ($validation_error == false) {
                    $imageLink2 = $hostwithHttp . '/assets/background_image/' . $background_image;
                    $request->background_image->move(public_path('assets/background_image'), $background_image);
                }
            }

            if ($data['current_password'] <> '') {

                if (!Hash::check($data['current_password'], Auth::user()->password)) {
                    $validation_error = true;
                    $error_array = ['key' => 'current_password', 'message' => 'Current password does not match.'];
                    array_push($errors, $error_array);
                } else {
                    $current_password = true;
                }
            }

            if ($data['new_password'] <> '' && $current_password == true) {

                if ($data['new_password'] <> $data['confirm_password']) {
                    $validation_error = true;
                    $error_array = ['key' => 'confirm_password', 'message' => 'Confirm password does not match.'];
                    array_push($errors, $error_array);
                } else {
                    $ispassword = true;
                }
            } else if ($data['new_password'] <> '' && $current_password == false) {
                $validation_error = true;
                $error_array = ['key' => 'current_password', 'message' => 'Current password does not match.'];
                array_push($errors, $error_array);
            }

            if ($validation_error == false) {

                // Hash::make('secret');
                $user_id = Auth::user()->uid;
                $user = User::find($user_id);
                $user->name = $data['full_name'];
                $user->phone = $data['phone'];
                $user->bio = $data['bio'];
                if ($ispassword == true) {
                    $user->password = Hash::make($data['new_password']);
                }
                if ($imageLink <> '') {
                    $user->profile = $imageLink;
                }
                if ($imageLink2 <> '') {
                    $user->background = $imageLink2;
                }
                $user->save();
                return response()->json(['success' => 'Profile update successfully.']);
            } else {
                return response()->json(['error' => $errors]);
            }
        }
    }

    public function teacher_profile_update(Request $request)
    {

        // return $request;
        $uid = Auth::user()->uid;
        $u = HubUser::find($uid);
        $u->name = $request->name;
        $u->phone = $request->phone;
        $u->about = $request->bio;
        $u->gender = $request->gender;
        if ($request->profile) {
            $u->profile = $request->profile;
        }
        if ($request->cover) {
            $u->cover = $request->cover;
        }
        $u->update();

        $u = User::where('uid', $uid)->first();
        $u->name = $request->name;
        $u->phone = $request->phone;
        $u->about = $request->bio;
        $u->gender = $request->gender;
        if ($request->profile) {
            $u->profile = $request->profile;
        }
        if ($request->cover) {
            $u->cover = $request->cover;
        }
        $u->update();

        return back();
    }

    public function password_update(Request $request)
    {
        $uid = Auth::user()->uid;
        $u = HubUser::find($uid);

        // $request->validate([
        //     'password' => 'same:cpass'
        // ]);

        if (password_verify($request->curr_pass, $u->password)) {
            $u->password = Hash::make($request->pass);
            $u->update();
        } else {
            Session::flash('error', 'asa');
        }

        return back();
    }

    public function my_courses(Request $request)
    {
        $navActive = "my_courses";
        $user_id = Auth::user()->uid;

        $category = DB::table('category')->get();


        return view('teacher.my_courses', compact('navActive', 'category'));
    }

    public function coursefind(Request $request)
    {
        $data = '';
        $c = $this->myCource($request->data, 'desc', $request->cat);
        foreach ($c as $r) {
            //$icon = ($r['icon'])?$r['icon']:asset('logo.png');
            $data .= '
                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 col-6 card-col">';
            // if (env('APP_ENV') == 'local') {
            //     $data .= '<a href="http://192.168.29.191:5000/elevate_courses_view?id=1&uid=' . Auth::user()->uid . '&cid=' . $r['id'] . '"
            //                                 target="_blank">';
            // } else {
            //     $data .= '<a href="https://new.roznahub.com/elevate_courses_view?id=6&uid=' . Auth::user()->uid . '&cid=' . $r['id'] . '"
            //                                     target="_blank">';
            // }

            $data .= '<a href="/teacher/edit_course/' . $r['id'] . '">';

            $data .= '<div class="card-light">
                            <div class="card-img">
                                <img src="' . $r['icon'] . '"
                                    alt="' . $r['name'] . '" />
                            </div>
                            <div class="card-content">
                                <span class="course-card-badge">' . $r['category'] . '</span>
                                <h5 class="course-card-title">' . $r['name'] . '</h5>
                                <div class="card-date-length">
                                    <span>' . $r['start'] . ' <span class="card-dot"></span> ' . $r['end'] . '</span>
                                </div>
                                <div class="card-date-length">
                                    <span>Owner: ' . $r['owner'] . '</span>
                                </div>
                                </a>
                                <div class="card-button">
                                    <button class="card-btn delete" id="' . $r['id'] . '">
                                        <span class="card-delete" ><img src="' . url('assets/images/create-cource/delete.svg') . '" alt="">Delete</span>
                                    </button>
                                    <button class="card-btn edit" id="' . $r['id'] . '">
                                        <span class="card-edit"><img src="' . url('assets/images/create-cource/edite.svg') . '" alt="">Edit</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>';
        }

        return $data;
    }

    public function myCource($q = '', $order = 'asc', $cat = '')
    {
        $c = DB::table('hub_course')
            ->join('hub_users', 'hub_users.id', 'hub_course.thr_id')
            ->where('hub_course.thr_id', Auth::user()->uid);
        if ($cat != '') {
            $c = $c->where('hub_course.category', '=', $cat);
        }
        if ($q != '') {
            $c = $c->where('hub_course.name', 'like', '%' . $q . '%');
        }

        $c = $c->orderBy('hub_course.id', $order)
            ->select('hub_course.*', 'hub_users.name as owner')
            ->get();

        $course = array();
        foreach ($c as $r) {
            if (strpos($r->icon, 'https://') !== false) {
                $icon = $r->icon;
            } else {
                $icon = ($r->icon) ? env('ELEVATE_URL') . $r->icon : env('COURSE_IMG');
            }
            $course[] = array(
                'id' => $r->id,
                'name' => $r->name,
                'owner' => $r->owner,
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

        $cc = DB::table('co_teachers')
            ->join('hub_course', 'hub_course.id', '=', 'co_teachers.cid')
            ->join('hub_users', 'hub_users.id', 'hub_course.thr_id')
            ->where('co_teachers.thr_id', Auth::user()->uid);
        if ($cat != '') {
            $cc = $cc->where('hub_course.category', '=', $cat);
        }
        if ($q != '') {
            $cc = $cc->where('hub_course.name', 'like', '%' . $q . '%');
        }
        $cc = $cc->orderBy('id', $order)
            ->select('hub_course.*', 'hub_users.name as owner')
            ->get();

        foreach ($cc as $r) {
            if (strpos($r->icon, 'https://') !== false) {
                $icon = $r->icon;
            } else {
                $icon = ($r->icon) ? env('ELEVATE_URL') . $r->icon : env('COURSE_IMG');
            }
            $course[] = array(
                'id' => $r->id,
                'name' => $r->name,
                'owner' => $r->owner,
                'start' => $r->start,
                'end' => $r->end,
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

    public function add_new_course()
    {
        $navActive = "my_courses";
        $category = DB::table('category')->get();
        $students_data = DB::table('hub_users')
            ->where('type', 1)
            ->where('ins_id', Auth::user()->ins_id)
            ->get();
        // echo '<pre>';
        // print_r($students_data);
        // echo '</pre>';
        $countAllStudent = count($students_data);

        $teachers_data = DB::table('hub_users')
            ->where('type', 2)
            ->where('ins_id', Auth::user()->ins_id)
            ->get();

        $countAllTeacher = count($teachers_data);
        $cat = DB::table('category')->get();
        $cid = 'tm' . time();
        $group = DB::table('groups')
            ->where('thr_id', Auth::user()->uid)
            ->orderBy('id', 'desc')
            ->limit(6)->get();
        return view('teacher.new_course', compact('navActive', 'category', 'students_data', 'countAllStudent', 'teachers_data', 'countAllTeacher', 'cat', 'group', 'cid'));
    }

    public function bulkStdDownload()
    {
        $file = public_path() . "/bulk_assign.csv";

        $headers = array(
            'Content-Type: application/pdf',
        );

        return response()->download($file, time() . '_bulk_student.csv', $headers);
    }

    public function assignBulkStd(Request $request)
    {

        if (!empty($request->file)) {
            if (is_uploaded_file($request->file)) {

                $csvFile = fopen($request->file, 'r');

                fgetcsv($csvFile);

                while (($line = fgetcsv($csvFile)) !== FALSE) {
                    $email = $line[1];
                    $key = $line[2];
                    $cid = $request->cid;

                    $u = DB::table('hub_users')
                        ->where('email', $email)
                        ->first();

                    if ($u != null) {
                        $uid = $u->id;
                        $cc = DB::table('course_students')
                            ->where('cid', $cid)
                            ->where('ins_id', Auth::user()->ins_id)
                            ->where('std_id', $uid)
                            ->first();

                        if ($cc == null) {
                            $s = new CourseStudent();
                            $s->std_id = $uid;
                            $s->cid = $cid;
                            $s->ins_id = Auth::user()->ins_id;
                            $s->save();

                            $this->masterKeyAssign($key, $uid);
                        }
                    }
                }
            }
        }
    }

    public function masterKeyAssign($key, $uid)
    {
        $k = DB::table('html_book_key')
            ->where('pro_key', $key)
            ->first();

        if ($k != null && $k->user_id == '') {
            $date = date('Y-m-d H:i');
            $day = $k->upto;
            $exp = date('Y-m-d H:i', strtotime('+' . $day . 'Days', strtotime($date)));

            if ($k->rozna_shelf_id) {
                $p = DB::table('product_key')
                    ->where('user_id', $uid)
                    ->where('book_id', $k->rozna_shelf_id)
                    ->first();
                $pp = ProductKey::find($p->id);
                $pp->status = 0;
                $pp->update();

                $pn = new ProductKey();
                $pn->book_id = $k->rozna_shelf_id;
                $pn->pro_key = $k->pro_key;
                $pn->user_id = $uid;
                $pn->issu_date = $date;
                $pn->exp_date = $exp;
                $pn->type = 2;
                $pn->upto = $k->upto;
                $pn->save();
            }

            if ($k->pre_id) {
                $p = DB::table('presentation_key')
                    ->where('user_id', $uid)
                    ->where('book_id', $k->pre_id)
                    ->first();
                $pp = PresentationKey::find($p->id);
                $pp->status = 0;
                $pp->update();

                $pn = new PresentationKey();
                $pn->book_id = $k->pre_id;
                $pn->pro_key = $k->pro_key;
                $pn->user_id = $uid;
                $pn->issu_date = $date;
                $pn->exp_date = $exp;
                $pn->type = 2;
                $pn->upto = $k->upto;
                $pn->save();
            }

            $h = DB::table('html_book_key')
                ->where('user_id', $uid)
                ->where('book_id', $k->pre_id)
                ->update([
                    'status' => 0
                ]);

            $k->user_id = $uid;
            $k->issu_date = $date;
            $k->exp_date = $exp;
            $k->status = 1;
            $k->update();
        }
    }

    public function courseDel(Request $request)
    {
        $d = Course::find($request->course_id);
        $d->delete();

        return $d;
    }

    public function saved_course(Request $request)
    {

        if ($request->isMethod('post')) {
            $data = $request->all();
            $hostwithHttp = request()->getSchemeAndHttpHost();

            // echo '<pre>';
            // print_r($data);
            // $input['student_asign'] = $request->input('student_asign');
            if ($data['api_image_link'] == '') {
                $validator = Validator::make($request->all(), [
                    'category' => 'required',
                    'course_name' => 'required',
                    'start_date' => 'required',
                    'end_date' => 'required',
                    'course_image1' => 'image|mimes:jpg,jpeg,png',
                    'student_assign' => 'required',
                    //'teacher_assign' => 'required',

                ], [
                    'category.required' => 'Please provide a category',
                    'course_name.required' => 'Please provide a course name',
                    'start_date.required' => 'Please provide a start date',
                    'end_date.required' => 'Please provide a end date',
                    'course_image1.image' => 'Please provide a valid course image',
                    'course_image1.mimes' => 'Invlid Image (Valid image: jpg,jpeg,png)',
                    'student_assign.required' => 'Please assign student',
                    // 'teacher_assign.required' => 'Please assign teacher',
                ]);
            } else {
                $validator = Validator::make($request->all(), [
                    'category' => 'required',
                    'course_name' => 'required',
                    'start_date' => 'required',
                    'end_date' => 'required',
                    'student_assign' => 'required',
                    //'teacher_assign' => 'required',

                ], [
                    'category.required' => 'Please provide a category',
                    'course_name.required' => 'Please provide a course name',
                    'start_date.required' => 'Please provide a start date',
                    'end_date.required' => 'Please provide a end date',
                    'student_assign.required' => 'Please assign student',
                    // 'teacher_assign.required' => 'Please assign teacher',
                ]);
            }


            if ($validator->passes()) {

                if ($request->hasFile('course_image1')) {
                    //$courseImage1 = 'ci1_' . time() . '.' . $request->course_image1->extension();
                    //$imageLink = $hostwithHttp . '/assets/course_images/' . $courseImage1;
                    $imageLink = 'storage/' . $request->course_image1->store('course', 'public');
                    //$request->course_image1->move(public_path('assets/course_images'), $courseImage1);
                }


                $start_date = explode('-', $data['start_date']);
                $start_date = $start_date[2] . '-' . $start_date[1] . '-' . $start_date[0];
                // YYYY-MM-DD

                $end_date = explode('-', $data['end_date']);
                $end_date = $end_date[2] . '-' . $end_date[1] . '-' . $end_date[0];
                // YYYY-MM-DD

                $user_id = Auth::user()->uid;

                $course = new Course();
                $course->name = $data['course_name'];
                $course->start = $start_date;
                $course->end = $end_date;
                $course->thr_id = $user_id;
                if ($data['api_image_link'] == '') {
                    $course->icon = $imageLink;
                } else {
                    $course->icon = $data['api_image_link'];
                }
                $course->category = $data['category'];

                $save_course = $course->save();

                if ($save_course) {
                    $insert_course_id = $course->id;

                    $student_assign = [];
                    foreach ($data['student_assign'] as $value) {
                        $studentCourse = new StudentCourse();
                        $studentCourse->std_id = $value;
                        $studentCourse->cid = $insert_course_id;
                        $studentCourse->save();
                        array_push($student_assign, $value);
                    }
                    $teacher_assign = [];
                    if (isset($data['teacher_assign'])) {
                        foreach ($data['teacher_assign'] as $value) {
                            $coTeacherCourse = new CoTeacherCourse();
                            $coTeacherCourse->cid = $insert_course_id;
                            $coTeacherCourse->thr_id = $value;
                            $coTeacherCourse->save();
                            array_push($teacher_assign, $value);
                        }
                    }

                    $teacher_add_option = [];

                    if (array_key_exists('teacher_add_option', $data)) {
                        // $teacher_add_option = true;
                        foreach ($data['teacher_add_option'] as $value) {
                            DB::update('update co_teachers set add_option = ? where cid = ? and thr_id = ?', [1, $insert_course_id, $value]);

                            array_push($teacher_add_option, $value);
                        }
                    }

                    $teacher_edit_option = [];
                    if (array_key_exists('teacher_edit_option', $data)) {
                        foreach ($data['teacher_edit_option'] as $value) {
                            DB::update('update co_teachers set edit_option = ? where cid = ? and thr_id = ?', [1, $insert_course_id, $value]);

                            array_push($teacher_edit_option, $value);
                        }
                    }
                }


                // return response()->json(['data'=>$data, 'courseImage1'=>$courseImage1]);
                return response()->json(['success' => 'Your data seved successfully.', 'student_assign' => $student_assign, 'teacher_assign' => $teacher_assign, 'teacher_add_option' => $teacher_add_option, 'teacher_edit_option' => $teacher_edit_option]);
            }
            return response()->json(['error' => $validator->errors()]);
        }
    }

    public function edit_course($id)
    {

        $navActive = "my_courses";
        $category = DB::table('category')->get();
        $students_data = DB::table('hub_users')
            ->where('type', 1)
            ->where('ins_id', Auth::user()->ins_id)
            ->get();
        // echo '<pre>';
        // print_r($students_data);
        // echo '</pre>';
        $countAllStudent = count($students_data);

        $teachers_data = DB::table('hub_users')
            ->where('type', 2)
            ->where('ins_id', Auth::user()->ins_id)
            ->get();

        $countAllTeacher = count($teachers_data);
        $cat = DB::table('category')->get();
        $c = Course::find($id);
        $cid = $id;
        $group = DB::table('groups')
            ->where('thr_id', Auth::user()->uid)
            ->orderBy('id', 'desc')
            ->limit(6)->get();

        $qr = QrCode::size(50)
            ->merge('/storage/app/favicon.png')
            ->generate("lms.roznahub.com/std_join/$c->ckey");

        $qr2 = QrCode::size(400)
            ->merge('/storage/app/favicon.png')
            ->generate("lms.roznahub.com/std_join/$c->ckey");
        return view('teacher.edit_course', compact('navActive', 'category', 'students_data', 'countAllStudent', 'teachers_data', 'countAllTeacher', 'cat', 'group', 'cid', 'c', 'qr', 'qr2'));
    }

    public function update_course(Request $request)
    {

        // if ($request->isMethod('post')) {
        //     $data = $request->all();
        //     $hostwithHttp = request()->getSchemeAndHttpHost();

        //     // echo '<pre>';
        //     // print_r($data);
        //     // $input['student_asign'] = $request->input('student_asign');

        //     $validator = Validator::make($request->all(), [
        //         'category' => 'required',
        //         'course_name' => 'required',
        //         'start_date' => 'required',
        //         'end_date' => 'required',
        //         'student_assign' => 'required',
        //         //'teacher_assign' => 'required',

        //     ], [
        //         'category.required' => 'Please provide a category',
        //         'course_name.required' => 'Please provide a course name',
        //         'start_date.required' => 'Please provide a start date',
        //         'end_date.required' => 'Please provide a end date',
        //         'student_assign.required' => 'Please assign student',
        //         //'teacher_assign.required' => 'Please assign teacher',
        //     ]);

        //     if ($validator->passes()) {
        //         $imageLink = '';
        //         if ($request->hasFile('course_image1')) {
        //             $courseImage1 = 'ci1_' . time() . '.' . $request->course_image1->extension();
        //             $imageLink = $hostwithHttp . '/assets/course_images/' . $courseImage1;
        //             $request->course_image1->move(public_path('assets/course_images'), $courseImage1);
        //         }


        //         $start_date = explode('-', $data['start_date']);
        //         $start_date = $start_date[2] . '-' . $start_date[1] . '-' . $start_date[0];
        //         // YYYY-MM-DD

        //         $end_date = explode('-', $data['end_date']);
        //         $end_date = $end_date[2] . '-' . $end_date[1] . '-' . $end_date[0];
        //         // YYYY-MM-DD

        //         $user_id = Auth::user()->uid;

        //         $course = Course::find($data['course_id']);
        //         $course->name = $data['course_name'];
        //         $course->start = $start_date;
        //         $course->end = $end_date;
        //         $course->thr_id = $user_id;
        //         if ($imageLink <> '') {
        //             $course->icon = $imageLink;
        //         }
        //         $course->category = $data['category'];

        //         $save_course = $course->save();

        //         if ($save_course) {
        //             DB::table('course_students')->where('cid', $data['course_id'])->delete();
        //             DB::table('co_teachers')->where('cid', $data['course_id'])->delete();

        //             $student_assign = [];
        //             foreach ($data['student_assign'] as $value) {
        //                 $studentCourse = new StudentCourse();
        //                 $studentCourse->std_id = $value;
        //                 $studentCourse->cid = $data['course_id'];
        //                 $studentCourse->save();
        //                 array_push($student_assign, $value);
        //             }
        //             $teacher_assign = [];
        //             if (isset($data['teacher_assign'])) {
        //                 foreach ($data['teacher_assign'] as $value) {
        //                     $coTeacherCourse = new CoTeacherCourse();
        //                     $coTeacherCourse->cid = $data['course_id'];
        //                     $coTeacherCourse->thr_id = $value;
        //                     $coTeacherCourse->save();
        //                     array_push($teacher_assign, $value);
        //                 }
        //             }

        //             $teacher_add_option = [];

        //             if (array_key_exists('teacher_add_option', $data)) {
        //                 // $teacher_add_option = true;
        //                 foreach ($data['teacher_add_option'] as $value) {
        //                     DB::update('update co_teachers set add_option = ? where cid = ? and thr_id = ?', [1, $data['course_id'], $value]);

        //                     array_push($teacher_add_option, $value);
        //                 }
        //             }

        //             $teacher_edit_option = [];
        //             if (array_key_exists('teacher_edit_option', $data)) {
        //                 foreach ($data['teacher_edit_option'] as $value) {
        //                     DB::update('update co_teachers set edit_option = ? where cid = ? and thr_id = ?', [1, $data['course_id'], $value]);

        //                     array_push($teacher_edit_option, $value);
        //                 }
        //             }
        //         }


        //         // return response()->json(['data'=>$data, 'courseImage1'=>$courseImage1]);
        //         return response()->json(['success' => 'Your data updated successfully.', 'student_assign' => $student_assign, 'teacher_assign' => $teacher_assign, 'teacher_add_option' => $teacher_add_option, 'teacher_edit_option' => $teacher_edit_option]);
        //     }
        //     return response()->json(['error' => $validator->errors()]);
        // }
        $c = Course::find($request->cid);
        $c->name = $request->name;
        $c->start = $request->start;
        $c->end = $request->end;
        $c->thr_id = Auth::user()->uid;
        $c->ins_id = Auth::user()->ins_id;
        $c->icon = $request->icon;
        $c->ckey = 'RH' . time();
        $c->description = '';
        $c->category = $request->category;
        $c->created_by = Auth::user()->name;
        $c->update();


        Session::flash('success', 'Course updated');

        return redirect('/teacher/my_courses');
    }

    public function students(Request $request)
    {
        $navActive = "students";
        $students_data = DB::table('hub_users')
            ->where('type', 1)
            ->where('ins_id', Auth::user()->ins_id)
            ->get();

        // echo '<pre>';
        // print_r($students_data);
        $courses = DB::table('hub_course')
            ->where('thr_id', Auth::user()->uid)
            ->get();

        if ($request->ajax()) {
            $query = $request->get('query');
            $query = str_replace(" ", "%", $query);
            if ($query <> '') {
                $students_data = DB::table('hub_users')
                    ->where('type', 1)
                    ->where('ins_id', Auth::user()->ins_id)
                    ->where(function ($q) use ($query) {
                        $q->where('name', 'like', '%' . $query . '%')
                            ->orWhere('email', 'like', '%' . $query . '%');
                    })
                    ->paginate(10);
                return view('teacher.student_record', compact('students_data'))->render();
            }
            return view('teacher.student_record', compact('students_data'))->render();
        }
        return view('teacher.students', compact('navActive', 'students_data', 'courses'));
    }

    public function saved_student(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();

            $validator = Validator::make($request->all(), [
                'first_name' => 'required',
                'last_name' => 'required',
                'student_email' => 'required|unique:hub_users,email',
                'password' => 'required',
                'confirm_password' => 'required|same:password',

            ], [
                'first_name.required' => 'Please provide a first name',
                'last_name.required' => 'Please provide a last name',
                'student_email.required' => 'Please provide a email',
                'student_email.email' => 'Please provide a valid email',
                'student_email.unique' => 'This email already register',
                'student_image.image' => 'Please provide a valid image',
                'student_image.mimes' => 'Invlid Image (Valid image: jpg,jpeg,png)',
                'password.required' => 'Please provide a password',
                'confirm_password.required' => 'Please provide a confirm password',
                'confirm_password.same' => 'Confirm password miss match',
            ]);

            $student_image = '';
            if ($validator->passes()) {

                if ($request->hasFile('student_image')) {
                    $student_image = 'std_' . time() . '.' . $request->student_image->extension();
                    $request->student_image->move(public_path('assets/student_image'), $student_image);
                    $student_image = env('APP_URL') . 'assets/student_image/' . $student_image;
                }

                $name = $data['first_name'] . ' ' . $data['last_name'];
                $student = new HubUser();
                $student->name = $name;
                $student->email = $data['student_email'];
                $student->password = Hash::make($data['password']);
                $student->profile = $student_image;
                $student->type = 1;
                $student->ins_id = Auth::user()->ins_id;

                $save_student = $student->save();

                if ($save_student) {
                    $students_data = DB::table('hub_users')
                        ->where('type', 1)
                        ->where('ins_id', Auth::user()->ins_id)
                        ->paginate(10);

                    //return view('teacher.student_record', compact('students_data'))->render();
                    // return response()->json(['success'=>'Your data seved successfully.']);
                    // return view('teacher.student_record', compact('students_data'))->render();
                }
            }
            return response()->json(['error' => $validator->errors()]);
        }
    }

    public function getStudent($id)
    {
        $students_data = User::find($id);

        return response()->json(['data' => $students_data]);
    }

    public function update_student(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();

            $validator = Validator::make($request->all(), [
                'update_full_name' => 'required',
                'update_student_email' => 'required',
                'update_confirm_password' => 'same:password',

            ], [
                'update_full_name.required' => 'Please provide a full name',
                'update_student_email.required' => 'Please provide a email',
                'update_confirm_password.same' => 'Confirm password miss match',
            ]);

            if ($validator->passes()) {
                $is_image = false;
                $student_image = "";
                if ($request->hasFile('update_student_image')) {
                    $student_image = 'std_' . time() . '.' . $request->update_student_image->extension();
                    $request->update_student_image->move(public_path('assets/student_image'), $student_image);
                    $is_image = true;
                    $student_image = env('APP_URL') . 'assets/student_image/' . $student_image;
                }

                $id = $data['id'];
                $name = $data['update_full_name'];
                $student = HubUser::find($id);
                $student->name = $name;
                //$student->email = $data['update_student_email'];
                if ($data['password'] <> '') {
                    $student->password = Hash::make($data['password']);
                }
                if ($is_image) {
                    $student->profile = $student_image;
                }

                $save_student = $student->save();

                if ($save_student) {
                    $students_data = DB::table('hub_users')
                        ->where('type', 1)
                        ->where('ins_id', Auth::user()->ins_id)
                        ->paginate(10);

                    // return view('teacher.student_record', compact('students_data'))->render();
                    // return response()->json(['success'=>'Your data seved successfully.']);
                    // return view('teacher.student_record', compact('students_data'))->render();
                }
            }
            return response()->json(['error' => $validator->errors()]);
        }
    }

    public function std_sample_download()
    {
        $file = public_path() . '/assets/student.csv';
        $headers = array(
            'Content-Type: application/csv',
        );

        return Response::download($file, 'student.csv', $headers);
    }

    public function upload_student(Request $request)
    {
        if ($request->ajax()) {
            $data = $request->all();

            $validator = Validator::make($request->all(), [
                'upload_student_file' => 'required|mimes:csv,txt',
            ]);

            if ($validator->passes()) {

                // try {

                //     Excel::import(new StudentsImport, $request->file('upload_student_file'));

                //     $students_data = DB::table('hub_users')
                //         ->where('type', 1)
                //         ->where('ins_id', Auth::user()->ins_id)
                //         ->paginate(10);

                //     return view('teacher.student_record', compact('students_data'))->render();
                // } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {

                //     $failures = $e->failures();
                //     return response()->json(['validation_error' => $failures]);
                // }

                $csvFile = fopen($_FILES['upload_student_file']['tmp_name'], 'r');
                fgetcsv($csvFile);

                while (($line = fgetcsv($csvFile)) !== FALSE) {

                    $fname   = $line[0];
                    $lname  = $line[1];
                    $email  = $line[2];
                    $pass = $line[3];

                    $name = $fname . ' ' . $lname;
                    $password = password_hash($pass, PASSWORD_DEFAULT);

                    $c = DB::table('hub_users')->where('email', $email)->count();
                    if ($c == 0) {
                        $u = new HubUser();
                        $u->name = $name;
                        $u->email = $email;
                        $u->password = $password;
                        $u->ins_id = Auth::user()->ins_id;
                        $u->type = 1;
                        $u->save();
                    }
                }
                fclose($csvFile);
            }
            return response()->json(['error' => $validator->errors()]);
        }
    }

    public function delete_student($id)
    {
        $student = HubUser::find($id);
        $delete = $student->delete();
        if ($delete) {
            $d = DB::table('users')
                ->where('uid', $id)
                ->delete();
            // $students_data = DB::table('hub_users')
            //     ->where('type', 1)
            //     ->where('ins_id', Auth::user()->ins_id)
            //     ->paginate(10);

            return response()->json(['success' => 'Deleted successfully.']);
        }
    }

    public function rozna_space($course_id = null)
    {
        $navActive = "rozna_space";

        $user_id = Auth::user()->uid;

        $search_course_id = '';
        $default_one = '';
        $course = DB::table('hub_course')->where('thr_id', $user_id)->orderBy('id', 'asc')->get();
        $couse_count = count($course);
        if ($couse_count > 0) {
            $default_o = DB::table('hub_course')->where('thr_id', $user_id)->where('default_one', 1)->first();
            if ($default_o != null) {
                $default_one = $default_o->id;
            }
            if ($course_id == null) {
                $get_first_course = DB::table('hub_course')->where('thr_id', $user_id)->orderBy('id', 'asc')->first();
                $search_course_id = $get_first_course->id;
                if ($default_o != null) {
                    $search_course_id = $default_o->id;
                }
            } else {
                $search_course_id = $course_id;
            }
        }

        // echo '<pre>';
        // print_r($course);
        // echo '</pre>';
        // die();

        $space_data = DB::table('hub_space')->where('cid', $search_course_id)->get();

        // echo '<pre>';
        // print_r($space_data);
        // echo '</pre>';

        return view('teacher.rozna_space', compact('navActive', 'couse_count', 'course', 'space_data', 'search_course_id', 'default_one'));
    }

    public function space_copy(Request $request)
    {
        $s = Space::find($request->id);
        //return $s;
        $space = new Space();
        $space->name = $s->name . ' Copy';
        $space->thr_id = Auth::user()->uid;
        $space->cid = $request->cid;
        $space->skey = 'RS' . rand(1111111, 9999999);
        $space->description = $s->description;
        $space->layout = $s->layout;
        $space->post = $s->post;
        $space->like_btn = $s->like_btn;
        $space->comment = $s->comment;
        $space->rating = $s->rating;
        $space->check_btn = $s->check_btn;
        $space->username = $s->username;
        $space->activity = $s->activity;
        $space->reactions = $s->reactions;
        $space->save();

        $n = DB::table('space_content')->where('sid', $request->id)->get();
        foreach ($n as $r) {
            $t = new  SpaceContent();
            $t->description = $r->description;
            $t->type = $r->type;
            $t->content = $r->content;
            $t->quiz = $r->quiz;
            $t->sid = $space->id;
            $t->uid = Auth::user()->uid;
            $t->color = $r->color;
            $t->lock_activity = 0;
            $t->layout_size = $r->layout_size;
            $t->status = 0;
            $t->save();

            $c = DB::table('space_scales')->where('cid', $r->id)->get();
            foreach ($c as $rr) {
                $cc = new SpaceScale();
                $cc->sid = $space->id;
                $cc->cid = $t->id;
                $cc->name = $rr->name;
                $cc->color = $rr->color;
                $cc->scale = 0;
                $cc->save();
            }
        }
    }

    public function saved_space(Request $request)
    {

        if ($request->isMethod('post')) {
            $data = $request->all();
            // echo '<pre>';
            // print_r($data);
            // $input['student_asign'] = $request->input('student_asign');

            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'description' => 'required',
                'space_type' => 'required',
            ], [
                'title.required' => 'Please provide a title',
                'description.required' => 'Please provide a description',
                'space_type.required' => 'Please provide a space area',
            ]);

            if ($validator->passes()) {

                $user_id = Auth::user()->uid;


                $space = new Space();
                $space->name = $data['title'];
                $space->thr_id = $user_id;
                $space->skey = 'RS' . rand(1111111, 9999999);
                $space->cid = $data['course_id'];
                $space->description = $data['description'];
                $space->layout = $data['space_type'];

                $space_save = $space->save();

                if ($space_save) {
                    // if($data['space_type']==2){
                    //     return redirect('/teacher/content_space_view/'.$space->id);
                    // }else{
                    //     return redirect('/teacher/wall_space_view/'.$space->id);
                    // }
                    return response()->json(['success' => 'Your data seved successfully.', 'id' => $space->skey]);
                }
            }
            return response()->json(['error' => $validator->errors()]);
        }
    }

    public function spaceMakeDefault(Request $request)
    {

        $hh = DB::table('hub_course')->where('thr_id', Auth::user()->uid)->where('default_one', 1)
            ->update([
                'default_one' => 0
            ]);

        $h = Course::find($request->id);
        $h->default_one = 1;
        $h->update();
    }

    public function wall_space_view($id)
    {

        $navActive = "rozna_space";

        $space_data = Space::find($id);
        $space_id = $space_data->id;


        $posts = DB::table('space_post as POST')
            ->select('POST.id as post_id', 'POST.subject', 'POST.description', 'POST.image', 'POST.video', 'POST.type', 'POST.sid', 'POST.cid', 'POST.total_like', 'POST.uid as post_uid', 'hub_users.name as user_name', 'POST.created_at as post_time')
            ->addSelect(DB::raw('COUNT(LIKE.id) as like_count'))
            ->join('hub_users', 'hub_users.id', '=', 'POST.uid')
            ->leftJoin('post_like as LIKE', function ($join) {
                $join->on('POST.id', '=', 'LIKE.post_id');
                $join->where('LIKE.type', 1);
            })
            ->where('POST.sid', $space_id)
            ->groupBy('POST.id')
            ->get();

        $likes = DB::table('space_post as POST')
            ->join('post_like as LIKE', 'POST.id', '=', 'LIKE.post_id')
            ->where('POST.sid', $space_id)
            ->where('LIKE.type', 1)
            ->get();

        $like_array = json_decode(json_encode($likes), true);

        $uid = Auth::user()->uid;

        // $rating = DB::table('space_post as POST')
        // ->join('post_rating as RATING', 'POST.id', '=', 'RATING.post_id')
        // ->where('POST.sid', $space_id)
        // ->where('RATING.uid', $uid)
        // ->get();

        $avarage_rating = DB::table('space_post as POST')
            ->join('post_like as LIKE', 'POST.id', '=', 'LIKE.post_id')
            ->where('POST.sid', $space_id)
            ->where('LIKE.type', 2)
            ->select(DB::raw('post_id, COUNT(LIKE.id) as rating_count, AVG(rating) as avg_rating'))
            ->groupBy('LIKE.post_id')
            ->get();

        $avarage_rating_array = json_decode(json_encode($avarage_rating), true);
        // echo '<pre>';
        // print_r($avarage_rating_array);
        // echo '</pre>';

        $rating = DB::table('space_post as POST')
            ->join('post_like as LIKE', 'POST.id', '=', 'LIKE.post_id')
            ->where('POST.sid', $space_id)
            ->where('LIKE.type', 2)
            ->get();

        $rating_array = json_decode(json_encode($rating), true);

        // echo '<pre>';
        // print_r($rating_array);
        // echo '</pre>';

        $avarage_score = DB::table('space_post as POST')
            ->join('post_like as LIKE', 'POST.id', '=', 'LIKE.post_id')
            ->where('POST.sid', $space_id)
            ->where('LIKE.type', 3)
            ->select(DB::raw('post_id, COUNT(LIKE.id) as score_count, AVG(rating) as avg_score'))
            ->groupBy('LIKE.post_id')
            ->get();

        $avarage_score_array = json_decode(json_encode($avarage_score), true);
        // echo '<pre>';
        // print_r($avarage_score_array);
        // echo '</pre>';

        $score = DB::table('space_post as POST')
            ->join('post_like as LIKE', 'POST.id', '=', 'LIKE.post_id')
            ->where('POST.sid', $space_id)
            ->where('LIKE.type', 3)
            ->get();

        $score_array = json_decode(json_encode($score), true);

        // echo '<pre>';
        // print_r($score_array);
        // echo '</pre>';

        // $post_comment = PostComment::all();
        $post_comment = DB::table('post_comment')
            ->join('hub_users', 'post_comment.uid', '=', 'hub_users.id')
            ->select('post_comment.id as commment_id', 'post_id', 'comment', 'hub_users.name as user_name', 'uid')
            ->get();

        $post_comment_array = json_decode(json_encode($post_comment), true);



        $post_comment_array2 = array();
        foreach ($post_comment_array as $element) {
            $post_comment_array2[$element['post_id']][] = $element;
        }

        // echo '<pre>';
        // print_r($post_comment_array2);
        // echo '</pre>';

        return view('teacher.wall_space_view', compact('navActive', 'space_id', 'space_data', 'posts', 'like_array', 'rating_array', 'avarage_rating_array', 'score_array', 'avarage_score_array', 'post_comment_array2'));
    }

    public function space_publish_notpublish(Request $request)
    {
        $data = $request->all();
        $space_id = $data['space_id'];
        $status = $data['status'];

        $spaceUpdate = Space::find($space_id);
        $spaceUpdate->status = $status;

        $updated = $spaceUpdate->save();

        return $status;
    }

    public function wall_space_view_setting(Request $request)
    {
        $data = $request->all();
        $id = $data['id'];
        $field_name = $data['field_name'];
        $value = $data['value'];
        $space_data = Space::find($id);
        $space_data->$field_name = $value;
        $space_data->save();
    }

    public function content_space_view($id)
    {

        $navActive = "rozna_space";
        $space_data = Space::find($id);
        $space_id = $space_data->id;

        $space_content = DB::table('space_content as CONTENT')
            ->select('CONTENT.id as content_id', 'CONTENT.description', 'CONTENT.content', 'CONTENT.type', 'hub_users.name as user_name', 'CONTENT.created_at as space_content_time')
            ->join('hub_users', 'hub_users.id', '=', 'CONTENT.uid')
            ->where('CONTENT.sid', $space_id)
            ->groupBy('CONTENT.id')
            ->get();

        // echo '<pre>';
        // print_r($space_content);
        // echo '</pre>';
        $space_content_count = count($space_content);
        // die();
        $posts = DB::table('space_post as POST')
            ->select('POST.id as post_id', 'POST.subject', 'POST.description', 'POST.image', 'POST.video', 'POST.type', 'POST.sid', 'POST.cid', 'POST.total_like', 'POST.uid as post_uid', 'hub_users.name as user_name')
            ->addSelect(DB::raw('COUNT(LIKE.id) as like_count'))
            ->join('hub_users', 'hub_users.id', '=', 'POST.uid')
            ->leftJoin('post_like as LIKE', function ($join) {
                $join->on('POST.id', '=', 'LIKE.post_id');
                $join->where('LIKE.type', 1);
            })
            ->where('POST.sid', $space_id)
            ->groupBy('POST.id')
            ->get();

        $posts_array = json_decode(json_encode($posts), true);

        $likes = DB::table('space_post as POST')
            ->join('post_like as LIKE', 'POST.id', '=', 'LIKE.post_id')
            ->where('POST.sid', $space_id)
            ->where('LIKE.type', 1)
            ->get();

        $like_array = json_decode(json_encode($likes), true);

        $uid = Auth::user()->uid;

        // $rating = DB::table('space_post as POST')
        // ->join('post_rating as RATING', 'POST.id', '=', 'RATING.post_id')
        // ->where('POST.sid', $space_id)
        // ->where('RATING.uid', $uid)
        // ->get();

        $avarage_rating = DB::table('space_post as POST')
            ->join('post_like as LIKE', 'POST.id', '=', 'LIKE.post_id')
            ->where('POST.sid', $space_id)
            ->where('LIKE.type', 2)
            ->select(DB::raw('post_id, COUNT(LIKE.id) as rating_count, AVG(rating) as avg_rating'))
            ->groupBy('LIKE.post_id')
            ->get();

        $avarage_rating_array = json_decode(json_encode($avarage_rating), true);
        // echo '<pre>';
        // print_r($avarage_rating_array);
        // echo '</pre>';

        $rating = DB::table('space_post as POST')
            ->join('post_like as LIKE', 'POST.id', '=', 'LIKE.post_id')
            ->where('POST.sid', $space_id)
            ->where('LIKE.type', 2)
            ->get();

        $rating_array = json_decode(json_encode($rating), true);

        // echo '<pre>';
        // print_r($rating_array);
        // echo '</pre>';

        $avarage_score = DB::table('space_post as POST')
            ->join('post_like as LIKE', 'POST.id', '=', 'LIKE.post_id')
            ->where('POST.sid', $space_id)
            ->where('LIKE.type', 3)
            ->select(DB::raw('post_id, COUNT(LIKE.id) as score_count, AVG(rating) as avg_score'))
            ->groupBy('LIKE.post_id')
            ->get();

        $avarage_score_array = json_decode(json_encode($avarage_score), true);
        // echo '<pre>';
        // print_r($avarage_score_array);
        // echo '</pre>';

        $score = DB::table('space_post as POST')
            ->join('post_like as LIKE', 'POST.id', '=', 'LIKE.post_id')
            ->where('POST.sid', $space_id)
            ->where('LIKE.type', 3)
            ->get();

        $score_array = json_decode(json_encode($score), true);

        // echo '<pre>';
        // print_r($score_array);
        // echo '</pre>';

        // $post_comment = PostComment::all();
        $post_comment = DB::table('post_comment')
            ->join('hub_users', 'post_comment.uid', '=', 'hub_users.id')
            ->select('post_comment.id as commment_id', 'post_id', 'comment', 'hub_users.name as user_name', 'uid')
            ->get();

        $post_comment_array = json_decode(json_encode($post_comment), true);



        $post_comment_array2 = array();
        foreach ($post_comment_array as $element) {
            $post_comment_array2[$element['post_id']][] = $element;
        }

        return view('teacher.content_space_view', compact('navActive', 'space_id', 'space_data', 'space_content', 'space_content_count', 'posts_array', 'like_array', 'rating_array', 'avarage_rating_array', 'score_array', 'avarage_score_array', 'post_comment_array2'));
    }

    public function content_space_view_setting(Request $request)
    {
        $data = $request->all();
        $id = $data['id'];
        $field_name = $data['field_name'];
        $value = $data['value'];
        $space_data = Space::find($id);
        $space_data->$field_name = $value;
        $space_data->save();
    }

    public function like(Request $request)
    {
        $data = $request->all();
        $post_id = $data['post_id'];
        $like_query = $data['like_query'];
        $uid = Auth::user()->uid;

        if ($like_query == 'insert') {

            $like = new PostLike();
            $like->uid = $uid;
            $like->post_id = $post_id;
            $like->save();
        } else {
            DB::table('post_like')->where('post_id', $post_id)->where('uid', $uid)->where('type', 1)->delete();
        }
    }

    public function rating(Request $request)
    {
        $data = $request->all();
        $post_id = $data['post_id'];
        $value = $data['value'];
        $uid = Auth::user()->uid;

        $rating = DB::table('post_like')->where('post_id', $post_id)->where('uid', $uid)->where('type', 2)->first();
        $count = count((array)$rating);
        if ($count == 0) {
            $rating = new PostLike();
            $rating->uid = $uid;
            $rating->post_id = $post_id;
            $rating->rating = $value;
            $rating->type = 2;
            $rating->save();
        } else {
            DB::table('post_like')->where('post_id', $post_id)->where('uid', $uid)->where('type', 2)->update(['rating' => $value]);
        }

        $rating2 = DB::table('post_like')->where('post_id', $post_id)->where('uid', $uid)->where('type', 2)->get();

        return $rating2->count();
    }

    public function score_update(Request $request)
    {

        $data = $request->all();

        $post_id = $data['post_id'];
        $value = $data['score_value'];
        $uid = Auth::user()->uid;

        $count_score = DB::table('post_like')->where('post_id', $post_id)->where('uid', $uid)->where('type', 3)->get();

        // print_r($count_score);
        // echo count($count_score);

        if (count($count_score) == 0) {
            $score = new PostLike();
            $score->uid = $uid;
            $score->post_id = $post_id;
            $score->rating = $value;
            $score->type = 3;
            $score->save();
        } else {
            DB::table('post_like')->where('post_id', $post_id)->where('uid', $uid)->where('type', 3)->update(array('rating' => $value));
        }

        $count_score2 = DB::table('post_like')->where('post_id', $post_id)->where('uid', $uid)->where('type', 3)->get();
        return $count_score2->count();
    }

    public function add_post_comment(Request $request)
    {

        $data = $request->all();
        $post_id = $data['post_id'];
        $uid = Auth::user()->uid;
        $commentText = $data['comment'];

        $comment = new PostComment();
        $comment->comment = $commentText;
        $comment->post_id = $post_id;
        $comment->uid = $uid;
        $comment->save();
        $id = $comment->id;

        echo $id;
    }

    public function update_post_comment(Request $request)
    {

        if ($request->ajax()) {
            $data = $request->all();
            $comment_id = $data['comment_id'];
            $comment = $data['comment'];
            $uid = Auth::user()->uid;

            $validator = Validator::make($request->all(), [
                'comment' => 'required',
            ], [
                'comment.required' => 'Please provide a comment',
            ]);

            if ($validator->passes()) {

                $commentUpdate = PostComment::find($comment_id);
                $commentUpdate->comment = $comment;

                $update_comment = $commentUpdate->save();
            }
            return response()->json(['error' => $validator->errors()]);
        }
    }

    public function comment_delete($id)
    {

        $delete_comment = PostComment::find($id);
        $delete_comment->delete();

        return redirect()->back()->with("comment_deleted", "Your comment deleted successfully.");
    }

    public function add_space_post(Request $request)
    {

        if ($request->ajax()) {
            $data = $request->all();
            $uid = Auth::user()->uid;

            $hostwithHttp = request()->getSchemeAndHttpHost();

            if ($data['api_link'] <> '') {
                $validator = Validator::make($request->all(), [
                    'post_title' => 'required',
                    'textArea' => 'required',
                ], [
                    'post_title.required' => 'Please provide a title',
                    'textArea.required' => 'Please provide a description',
                ]);
            } else {

                $validator = Validator::make($request->all(), [
                    'post_title' => 'required',
                    'textArea' => 'required',
                    'post_image' => 'image|mimes:jpg,jpeg,png',
                ], [
                    'post_title.required' => 'Please provide a title',
                    'textArea.required' => 'Please provide a description',
                    'post_image.image' => 'Please provide a valid image',
                    'post_image.mimes' => 'Invlid Image (Valid image: jpg,jpeg,png)',
                ]);
            }


            if ($validator->passes()) {

                if ($request->hasFile('post_image')) {
                    $post_image = time() . '.' . $request->post_image->extension();
                    $imageLink = $hostwithHttp . '/assets/post_image/' . $post_image;
                    $request->post_image->move(public_path('assets/post_image'), $post_image);
                }

                $spacePost = new SpacePost();
                $spacePost->subject = $data['post_title'];
                $spacePost->description = $data['textArea'];
                if ($data['api_link'] <> '') {
                    if ($data['content_type'] == '1') {
                        $spacePost->type = $data['content_type'];
                        $spacePost->video = $data['api_link'];
                    } else {
                        $spacePost->image = $data['api_link'];
                    }
                } else {
                    $spacePost->image = $imageLink;
                }

                $spacePost->sid = $data['space_id'];
                $spacePost->uid = $uid;

                $save_post = $spacePost->save();
            }
            return response()->json(['error' => $validator->errors()]);
        }
    }

    function delete_space(Request $request)
    {
        $data = $request->all();
        $space_id = $data['space_id'];

        DB::table('hub_space')->where('id', $space_id)->delete();
    }

    function guest_invitation(Request $request)
    {
        $data = $request->all();
        $space_id = $data['space_id'];
        $qrcode = QrCode::size(200)->generate('Make me into a QrCode!');

        return $qrcode;
    }

    public function space_content(Request $request)
    {

        if ($request->ajax()) {
            $data = $request->all();
            $uid = Auth::user()->uid;
            $hostwithHttp = request()->getSchemeAndHttpHost();

            $content_type = $data['content_type'];
            if ($content_type == 1) {
                if ($request->hasFile('content_file')) {
                    $file_validation_rule = 'image|mimes:jpg,jpeg,png';
                    $message = [
                        'content_file.image' => 'Please provide a valid image',
                        'content_file.mimes' => 'Invlid Image (Valid image: jpg,jpeg,png)',
                        'content_title.required' => 'Please provide a title',
                    ];
                } else {
                    $file_validation_rule = 'required';
                    $message = [
                        'content_file.required' => 'Please provide a valid file',
                        'content_title.required' => 'Please provide a title',
                    ];
                }
            } else if ($content_type == 2) {
                $file_validation_rule = 'required';
                $message = [
                    'content_file.required' => 'Please provide a valid file',
                    'content_title.required' => 'Please provide a title',
                ];
            } else if ($content_type == 3) {
                $file_validation_rule = 'file|mimes:ppt,pptx';
                $message = [
                    'content_file.file' => 'Please provide a valid file',
                    'content_file.mimes' => 'Invlid File (Valid File: ppt,pptx)',
                    'content_title.required' => 'Please provide a title',
                ];
            } else if ($content_type == 4) {
                $message = [
                    'content_title.required' => 'Please provide a title',
                ];
            } else if ($content_type == 5) {
                $message = [
                    'content_title.required' => 'Please provide a title',
                ];
            }

            if ($content_type == 4) {
                $validator = Validator::make($request->all(), [
                    'content_title' => 'required',
                ], $message);
            } else if ($content_type == 5) {
                $validator = Validator::make($request->all(), [
                    'content_title' => 'required',
                ], $message);
            } else {
                if ($request->hasFile('content_file')) {
                    $validator = Validator::make($request->all(), [
                        'content_file' => $file_validation_rule,
                        'content_title' => 'required',
                    ], $message);
                } else {
                    $validator = Validator::make($request->all(), [
                        'content_title' => 'required',
                    ], $message);
                }
            }

            if ($validator->passes()) {

                $link_image = false;
                if ($request->hasFile('content_file')) {
                    $content_file = time() . '.' . $request->content_file->extension();
                    $fileLink = $hostwithHttp . '/assets/content_file/' . $content_file;

                    $request->content_file->move(public_path('assets/content_file'), $content_file);
                } else {
                    $link_image = true;
                }


                $spaceContent = new SpaceContent();
                $spaceContent->description = $data['content_title'];
                $spaceContent->type = $content_type;
                if ($content_type == 2) {
                    $spaceContent->content = $data['content_file'];
                } else if ($content_type == 4) {
                    $poll_question = $data['content_file'];
                    $spaceContent->content = $poll_question;
                } else if ($content_type == 5) {
                    $quiz_question = $data['content_file'];
                    $spaceContent->content = $quiz_question;
                } else {
                    if ($link_image) {
                        $spaceContent->content = $data['content_file'];
                    } else {
                        $spaceContent->content = $fileLink;
                    }
                }
                $spaceContent->sid = $data['space_id'];
                $spaceContent->uid = $uid;

                $saveSpaceContent = $spaceContent->save();
            }
            return response()->json(['error' => $validator->errors()]);
        }
    }

    public function content_delete($id)
    {

        $delete_content = SpaceContent::find($id);
        $delete_content->delete();

        $query = 'DELETE space_post, post_like, post_comment FROM space_post
          INNER JOIN post_like ON space_post.id = post_like.post_id
          INNER JOIN post_comment ON space_post.id = post_comment.post_id
          WHERE space_post.cid = ?';

        DB::delete($query, array($id));

        return redirect()->back()->with("content_deleted", "Your content deleted successfully.");
    }

    public function clear_space($id)
    {

        // $delete_content = SpaceContent::find($id);
        // $delete_content->delete();

        $query = 'DELETE space_content, space_post, post_like, post_comment FROM space_content
                    LEFT JOIN space_post ON space_content.id = space_post.cid
                    LEFT JOIN post_like ON space_post.id = post_like.post_id
                    LEFT JOIN post_comment ON space_post.id = post_comment.post_id
                    WHERE space_content.sid = ?';

        DB::delete($query, array($id));

        return redirect()->back()->with("clear_space", "Your space cleared successfully.");
    }

    public function clear_wall_space($id)
    {

        // $delete_content = SpaceContent::find($id);
        // $delete_content->delete();

        $query = 'DELETE space_post, post_like, post_comment FROM space_post
                    LEFT JOIN post_like ON space_post.id = post_like.post_id
                    LEFT JOIN post_comment ON space_post.id = post_comment.post_id
                    WHERE space_post.sid = ?';

        DB::delete($query, array($id));

        return redirect()->back()->with("clear_space", "Your space cleared successfully.");
    }

    public function add_space_content_post(Request $request)
    {

        if ($request->ajax()) {
            $data = $request->all();
            $uid = Auth::user()->uid;

            $hostwithHttp = request()->getSchemeAndHttpHost();

            if ($data['api_link'] <> '') {
                $validator = Validator::make($request->all(), [
                    'post_title' => 'required',
                    'textArea' => 'required',
                ], [
                    'post_title.required' => 'Please provide a title',
                    'textArea.required' => 'Please provide a description',
                ]);
            } else {
                $validator = Validator::make($request->all(), [
                    'post_title' => 'required',
                    'textArea' => 'required',
                    'post_image' => 'image|mimes:jpg,jpeg,png',
                ], [
                    'post_title.required' => 'Please provide a title',
                    'textArea.required' => 'Please provide a description',
                    'post_image.image' => 'Please provide a valid image',
                    'post_image.mimes' => 'Invlid Image (Valid image: jpg,jpeg,png)',
                ]);
            }


            if ($validator->passes()) {

                if ($request->hasFile('post_image')) {
                    $post_image = time() . '.' . $request->post_image->extension();
                    $imageLink = $hostwithHttp . '/assets/post_image/' . $post_image;
                    $request->post_image->move(public_path('assets/post_image'), $post_image);
                }

                $spacePost = new SpacePost();
                $spacePost->subject = $data['post_title'];
                $spacePost->description = $data['textArea'];
                if ($data['api_link'] <> '') {
                    if ($data['content_type'] == '1') {
                        $spacePost->type = $data['content_type'];
                        $spacePost->video = $data['api_link'];
                    } else {
                        $spacePost->image = $data['api_link'];
                    }
                } else {
                    $spacePost->image = $imageLink;
                }

                $spacePost->sid = $data['space_id'];
                $spacePost->cid = $data['content_id'];
                $spacePost->uid = $uid;

                $save_post = $spacePost->save();
            }
            return response()->json(['error' => $validator->errors()]);
        }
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

        return view('teacher.product', compact('navActive', 'shelf', 'html', 'pre'));
    }

    public function rozna_shelf()
    {
        $navActive = "rozna_shelf";
        $data = DB::table('db_book')->where('is_new', 1)->get();

        return view('teacher.rozna_shelf', compact('navActive', 'data'));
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
        return view('teacher.shelf_view', compact('data'));
    }

    public function my_notes($search_type = null)
    {


        if ($search_type == null) {
            $active = 'note';
            $data = DB::table('notes')
                ->get();
        } else {
            if ($search_type == 'todo_list') {
                $active = 'todo_list';
                $data = DB::table('notes')
                    ->whereNotNull('todo_list')
                    ->get();
            } else {
                $active = 'collection';
                $data = DB::table('notes')
                    ->whereNotNull('label')
                    ->get();
            }
        }
        // echo '<pre>';
        // print_r($data);
        // echo '</pre>';
        return view('teacher.my_notes', compact('data', 'active'));
    }

    public function create_note()
    {

        $data = DB::table('hub_users')
            ->where('type', 1)
            ->where('ins_id', Auth::user()->ins_id)
            ->orWhere('type', 2)
            ->get();

        $category = DB::table('category')
            ->get();

        $notes = DB::table('notes')->orderBy('id', 'desc')->get();
        $countData = count($data);
        return view('teacher.create_note', compact('data', 'countData', 'category', 'notes'));
    }

    public function saved_note(Request $request)
    {

        if ($request->ajax()) {
            $data = $request->all();
            $uid = Auth::user()->uid;
            $todoListCount = count(json_decode($data['todo_list']));
            $assign = json_encode($data['assign']);

            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'note' => 'required',
                'assign' => 'required',
            ], [
                'title.required' => 'Please provide a title',
                'note.required' => 'Please provide a note description',
                'assign.required' => 'Please assing at least one',
            ]);

            if ($validator->passes()) {

                $note = new Note();
                $note->title = $data['title'];
                $note->note = $data['note'];
                if ($todoListCount > 0) {
                    $note->todo_list = $data['todo_list'];
                }
                $note->assign = $assign;
                $note->uid = $uid;
                $note->label = $data['collection'];
                $note->background = $data['background'];

                $note->save();
                /*
                $last_id = $note->id;

                foreach($data['assign'] as $value){
                    $noteShare = new NoteShare();
                    $noteShare->uid = $value;
                    $noteShare->nid = $last_id;
                    $noteShare->save();
                }
                */
                return response()->json(['success' => 'Note successfully created.']);
            }

            return response()->json(['error' => $validator->errors()]);
        }
    }

    public function rozna_l_r()
    {

        $category1 = DB::table('category')->get();
        $category2 = DB::table('hub_category')->get();
        $category = $category1->merge($category2);
        $resource = DB::table('lr_resources')
            ->join('hub_users', 'lr_resources.user_id', '=', 'hub_users.id')
            ->get();
        $resource_array = json_decode(json_encode($resource), true);
        // echo '<pre>';
        // print_r($resource_array);
        // echo '</pre>';
        return view('teacher.rozna_l_r', compact('resource_array', 'category'));
    }

    public function my_l_r()
    {

        $category1 = DB::table('category')->get();
        $category2 = DB::table('hub_category')->get();
        $category = $category1->merge($category2);
        $resource = DB::table('lr_resources')
            ->join('hub_users', 'lr_resources.user_id', '=', 'hub_users.id')
            ->get();
        $resource_array = json_decode(json_encode($resource), true);
        // echo '<pre>';
        // print_r($resource_array);
        // echo '</pre>';
        return view('teacher.rozna_l_r_my', compact('resource_array', 'category'));
    }

    public function my_fev_l_r()
    {

        $category1 = DB::table('category')->get();
        $category2 = DB::table('hub_category')->get();
        $category = $category1->merge($category2);
        $resource = DB::table('lr_resources')
            ->join('hub_users', 'lr_resources.user_id', '=', 'hub_users.id')
            ->get();
        $resource_array = json_decode(json_encode($resource), true);
        // echo '<pre>';
        // print_r($resource_array);
        // echo '</pre>';
        return view('teacher.rozan_l_r_fev', compact('resource_array', 'category'));
    }

    public function get_rozna_resourse(Request $request)
    {

        if ($request->ajax()) {
            $data = $request->all();
            $cat = $data['cat'];
            $level = $data['level'];
            $type = $data['type'];
            $title = $data['title'];
            $uid = Auth::user()->uid;
            if ($request->all == 2) {
                $resource = DB::table('resource_likes')
                    ->join('lr_resources', 'lr_resources.id', '=', 'resource_likes.rid')
                    ->join('hub_users', 'lr_resources.user_id', '=', 'hub_users.id')

                    ->select('hub_users.name as user_name', 'lr_resources.*')
                    ->where('resource_likes.type', 2)
                    ->where('resource_likes.uid', $uid);
            } else {
                $resource = DB::table('lr_resources')
                    ->join('hub_users', 'lr_resources.user_id', '=', 'hub_users.id')

                    ->select('hub_users.name as user_name', 'lr_resources.*');
            }
            if ($request->all == 1) {
                $resource =  $resource->where('lr_resources.privacy', 1)->where('lr_resources.user_id', '>', 0);
            } else if ($request->all == 0) {
                $resource =  $resource->where('lr_resources.user_id', $uid);
            }

            if ($cat != '') {
                $resource =  $resource->where('lr_resources.category', $cat);
            }

            if ($level != '') {
                $resource =  $resource->where('lr_resources.level', $level);
            }

            if ($type != '') {
                $resource =  $resource->where('lr_resources.type', $type);
            }

            if ($title != '') {
                $resource =  $resource->where('lr_resources.title', 'like', '%' . $title . '%');
            }

            $resource =  $resource->get();
            $data = '';
            foreach ($resource as $r) {
                $ll = DB::table('resource_likes')->where('rid', $r->id)->where('uid', Auth::user()->uid)->where('type', 1)->count();
                $ll2 = DB::table('resource_likes')->where('rid', $r->id)->where('uid', Auth::user()->uid)->where('type', 2)->count();
                $cover = ($r->cover) ? asset($r->cover) : url('assets/l_r/images/logo-dark.svg');
                $name = $r->title;
                // if(strpos($cover, '/hqdefault.jpg') !== false){
                //     $name = 'N/A';
                // }

                $io = HubCollection::where('name', $r->collection)->first();
                $cicon = 'https://placehold.co/40';
                $cicon = asset('/assets/l_r/images/favicon.png');
                if ($io != null) {
                    $cicon = 'https://roznahub.com/admin/hub/' . $io->icon;
                }
                if ($r->type == 1) {
                    $type = '<span class="badge-orange">Audio</span>';
                } else if ($r->type == 2) {
                    $type = '<span class="badge-purple">Video</span>';
                } else {
                    $type = '<span class="badge-green">Text</span>';
                }
                $data .= '<div class="col-xxl-3 col-lg-4  col-sm-6 card-col">
                <div class="card-light courses-card" style="position: relative;">
                <div class="popupMenu" id="popupMenu' . $r->id . '">
            <ul>
                <li class="r_detete" data-id="' . $r->id . '"><a href="#">Delete</a></li>
            </ul>
            </div>
                    <div class="card-img">
                        <img class="r_cover" data-id="' . $r->id . '" data-type="' . $r->type . '" data-path="' . $r->path . '" data-uid="' . $r->user_id . '" src="' . $cover . '" alt="General Knowledge">';
                        if (Auth::user()->type == 2) {
                        $data .= '<div class="favorite-badge">';
                if ($ll2 > 0) {
                    $data .= '<a><img src="' . url('assets/l_r/images/icon/heart_fill.png') . '" data-id="' . $r->id . '" data-action="0" class="r_fev" width="20" srcset="" style="height: 20px"></a>';
                } else {
                    $data .= '<a><img src="' . url('assets/l_r/images/icon/heart.png') . '" data-id="' . $r->id . '" data-action="1" class="r_fev" width="20" srcset="" style="height: 20px"></a>';
                }
                $data .= '</div>
                <div class="three-dot-badge">
                            <a class="popupBtn" data-id="' . $r->id . '"><img src="' . url('assets/l_r/images/icon/three-dot-vertical.svg') . '" width="20" srcset=""></a>
                        </div>
                        <div class="watched-badge">
                            <span class="icon text-white"><img src="' . url('assets/l_r/images/icon/white-eye.svg') . '" alt="watch">' . $r->views . '</span>
                        </div>';
            }
                   $data .= ' </div>
                    <div class="card-content">
                        <div class="d-flex justify-content-between mb-3">
                            <div>
                                <h5 class="card-title" style="height: 40px; margin-right: 5px">' . $name . '
                                </h5>
                            </div>
                            <div>';
                if ($ll > 0) {
                    $data .= '<img data-id="' . $r->id . '" src="' . url('assets/l_r/images/icon/like.png') . '" data-like="' . $r->total_like . '" data-action="0" alt="" srcset="" class="r_like"> <span id="like_' . $r->id . '">
                                    ' . $r->total_like . '</span>';
                } else {
                    $data .= '<img data-id="' . $r->id . '" src="' . url('assets/l_r/images/icon/unlike.png') . '" data-like="' . $r->total_like . '" data-action="1" alt="" srcset="" class="r_like"> <span id="like_' . $r->id . '">
                                ' . $r->total_like . '</span>';
                }
                $data .= '</div>
                        </div>
                        <div class="d-flex justify-content-between  flex-wrap  mb-3 course-badge">
                            <div class="badge-group mb-2">
                                ' . $type . '
                            </div>
                            <div>
                                <span class="badge-yellow">' . $r->level . '</span>
                            </div>

                        </div>

                        <div class="mb-4" style="display: flex; justify-content: space-between;">
                            <span class="badge-skyblue">' . $r->category . '</span>
                            <img src="' . $cicon . '" style="height: 40px; width: 40px; border-radius: 20px; object-fit: cover;">
                        </div>
                        <div class="d-flex justify-content-between  flex-wrap profile_info">
                            <p>Created By: <span>' . $r->user_name . '</span>
                            </p>

                            <div class="course_details">
                                <span>' . $r->word_count . ' Wrods</span>
                                <span>' . $r->duration . ' Min</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>';
            }

            return $data;
        }
    }

    public function resource_delete(Request $request)
    {
        $r = Resource::find($request->id);
        //return $r;
        $r->delete();

        return back();
    }

    public function video_load(Request $request)
    {
        $uid = Auth::user()->uid;
        $v = DB::table('lr_resources')
            // ->where('user_id', $uid)
            ->where('privacy', 1)
            ->where('type', '2');

        $v2 = DB::table('lr_resources')
            ->where('user_id', Auth::user()->uid)
            ->where('privacy', 1)
            ->where('type', '2');

        if ($request->q != '') {
            $v = $v->where('title', 'like', '%' . $request->q . '%');
            $v2 = $v2->where('title', 'like', '%' . $request->q . '%');
        }

        $total = $v->count();
        //$v = $v->limit(12);
        $v = $v->get();
        $v2 = $v2->get();
        $data = '';
        $data2 = '';
        foreach ($v as $r) {
            $k = DB::table('resources_videos')->where('rid', $r->id)->where('aid', $request->aid)->count();
            $ck = ($k == 0) ? '' : 'checked';
            $data .= '<div class="col-lg-3 col-md-6">
                <div class="d-inline-block image-video position-relative mb-3">
                    <img class="img-fluid rounded" src="' . $r->cover . '" style="width: 480px; height: 160px;">
                    <a href="https://www.youtube.com/watch?v=' . $r->path . '" target="_blank">
                        <img class="img-fluid icon"
                            src="' . url('assets/l_r/images/gridicons_play.svg') . '"
                            width="44" height="44">
                    </a>
                    <div class="form-check video_ck">
                    <input class="form-check-input youtube_video_box" type="checkbox" value="" id="flexCheckDefault" data-id="' . $r->id . '" ' . $ck . '>
                    <label class="form-check-label" for="flexCheckDefault">

                    </label>
                    </div>
                </div>

        </div>';
        }

        foreach ($v2 as $r) {
            $k = DB::table('resources_videos')->where('rid', $r->id)->where('aid', $request->aid)->count();
            $ck = ($k == 0) ? '' : 'checked';
            $data2 .= '<div class="col-lg-3 col-md-6">

                <div class="d-inline-block image-video position-relative mb-3">
                    <img class="img-fluid rounded" src="' . $r->cover . '" style="width: 480px; height: 160px;" ' . $ck . '>
                    <a href="https://www.youtube.com/watch?v=' . $r->path . '" target="_blank">
                        <img class="img-fluid icon"
                            src="' . url('assets/l_r/images/gridicons_play.svg') . '"
                            width="44" height="44">
                    </a>
                    <div class="form-check video_ck">
                    <input class="form-check-input youtube_video_box" type="checkbox" value="" id="flexCheckDefault" data-id="' . $r->id . '">
                    <label class="form-check-label" for="flexCheckDefault">

                    </label>
                    </div>
                </div>

        </div>';
        }
        $tpage = $total / 12;
        $tpage = ceil($tpage);
        return compact('data', 'data2', 'tpage');
    }

    public function video_list_load(Request $request)
    {
        $v = DB::table('resources_videos')
            ->join('lr_resources', 'lr_resources.id', '=', 'resources_videos.rid')
            ->where('resources_videos.aid', $request->aid)
            ->select('lr_resources.path', 'lr_resources.cover', 'resources_videos.id')
            ->get();
        $data = '';
        foreach ($v as $r) {
            $data .= '<div class="col-lg-3 col-md-6">
            <a href="#!" class="youtube_video_box2">
                <div class="d-inline-block image-video position-relative mb-3">
                    <img class="img-fluid rounded" src="' . $r->cover . '" style="width: 480px; height: 260px;">
                    <a href="https://www.youtube.com/watch?v=' . $r->path . '" target="_blank">
                        <img class="img-fluid icon"
                            src="' . url('assets/l_r/images/gridicons_play.svg') . '"
                            width="44" height="44">
                    </a>
                    <div class="video_del" data-id="' . $r->id . '">
                           <img src="https://cdn-icons-png.flaticon.com/512/9790/9790368.png" width="24" height="24">
                    </div>
                </div>
            </a>
        </div>';
        }

        return $data;
    }

    public function assignment_video(Request $request)
    {
        if ($request->remove == 1) {
            $r = ResourcesVideos::find($request->id);
            $r->delete();
        } else if ($request->remove == 2) {
            $r = DB::table('resources_videos')->where('aid', $request->aid)->where('rid', $request->id)->delete();
            // $r->delete();
        } else {
            $r = new ResourcesVideos();
            $r->aid = $request->aid;
            $r->rid = $request->id;
            $r->save();
        }
    }

    public function new_resources()
    {
        $l = new Resource();
        $l->title = '';
        $l->type = '';
        $l->category = '';
        $l->level = '';
        $l->privacy = '';
        $l->title = '';
        $l->save();

        return redirect('/teacher/create_resource/step1?id=' . $l->id);
    }

    public function create_resource($step)
    {

        $category1 = DB::table('category')->get();
        $category2 = DB::table('hub_category')->get();
        $collection = DB::table('hub_collection')->orderBy('name', 'asc')->get();

        $category = $category1->merge($category2);
        if ($step == 'step1') {

            $rid = $_GET['id'];
            $l = Resource::find($rid);
            $l->views = $l->views + 1;
            $l->update();

            // $c = ResourceViews::where('rid', $rid)->where('uid', Auth::user()->uid)->count();

            // if ($c == 0) {
            //     $r = new ResourceViews();
            //     $r->rid = $rid;
            //     $r->uid = Auth::user()->uid;
            //     $r->save();

            //     $l = Resource::find($rid);
            //     $l->views = $l->views + 1;
            //     $l->update();
            // }
            return view('teacher.create_resource', compact('category', 'collection'));
        } elseif ($step == 'step2') {
            // multiple_choice
            // short_answer
            // true_false

            // easy
            // medium
            // hard

            /*
            $type = 'multiple_choice';
            $count = '5';
            $difficulty = 'easy';
            $text = "";

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://quizgecko.com/api/v1/questions',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => array('url' => '', 'question_type' => $type, 'difficulty' => $difficulty, 'count' => $count, 'text' => $text),
                CURLOPT_HTTPHEADER => array(
                    'Authorization: Bearer 52|l9AzC5z5wC0YAQJR4HkIrJkQcETnIolfLBZLh1fQ'
                ),
            ));

            $curl_data = curl_exec($curl);

            curl_close($curl);

            // Decode JSON into PHP array
            $response_data = json_decode($curl_data);
            echo '<pre>';
            print_r($response_data);
            echo '</pre>';
            */

            return view('teacher.create_resource2');
        } else {
            return view('teacher.resource_published', compact('category', 'collection'));
        }
    }

    public function resource_view(Request $request)
    {
        $data = Resource::find($request->id);
        return view('teacher.resource_view', compact('data'));
    }

    public function rozna_l_r_assignment(Request $request)
    {

        $from = '';
        $to = '';
        $uid = Auth::user()->uid;

        if ($request->from) {
            $from = $request->from;
        }

        if ($request->to) {
            $to = $request->to;
        }

        $data = DB::table('resources_assignments')
            ->join('hub_course', 'hub_course.id', '=', 'resources_assignments.cid')
            ->where('resources_assignments.thr_id', $uid);

        if ($from != '' && $to != '') {
            $data = $data->whereBetween('resources_assignments.created_at', [$from, $to]);
        }

        $data = $data->select('resources_assignments.*', 'hub_course.name as cname')
            ->get();

        return view('teacher.rozna_l_r_assignment', compact('data'));
    }

    public function create_assignment()
    {
        $as = new ResourcesAssignment();
        $as->save();

        $id = $as->id;

        return redirect('/teacher/create_assignments?id=' . $id);
    }

    public function create_assignments(Request $request)
    {
        $user_id = Auth::user()->uid;

        $course = DB::table('hub_course')
            ->select('id', 'name')
            ->where('thr_id', $user_id)
            ->get();
        // echo '<pre>';
        // print_r($course);
        // echo '</pre>';

        $id = $request->id;

        $as = ResourcesAssignment::find($id);

        return view('teacher.create_assignment', compact('course', 'as', 'id'));
    }

    public function rozna_l_r_assignment_report()
    {
        $uid = Auth::user()->uid;

        $data = DB::table('resources_assignments')
            ->join('hub_course', 'hub_course.id', '=', 'resources_assignments.cid')
            ->where('resources_assignments.thr_id', $uid);



        $data = $data->select('resources_assignments.*', 'hub_course.name as cname')
            ->get();

        return view('teacher.rozna_l_r_report', compact('data'));
    }

    public function rozna_l_r_assignment_report_view(Request $request)
    {

        $as = ResourcesAssignment::find($request->id);
        $std = DB::table('resources_students')
            ->join('hub_users', 'hub_users.id', '=', 'resources_students.std_id')
            ->where('resources_students.aid', $as->id)
            ->select('hub_users.*')->get();

        $att = DB::table('answer_attempts')
            ->join('hub_users', 'hub_users.id', '=', 'answer_attempts.uid')
            ->where('answer_attempts.aid', $as->id)
            ->where('answer_attempts.sid', null)
            ->where('answer_attempts.end', '!=', null)
            ->select('hub_users.name', 'answer_attempts.*')
            ->groupBy('uid')
            ->get();

        return view('teacher.rozna_l_r_report_view', compact('as', 'std', 'att'));
    }

    public function rozna_l_r_reader_report(Request $request){

        $user_id = Auth::user()->uid;
        $data = $resource = DB::table('lr_resources')
        ->join('hub_users', 'lr_resources.user_id', '=', 'hub_users.id')
        ->where('lr_resources.user_id', $user_id)
        ->get();

        $course = $course = DB::table('hub_course')->where('thr_id', $user_id)->orderBy('id', 'asc')->get();

        return view('teacher.rozna_l_r_reader_report', compact('data', 'course'));
    }

    public function generateReader(Request $request)
    {
        set_time_limit(300);
        $level = $request->level;
        $title = $request->title;

        $wordCount = $request->word_count;

        $prompt = "
            Design and implement an interactive digital graded reader module for RoznaHub.

            CEFR Level: $level
            Reader Title: $title
            Total Word Count: $wordCount

            The reader must follow extensive reading principles using simple controlled English.
            Sentences should contain about 8-10 words.

            Use RoznaHub brand colors:
            #203964
            #008080
            #FF5443
            #66428A
            #F5772D
            #FFC300

            Structure:
            1. Cover Page
            2. Pre-reading prompt
            3. Cultural context page
            4. Illustrated reading pages
            5. Final glossary page

            Total pages: about 20.

            Include:
            - Hero images
            - Two-column layouts
            - Vocabulary hover tooltips
            - Slide-out glossary panel
            - Audio narration using SpeechSynthesis API
            - Navigation buttons (Previous, Next, Audio, Mute, Glossary)
            - Page progress indicator

            Technology stack:
            HTML
            TailwindCSS
            Vanilla JavaScript

            Output should be a complete HTML reader module.
            ";

        $apiKey = env('OPENAI_API_KEY');
        $data = [
            "model" => "gpt-5",
            "input" => $prompt
        ];

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => "https://api.openai.com/v1/responses",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 180,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "Authorization: Bearer " . $apiKey
            ],
            CURLOPT_POSTFIELDS => json_encode($data)
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            echo 'cURL Error: ' . curl_error($ch);
        }





        return $response;
    }

    private function callOpenAI($prompt)
    {
        $apiKey = env('OPENAI_API_KEY');

        $data = [
            "model" => "gpt-5-mini",
            "input" => $prompt
        ];

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => "https://api.openai.com/v1/responses",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_TIMEOUT => 120,
            CURLOPT_CONNECTTIMEOUT => 30,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer $apiKey",
                "Content-Type: application/json"
            ],
            CURLOPT_POSTFIELDS => json_encode($data)
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            return ['error' => curl_error($ch)];
        }

        curl_close($ch);

        return json_decode($response, true);
    }

    public function generateOutline(Request $request)
    {
        set_time_limit(120);

        $title = $request->title;
        $level = $request->level;

        $prompt = "
Create a structured outline for a CEFR $level graded reader.

Title: $title
Total pages: 20

Return JSON:
{
 \"title\":\"\",
 \"level\":\"\",
 \"pages\":[
  {\"page\":1,\"type\":\"cover\",\"title\":\"\"},
  {\"page\":2,\"type\":\"pre-reading\",\"title\":\"\"},
  {\"page\":3,\"type\":\"culture\",\"title\":\"\"},
  {\"page\":4,\"type\":\"reading\",\"title\":\"\"}
 ]
}
";

        $result = $this->callOpenAI($prompt);

        return response()->json($result);
    }

    public function generateVocabulary(Request $request)
    {
        $topic = $request->topic;
        $level = $request->level;

        $prompt = "
Generate 20 CEFR $level vocabulary words.

Topic: $topic

Return JSON:
{
 \"vocabulary\":[
  {\"word\":\"\",\"definition\":\"\"}
 ]
}
";

        $result = $this->callOpenAI($prompt);

        return response()->json($result);
    }

    public function generatePage(Request $request)
{
    set_time_limit(120);

    $title = $request->title;
    $level = $request->level;
    $page = $request->page;

    $prompt = "
Write page $page of a CEFR $level graded reader.

Title: $title
Word count: 80

Rules:
- sentences 8–10 words
- present simple
- simple vocabulary

Return JSON:
{
 \"page\":$page,
 \"title\":\"\",
 \"text\":\"\",
 \"image_prompt\":\"\"
}
";

    $result = $this->callOpenAI($prompt);

    return response()->json($result);
}

public function generateGlossary(Request $request)
{
    $words = implode(", ", $request->words);

    $prompt = "
Create glossary definitions for these words:

$words

Return JSON:
{
 \"glossary\":[
  {\"word\":\"\",\"definition\":\"\"}
 ]
}
";

    $result = $this->callOpenAI($prompt);

    return response()->json($result);
}

    public function search_student(Request $request)
    {
        $d = $this->course_student($request->cid, $request->q);
        $data = '';
        foreach ($d as $r) {
            $c = $s = DB::table('resources_students')
                ->where('std_id', $r->id)
                ->where('aid', $request->aid)->count();
            $dd = '';
            $hh = '';
            if ($c > 0) {
                $hh = 'display_hide';
                $dd = '';
            } else {
                $dd = 'display_hide';
                $hh = '';
            }
            $data .= '<tr class="item-data text-center">
            <th scope="row" class=" text-start ps-5"
                id="student_name-' . $r->id . '">
                ' . $r->name . '
            </th>
            <th scope="row" class=" text-start ps-5">
                ' . $r->email . '
            </th>
            <!--<td class="student_target_words"
                id="student_target_words-' . $r->id . '"></td>
            <td class="student_complete_words"
                id="student_complete_words-' . $r->id . '"></td>
            <td class="student_word_left" id="student_word_left-' . $r->id . '">
            </td>
            <td class="student_target" id="student_target-' . $r->id . '"></td>-->
            <td>
                <input type="checkbox" class="assigned_checkbox"
                    id="checkbox-' . $r->id . '" />
                <div id="checked-' . $r->id . '" class="checked ' . $dd . '">
                    <a class="btn-custom-green uncheck_click"
                        id="checked_link-' . $r->id . '"
                        href="javascript:void(0)"><img class="img-fluid"
                            src="' . url('assets/l_r/images/icon/checked.svg') . '"
                            width="24" height="24">
                        Assigned</a>
                </div>
                <div id="unchecked-' . $r->id . '" class="unchecked ' . $hh . '">
                    <a class="btn-custom-green outline check_click"
                        href="javascript:void(0)"
                        id="unchecked_link-' . $r->id . '">
                        Assigned</a>
                </div>
            </td>
        </tr>';
        }
        return $data;
    }

    public function lr_assign_delete(Request $request)
    {
        $a = ResourcesAssignment::find($request->id);
        $a->delete();

        return back();
    }

    public function lr_student_assign(Request $request)
    {
        if ($request->cid > 0) {

            $c = DB::table('course_students')
                ->where('cid', $request->cid)
                ->get();

            foreach ($c as $r) {

                $cc = DB::table('resources_students')
                    ->where('std_id',  $r->std_id)
                    ->where('aid', $request->aid)
                    ->first();

                if ($cc == null) {
                    $s = new ResourcesStudent();
                    $s->std_id = $r->std_id;
                    $s->aid = $request->aid;
                    $s->save();
                }
            }
        } else {
            if ($request->remove == 1) {
                $s = DB::table('resources_students')
                    ->where('std_id', $request->uid)
                    ->where('aid', $request->aid)
                    ->delete();
            } else {
                $s = new ResourcesStudent();
                $s->std_id = $request->uid;
                $s->aid = $request->aid;
                $s->save();
            }
        }
    }

    public function assign_student_list(Request $request)
    {
        $s = DB::table('resources_students')
            ->join('hub_users', 'hub_users.id', '=', 'resources_students.std_id')
            ->where('resources_students.aid', $request->aid)
            ->select('hub_users.*')
            ->get();
        $data = '';
        foreach ($s as $r) {
            $data .= '<tr class="item-data text-center">

            <th scope="row" class=" text-start ps-5">
                ' . $r->name . '
            </th>
            <th scope="row" class=" text-start ps-5">
                ' . $r->email . '
            </th>
            <td>
                <a class="btn-custom-green" href="#!"><img class="img-fluid" src="' . url('assets/l_r/images/icon/checked.svg') . '" width="24" height="24">
                    Assigned</a>
            </td>
        </tr>';
        }

        return $data;
    }

    public function new_assignments(Request $request)
    {
        //return $request;
        $uid = Auth::user()->uid;
        $as = ResourcesAssignment::find($request->id);
        $as->name = $request->name;
        $as->cid = $request->cid;
        $as->level = $request->level;
        $as->attempt = $request->attempt;
        $as->words = $request->words;
        $as->start = $request->start;
        $as->score = $request->score;
        $as->end = $request->end;
        $as->resource_type = $request->type;
        $as->q_type = $request->q_type;
        $as->passing = $request->passing;
        $as->randomize = $request->rand;
        $as->questions = $request->questions;
        $as->thr_id = $uid;
        $as->update();

        return redirect('/teacher/rozna_l_r_assignment');
    }

    public function subtitle(Request $request)
    {

        $data = $request->all();
        $videoId = $data['videoId'];

        $ss = new SubtitleCount();
        $ss->uid = Auth::user()->uid;
        $ss->name = Auth::user()->name;
        $ss->vid = $videoId;
        $ss->save();
        $error = 1;

        $re = Resource::where('path', $videoId)->where('privacy', 1)->count();

        // if ($re > 0) {
        //     return response()->json(['subtitle' => '##', 'duration' => '', 'likes' => '']);
        // }

        $api_key = 'AIzaSyD724t0-YjNTzH2GoK5kMsZNdwpL--mba8';
        //$api_key = 'AIzaSyDhir89jTkr5aoL7jaOJD0i8hx6mEkVZFE';

        // $subtitle = Http::withHeaders([
        //     'Accept' => '*/*',
        //     'User-Agent' => 'Thunder Client (https://www.thunderclient.com)',
        // ])
        //     ->get('https://surajit221.pythonanywhere.com/link?id=' . $videoId);

        // return $response->body();


        // $curl = curl_init();
        // curl_setopt_array($curl, array(
        //     CURLOPT_URL => 'https://subtitles-for-youtube.p.rapidapi.com/subtitles/' . $videoId . '?type=None&translated=None&lang=en',
        //     CURLOPT_RETURNTRANSFER => true,
        //     CURLOPT_ENCODING => '',
        //     CURLOPT_MAXREDIRS => 10,
        //     CURLOPT_TIMEOUT => 0,
        //     CURLOPT_FOLLOWLOCATION => true,
        //     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //     CURLOPT_CUSTOMREQUEST => 'GET',
        //     CURLOPT_HTTPHEADER => array(
        //         'x-rapidapi-host: subtitles-for-youtube.p.rapidapi.com',
        //         'x-rapidapi-key: 5fb4c6091emshe7434320a511e0dp193338jsnd9e8fd444da8'
        //     ),
        // ));

        // $response = curl_exec($curl);

        $curl = curl_init();
        // curl_setopt_array($curl, array(
        //     CURLOPT_URL => 'https://youtube-captions.p.rapidapi.com/onlycaption/translation?videoId=' . $videoId . '&targetLanguage=en',
        //     CURLOPT_RETURNTRANSFER => true,
        //     CURLOPT_ENCODING => '',
        //     CURLOPT_MAXREDIRS => 10,
        //     CURLOPT_TIMEOUT => 0,
        //     CURLOPT_FOLLOWLOCATION => true,
        //     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //     CURLOPT_CUSTOMREQUEST => 'GET',
        //     CURLOPT_HTTPHEADER => array(
        //         'x-rapidapi-host: youtube-captions.p.rapidapi.com',
        //         'x-rapidapi-key: 5fb4c6091emshe7434320a511e0dp193338jsnd9e8fd444da8'
        //     ),
        // ));

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://youtube-captions.p.rapidapi.com/caption/translation?videoId=' . $videoId . '&targetLanguage=en',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'x-rapidapi-host: youtube-captions.p.rapidapi.com',
                'x-rapidapi-key: 5fb4c6091emshe7434320a511e0dp193338jsnd9e8fd444da8'
            ),
        ));
        $response = curl_exec($curl);

        curl_close($curl);
        $res = json_decode($response);
        //return $res;
        $subtitles = '';
        if (isset($res->error)) {
            $subtitles = $res->error;
        } else {
            $error = 0;
            foreach ($res->data as $r) {
                if (isset($r->text)) {
                    $subtitles .= $r->text . ' ';
                }
            }
            //$subtitles = $res;
            //$subtitles = $res->data;
            $subtitles = html_entity_decode($subtitles);
            $subtitles = strip_tags($subtitles);
        }

        // $json_result = file_get_contents("https://www.googleapis.com/youtube/v3/videos?part=contentDetails,statistics&id=$videoId&key=$api_key");

        // $result = json_decode($json_result, true);
        // return $result;
        $json_result = file_get_contents("https://www.googleapis.com/youtube/v3/videos?part=snippet,contentDetails,statistics,status&id=$videoId&key=$api_key");
        $result2 = json_decode($json_result, true);

        //return $result2;
        $thum = null;
        $desc = null;
        $title = null;

        if (!empty($result2['items'])) {
            foreach ($result2['items'] as $item) {
                $thum = $item['snippet']['thumbnails']['high']['url'];
                $desc = $item['snippet']['description'];
                $title = $item['snippet']['title'];
            }
        }
        //return $thum;
        // return $captionId;
        // if ($captionId) {
        //     $captionUrl = "https://www.googleapis.com/youtube/v3/captions/$captionId?tfmt=srt&key=$api_key";
        //     $captionResponse = file_get_contents($captionUrl);

        //     if ($captionResponse) {
        //         // The response is in SRT format, you may want to process it further
        //         $text = strip_tags($captionResponse); // This will remove HTML tags
        //         echo nl2br($text); // Convert new lines to <br> for better formatting in HTML
        //     } else {
        //         echo "Failed to fetch captions.";
        //     }
        // }

        // video duration data
        if (!count($result2['items'])) {
            return null;
        }
        $duration_encoded = $result2['items'][0]['contentDetails']['duration'];

        // duration
        $interval = new DateInterval($duration_encoded);
        $seconds = $interval->days * 86400 + $interval->h * 3600 + $interval->i * 60 + $interval->s;


        $statistics = $result2['items'][0]['statistics'];
        $likes = $statistics['likeCount'];

        return response()->json(['subtitle' => $subtitles, 'error' => $error, 'duration' => $seconds, 'likes' => $likes, 'thum' => $thum, 'title' => $title, 'desc' => $desc]);
    }

    public function generate_question(Request $request)
    {

        $rs = Resource::find($request->id);
        // if ($rs->user_id == Auth::user()->uid || $rs->user_id == 0) {
        //     $data = $request->all();

        //     $type = $data['question_type'];
        //     $count = $data['question_count'];
        //     $difficulty = $data['question_difficulty'];
        //     $text = $data['subtitle'];

        //     $curl = curl_init();
        //     curl_setopt_array($curl, array(
        //         CURLOPT_URL => 'https://quizgecko.com/api/v1/questions',
        //         CURLOPT_RETURNTRANSFER => true,
        //         CURLOPT_ENCODING => '',
        //         CURLOPT_MAXREDIRS => 10,
        //         CURLOPT_TIMEOUT => 0,
        //         CURLOPT_FOLLOWLOCATION => true,
        //         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //         CURLOPT_CUSTOMREQUEST => 'POST',
        //         CURLOPT_POSTFIELDS => array('url' => '', 'question_type' => $type, 'difficulty' => $difficulty, 'number_of_questions' => $count, 'text' => $text),
        //         CURLOPT_HTTPHEADER => array(
        //             'Authorization: Bearer 52|l9AzC5z5wC0YAQJR4HkIrJkQcETnIolfLBZLh1fQ'
        //         ),
        //     ));

        //     $curl_data = curl_exec($curl);
        //     curl_close($curl);
        //     $dd = json_decode($curl_data);
        //     $id = $dd->quiz->id;
        //     //return $id;
        //     sleep(5);



        //     return $id;
        // } else {
        //     return 0;
        // }

        $type = $request->question_type;
        $difficulty = $request->question_difficulty;
        $count = $request->question_count;
        $text = $request->subtitle;
        $qus = '';




        if ($type == 'multiple_choice') {
            $type = "multiple-choice";
            $qus = `[
                {
                    "question": "Your question here",
                        "options": {
                            "A": "Option A",
                            "B": "Option B",
                            "C": "Option C",
                            "D": "Option D"
                        },
                        "answer": "Correct option letter (A, B, C, or D)"
                },
                {
                    "question": "Your question here",
                        "options": {
                            "A": "Option A",
                            "B": "Option B",
                            "C": "Option C",
                            "D": "Option D"
                        },
                        "answer": "Correct option letter (A, B, C, or D)"
                }
            ]`;
        } else if ($type == 'true_false') {
            $type = "True/False";
            $qus = `[
                            {
                                "question": "Your question here",
                            "options": {
                                "A": "True",
                                "B": "False"
                            },
                            "answer": "Correct option letter (A or B)"
                            },
                            {
                                "question": "Your question here",
                                "options": {
                                    "A": "True",
                                    "B": "False"
                                },
                                "answer": "Correct option letter (A or B)"
                            }
                            ]`;
        } else if ($type == 'short_answer') {
            $type = "fill in the blank";
            $qus = `[
                            {
                                "question": "The classic film "Gone with the _____________" is based on the novel by Margaret Mitchell.",
                                "answer": "correct answer",
                            },
                            {
                                "question": "In the movie "Forrest Gump," Forrest's mother famously says, "Life is like a box of _____________.",
                                "answer": "correct answer",
                            }
                    ]`;
        }

        $system = "You are an AI that generates $type one word answer questions from a given text. The difficulty level is $difficulty Format each question as a JSON object.";
        $om = "Generate $count $type one word answer questions from the following text: $text sticky follow this Format: $qus";

        $payload = [
            "model" => "gpt-4o",
            "messages" => [
                [
                    "role" => "system",
                    "content" => $system
                ],
                [
                    "role" => "user",
                    "content" => $om
                ]
            ]
        ];

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.openai.com/v1/chat/completions',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Bearer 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'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $res = json_decode($response);

        $jsonString = $res->choices[0]->message->content;
        $questions = str_replace("``` ```json", ",", $jsonString);
        $questions = str_replace("```json", "[", $questions);
        $questions = str_replace("```", "]", $questions);
        $pattern = '/\{[^}]*\}/';
        preg_match_all($pattern, $jsonString, $matches);
        $jsonStrings = $matches[0];

        // Print the extracted JSON strings
        foreach ($jsonStrings as $r) {
            echo $r . "\n";
            $data = json_decode($r, true);
            $answer = '';
            $op = '';
            $answer_text = $data['answer'];


            if ($request->question_type == 'multiple_choice') {
                $options = $data['options'];

                $ops = [
                    "A" => $options[0],
                    "B" => $options[1],
                    "C" => $options[2],
                    "D" => $options[3]??""
                ];
                $op = json_encode($ops);
                if ($answer_text == $options[0]) {
                    $answer = 'A';
                }
                if ($answer_text == $options[1]) {
                    $answer = 'B';
                }
                if ($answer_text == $options[2]) {
                    $answer = 'C';
                }
                if ($answer_text == $options[3]) {
                    $answer = 'D';
                }
            }

            if ($request->question_type == 'true_false') {
                $op = '{"A":"True","B":"False"}';
                if ($answer_text == true || $answer_text == 'True') {
                    $answer = 'A';
                } else {
                    $answer = 'B';
                }
            }


            if ($request->question_type == 'short_answer') {
                $op = '{"A":"' . $answer_text . '"}';
                $answer = 'A';
            }

            $q = new ResourceQuestion();
            $q->resource_id = $request->id;
            //$q->quiz_qid = $r->id;
            $q->question = $data['question'];
            $q->answer = $answer;
            $q->answer_text = $answer_text;
            $q->options = $op;
            $q->type = $request->question_type;
            $q->save();
        }

        // The rest of the string can be obtained by removing the JSON parts
        $restOfString = preg_replace($pattern, '', $jsonString);

        echo "\nRest of the string:\n";
        echo $jsonString;
    }

    public function generate_question2(Request $request)
    {
        //return $request->qid;
        //sleep(5);

        // $curl = curl_init();
        // curl_setopt_array($curl, array(
        //     CURLOPT_URL => 'https://quizgecko.com/api/v1/quiz/' . $request->qid,
        //     CURLOPT_RETURNTRANSFER => true,
        //     CURLOPT_ENCODING => '',
        //     CURLOPT_MAXREDIRS => 10,
        //     CURLOPT_TIMEOUT => 0,
        //     CURLOPT_FOLLOWLOCATION => true,
        //     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //     CURLOPT_CUSTOMREQUEST => 'GET',
        // ));

        // $curl_data2 = curl_exec($curl);

        // curl_close($curl);

        // Decode JSON into PHP array
        // $response_data = json_decode($curl_data);
        $d = json_decode($request->qid, true);
        foreach ($d as $r) {
            return $r['question'];
            $op = array();
            $answer = '';
            $answer_text = '';
            $answer_text = $r->answer;
            foreach ($r->questions as $a) {
                if ($r->order == 1) {
                    $op['A'] = $a;
                    // if ($a->correct == 1) {
                    //     $answer = 'A';
                    //     $answer_text = $a;
                    // }
                }
                // if ($a->order == 2) {
                //     $op['B'] = $a->text;
                //     if ($a->correct == 1) {
                //         $answer = 'B';
                //     }
                // }
                // if ($a->order == 3) {
                //     $op['C'] = $a->text;
                //     if ($a->correct == 1) {
                //         $answer = 'C';
                //     }
                // }
                // if ($a->order == 4) {
                //     $op['D'] = $a->text;
                //     if ($a->correct == 1) {
                //         $answer = 'D';
                //     }
                // }

                // if ($a->correct == 1) {
                //     $answer_text = $a->text;
                // }
            }

            $c = ResourceQuestion::where('quiz_qid', $r->id)->where('resource_id', $request->id)->count();

            if ($c == 0) {
                $q = new ResourceQuestion();
                $q->resource_id = $request->id;
                $q->quiz_qid = $r->id;
                $q->question = $r->text;
                $q->answer = $answer;
                $q->answer_text = $answer_text;
                $q->options = json_encode($op);
                $q->type = $r->type;
                $q->save();
            }
        }

        if (isset($d->questions)) {
            foreach ($d->questions as $r) {
                $op = array();
                $answer = '';
                $answer_text = '';
                foreach ($r->answers as $a) {
                    if ($a->order == 1) {
                        $op['A'] = $a->text;
                        if ($a->correct == 1) {
                            $answer = 'A';
                            $answer_text = $a->text;
                        }
                    }
                    if ($a->order == 2) {
                        $op['B'] = $a->text;
                        if ($a->correct == 1) {
                            $answer = 'B';
                        }
                    }
                    if ($a->order == 3) {
                        $op['C'] = $a->text;
                        if ($a->correct == 1) {
                            $answer = 'C';
                        }
                    }
                    if ($a->order == 4) {
                        $op['D'] = $a->text;
                        if ($a->correct == 1) {
                            $answer = 'D';
                        }
                    }

                    if ($a->correct == 1) {
                        $answer_text = $a->text;
                    }
                }

                $c = ResourceQuestion::where('quiz_qid', $r->id)->where('resource_id', $request->id)->count();

                if ($c == 0) {
                    $q = new ResourceQuestion();
                    $q->resource_id = $request->id;
                    $q->quiz_qid = $r->id;
                    $q->question = $r->text;
                    $q->answer = $answer;
                    $q->answer_text = $answer_text;
                    $q->options = json_encode($op);
                    $q->type = $r->type;
                    $q->save();
                }
            }
        }

        return $request->qid;
    }

    public function image_replace(Request $request)
    {
        //return $request;
        $path = 'storage/' . $request->file->store('resource', 'public');
        return $path;
    }

    public function resource_question(Request $request)
    {
        $q = ResourceQuestion::where('resource_id', $request->id)->get();
        $data = '';
        $cc = 0;
        foreach ($q as $r) {
            ++$cc;
            $op = json_decode($r->options);
            $ck = '';
            $ck1 = '';
            $ck2 = '';
            $ck3 = '';
            $ck4 = '';
            switch ($r->answer) {
                case 'A':
                    $ck1 = 'checked';
                    break;
                case 'B':
                    $ck2 = 'checked';
                    break;
                case 'C':
                    $ck3 = 'checked';
                    break;
                case 'D':
                    $ck4 = 'checked';
                    break;
                default:
                    $ck = $r->answer;
                    break;
            }
            if ($r->type == 'multiple_choice') {
                $data .= '<div class="single-question-area">
                <div class="row">
                <div class="col-11">
                <div class="single-question" style="display: flex">
                    <span>' . $cc . '. &nbsp; </span> <p contenteditable  class="qus_an" data-id="' . $r->id . '"> ' . $r->question . '</p>
                </div>
                </div>
                <div class="col-1" style="cursor: pointer; color: #A0A3BD" onclick="qusDel(' . $r->id . ')">
                <i class="fa fa-trash" aria-hidden="true"></i>
                </div>
                </div>
                <div class="mcq-ans-area">

                <div class="mcq-ans">
                    <p>
                    <input type="hidden" value="A" id="mcq_answer-11">
                    <input type="hidden" value="gjg" id="mcq_answer_text-11">
                    <input type="radio" class="mcq_answer" data-key="A" data-id="' . $r->id . '" name="mcq-' . $r->id . '" id="mcq-' . $r->id . '_ans-1" value="mcq-' . $r->id . '_ans-1" ' . $ck1 . '>
                    <label for="mcq-1_ans-1">A. <label class="op_edit" data-id="' . $r->id . '" data-op="A" contenteditable>' . $op->A . '</label></label>
                    </p>
                </div>

                <div class="mcq-ans">
                    <p>
                    <input type="hidden" value="B" id="mcq_answer-12">
                    <input type="hidden" value="jgj" id="mcq_answer_text-12">
                    <input type="radio" class="mcq_answer" data-key="B" data-id="' . $r->id . '" name="mcq-' . $r->id . '" id="mcq-' . $r->id . '_ans-2" value="mcq-' . $r->id . '_ans-2" ' . $ck2 . '>
                    <label for="mcq-1_ans-2">B. <label class="op_edit" data-id="' . $r->id . '" data-op="B" contenteditable>' . $op->B . '</label></label>
                    </p>
                </div>';
                if (isset($op->C)) {
                    $data .= '<div class="mcq-ans">
                    <p>
                    <input type="hidden" value="C" id="mcq_answer-13">
                    <input type="hidden" value="gj" id="mcq_answer_text-13">
                    <input type="radio" class="mcq_answer" data-key="C" data-id="' . $r->id . '" name="mcq-' . $r->id . '" id="mcq-' . $r->id . '_ans-3" value="mcq-' . $r->id . '_ans-3" ' . $ck3 . '>
                    <label for="mcq-1_ans-3">C. <label class="op_edit" data-id="' . $r->id . '" data-op="C" contenteditable>' . $op->C . '</label></label>
                    </p>
                </div>';
                }
                if (isset($op->D)) {
                    $data .= '<div class="mcq-ans">
                    <p>
                    <input type="hidden" value="D" id="mcq_answer-14">
                    <input type="hidden" value="gj" id="mcq_answer_text-14">
                    <input type="radio" class="mcq_answer" data-key="D" data-id="' . $r->id . '" name="mcq-' . $r->id . '" id="mcq-' . $r->id . '_ans-4" value="mcq-' . $r->id . '_ans-4" ' . $ck4 . '>
                    <label for="mcq-1_ans-4">D. <label class="op_edit" data-id="' . $r->id . '" data-op="D" contenteditable>' . $op->D . '</label></label>
                    </p>
                </div>';
                }
                $data .= ' </div></div>';
            } else if ($r->type == 'true_false') {
                $data .= '<div class="single-question-area">
                <div class="row">
                <div class="col-11">
                <div class="single-question" style="display: flex">
                    <span>' . $cc . '. &nbsp; </span> <p contenteditable  class="qus_an" data-id="' . $r->id . '"> ' . $r->question . '</p>
                </div>
                </div>
                <div class="col-1" style="cursor: pointer; color: #A0A3BD" onclick="qusDel(' . $r->id . ')">
                <i class="fa fa-trash" aria-hidden="true"></i>
                </div>
                </div>
                <div class="mcq-ans-area">

                <div class="mcq-ans">
                    <p>
                    <input type="hidden" value="A" id="tf_answer-21">
                    <input type="hidden" value="True" id="tf_answer_text-21">
                    <input type="radio" class="tf_answer" data-key="A" data-id="' . $r->id . '" name="tf-' . $r->id . '" id="tf-2_ans-1" value="tf-' . $r->id . '_ans-1" ' . $ck1 . '>
                    <label for="tf-2_ans-1">A. ' . $op->A . '</label>
                    </p>
                </div>

                <div class="mcq-ans">
                    <p>
                    <input type="hidden" value="B" id="tf_answer-22">
                    <input type="hidden" value="False" id="tf_answer_text-22">
                    <input type="radio" class="tf_answer" data-key="B" data-id="' . $r->id . '" name="tf-' . $r->id . '" id="tf-2_ans-2" value="tf-' . $r->id . '_ans-2" ' . $ck2 . '>
                    <label for="tf-2_ans-2">B. ' . $op->B . '</label>
                    </p>
                </div>
            </div></div>';
            } else if ($r->type == 'short_answer') {
                $data .= '<div class="single-question-area">
                <div class="row">
                <div class="col-11">
                <div class="single-question" style="display: flex">
                    <span>' . $cc . '. &nbsp; </span> <p contenteditable  class="qus_an" data-id="' . $r->id . '"> ' . $r->question . '</p>
                </div>
                </div>
                <div class="col-1" style="cursor: pointer; color: #A0A3BD" onclick="qusDel(' . $r->id . ')">
                <i class="fa fa-trash" aria-hidden="true"></i>
                </div>
                </div>
                <div class="mcq-ans-area">
                    <div class="mcq-ans">
                        <p contenteditable  class="fill_an" data-id="' . $r->id . '">' . $r->answer_text . '</p>
                    </div>
                </div>
            </div>';
            }
        }
        return $data;
    }

    public function resource_qus_del(Request $request)
    {
        if ($request->all) {
            $q = DB::table('lr_questions')->where('resource_id', $request->id)->delete();
        } else {
            $q = ResourceQuestion::find($request->id);
            $q->delete();
        }
    }

    public function resource_qus_update(Request $request)
    {
        $q = ResourceQuestion::find($request->id);
        $rs = Resource::find($q->resource_id);
        if ($rs->user_id == Auth::user()->uid || $rs->user_id == 0) {
            if ($request->key) {
                $q->answer = $request->key;
                $options = json_decode($q->options);

                if ($request->key == 'A') {
                    $q->answer_text = $options->A;
                } else if ($request->key == 'B') {
                    $q->answer_text = $options->B;
                } else if ($request->key == 'C') {
                    $q->answer_text = $options->C;
                } else if ($request->key == 'D') {
                    $q->answer_text = $options->D;
                } else {
                    $q->answer_text = $request->key;
                }
            }
            if ($request->op) {
                $options = json_decode($q->options);
                $options_a = $options->A;
                if ($q->answer == $request->op) {
                    $q->answer_text = $request->text;
                }
                if (isset($options->B)) {
                    $options_b = $options->B;
                    $options_c = $options->C;
                    $options_d = $options->D;

                    if ($request->op == 'A') {
                        $options_a = $request->text;
                    }
                    if ($request->op == 'B') {
                        $options_b = $request->text;
                    }
                    if ($request->op == 'C') {
                        $options_c = $request->text;
                    }
                    if ($request->op == 'D') {
                        $options_d = $request->text;
                    }
                    $ops = [
                        "A" => $options_a,
                        "B" => $options_b,
                        "C" => $options_c,
                        "D" => $options_d
                    ];

                    $op = json_encode($ops);
                    $q->options = $op;
                } else {
                    $ops = [
                        "A" => $request->text
                    ];

                    $op = json_encode($ops);
                    $q->options = $op;
                }
            }
            if ($request->qus) {
                $q->question = $request->qus;
            }
            $q->update();
        } else {
            return 'Only owner can data update';
        }
    }

    public function add_question(Request $request)
    {
        //return $request;
        $q = new ResourceQuestion();
        $q->resource_id = $request->id;
        $q->question = $request->question_answer['question'];
        $q->answer = $request->question_answer['answer'];
        $q->answer_text = $request->question_answer['answer_text'];
        $q->options = json_encode($request->question_answer['choices']);
        $q->type = $request->question_answer['type'];
        $q->save();
    }

    public function load_resources(Request $request)
    {
        $d = DB::table('lr_resources')
            ->leftJoin('hub_users', 'hub_users.id', 'lr_resources.user_id')
            ->where('lr_resources.id', $request->id)
            ->select('lr_resources.*', 'hub_users.name as ownerName')
            ->first();
        $qus = ResourceQuestion::where('resource_id', $request->id)->get();
        $owner = 0;
        if ($d->user_id == Auth::user()->uid || $d->user_id == 0) {
            $owner = 1;
        }
        return compact('d', 'qus', 'owner');
    }

    public function update_resource(Request $request)
    {
        $rs = Resource::find($request->id);
        if ($rs->user_id == Auth::user()->uid || $rs->user_id == 0) {
            $r = DB::table('lr_resources')
                ->where('id', $request->id)
                ->update([
                    $request->col => $request->data
                ]);
            return '';
        } else {
            return 'Only owner can data update';
        }
    }

    public function resource_published(Request $request)
    {
        $uid = Auth::user()->uid;
        $r = Resource::find($request->id);
        if ($r->user_id == Auth::user()->uid || $r->user_id == 0) {
            $r->user_id = $uid;
            $r->ins_id = Auth::user()->ins_id;
            $r->update();
        }

        return '{"status": "success"}';
    }

    public function load_student($q)
    {
        $data = DB::table('hub_users')
            ->where('type', 1)
            ->where('ins_id', Auth::user()->ins_id);

        if ($q) {
            $data = $data->where('name', 'like', '%' . $q . '%');
        }
        $data = $data->get();
        return $data;
    }

    public function course_student($cid, $q)
    {
        $data = DB::table('course_students')
            ->join('hub_users', 'hub_users.id', '=', 'course_students.std_id')
            ->where('course_students.cid', $cid);

        if ($q) {
            $data = $data->where('hub_users.name', 'like', '%' . $q . '%');
        }
        $data = $data->select('hub_users.*')->get();
        return $data;
    }

    public function download_question(Request $request)
    {
        ini_set('max_execution_time', '300');
        $res = $resource = DB::table('lr_resources')
            ->leftJoin('hub_users', 'lr_resources.user_id', '=', 'hub_users.id')
            ->leftJoin('category', 'lr_resources.category', '=', 'category.id')
            ->select('hub_users.name as user_name', 'category.name as category_name', 'lr_resources.*')
            ->where('lr_resources.id', $request->id)->first();
        $qus = ResourceQuestion::where('resource_id', $request->id)->get();
        $ans = $request->ans;

        $qr = QrCode::size(100)
            ->merge('/storage/app/favicon.png')
            ->generate('https://www.youtube.com/watch?v=' . $res->path);

        return view('teacher.question_download', compact('res', 'qus', 'ans', 'qr'))->render();
        $data['res'] = $res;
        $data['qus'] = $qus;
        $data['ans'] = $ans;

        // $pdf = Pdf::loadView('teacher.question_download', $data);
        // return $pdf->download('test.pdf');

        $dompdf = new Dompdf();
        $dompdf->loadHtml('hello world');

        $dompdf->setPaper('A4', 'portrait');

        // Render PDF (optional: you can save to a file or output to browser)
        $dompdf->render();

        // Output the generated PDF to the browser with download
        $dompdf->stream('filename.pdf');
    }


    public function download_question2(Request $request)
    {
        $res = $resource = DB::table('lr_resources')
            ->join('hub_users', 'lr_resources.user_id', '=', 'hub_users.id')
            ->join('category', 'lr_resources.category', '=', 'category.id')
            ->select('hub_users.name as user_name', 'category.name as category_name', 'lr_resources.*')
            ->where('lr_resources.id', $request->id)->first();
        $qus = ResourceQuestion::where('resource_id', $request->id)->get();
        $ans = $request->ans;
        //return view('teacher.question_download', compact('res', 'qus', 'ans'));
        //return view('teacher.question_download', compact('res', 'qus', 'ans'))->render();
        $data['res'] = $res;
        $data['qus'] = $qus;
        $data['ans'] = $ans;
        $html = view('teacher.question_download', $data)->render();

        // Set dompdf options
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        // Instantiate Dompdf with options
        $dompdf = new Dompdf($options);


        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);

        $dompdf->setPaper('A4', 'portrait');

        // Render PDF (optional: you can save to a file or output to browser)
        $dompdf->render();

        // Output the generated PDF to the browser with download
        $dompdf->stream('filename.pdf');
    }

    public function elevate()
    {
        $navActive = "elevate";

        $user_id = Auth::user()->uid;



        $pre = DB::table('presentation')->where('thr_id', 0)->where('status', 1)->get();
        return view('teacher.elevate', compact('navActive', 'pre'));
    }
}
