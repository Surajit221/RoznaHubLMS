<?php

namespace App\Http\Controllers\teacher;

use App\Http\Controllers\Controller;
use App\Models\CoTeacherCourse;
use App\Models\Course;
use App\Models\CourseStudent;
use App\Models\Groups;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $g = DB::table('groups')
            ->where('cid', $request->cid)
            ->orderBy('id', 'desc')
            ->limit(6)->get();
        $data = '<div class="row">';
        foreach ($g as $r) {
            $act = ($r->id == $request->group) ? 'active' : '';
            $c = DB::table('course_students')
                ->where('gid', $r->id)
                ->count();
            $data .= '<div class="col-md-3 col-sm-6 col-6 card-col">
                                <div class="group-box groups ' . $act . '" data-id="' . $r->id . '">
                                    <span data-id="' . $r->id . '" contenteditable>' . $r->name . '</span>
                                    <div class="group-member">
                                        <span><img src="assets/images/create-cource/group-images-one.png"
                                                alt=""></span>
                                        <span><img src="assets/images/create-cource/group-images-two.png"
                                                alt=""></span>
                                        <span><img src="assets/images/create-cource/group-images-three.png"
                                                alt=""></span>
                                        <span><img src="assets/images/create-cource/group-images-four.png"
                                                alt=""></span>
                                        <span><a class="all-member-link" href="#">' . $c . '</a></span>
                                    </div>
                                </div>
                            </div>';
        }
        $data .= '</div>';

        return $data;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $g = new Groups();
        $g->name = $request->name;
        $g->thr_id = Auth::user()->uid;
        if ($request->cid) {
            $g->cid = $request->cid;
        } else {
            $g->cid = $request->temp;
        }
        $g->save();

        return $g;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function assignStudent(Request $request)
    {
        // $s = (new CourseController)->hub_users(1, $request->limit, $request->data);
        // $count = DB::table('hub_users')
        //     ->where('ins_id', Auth::user()->ins_id)
        //     ->where('type', 1)
        //     ->count();
        // $selected = 0;
        // $data = '';
        // foreach ($s as $r) {
        //     $has = DB::table('course_students')
        //         ->where('cid', $request->cid)
        //         ->where('std_id', $r->id)->count();
        //     if ($has == 0) {
        //         $sel = '';
        //     } else {
        //         $sel = 'checked';
        //         ++$selected;
        //     }

        //     $data .= '<tr class=" responsive_anserware_tables aggtrs">

        //     <td class="responsive-table__body__text asg_trrsa responsive-table__body__text--status">' . $r->name . '</td>
        //     <td class="responsive-table__body__text asg_trrsa responsive-table__body__text--types">' . $r->email . '</td>

        //     <td class="responsive-table__body__text asg_trrsa responsive-table__body__text--country">
        //         <div class="check_box_area">
        //             <label class="check_box_container">
        //                 <input type="checkbox" class="std_ck" data-id="' . $r->id . '" ' . $sel . '>
        //                 <span class="checkmark"></span>
        //               </label>
        //         </div>
        //     </td>

        // </tr>';
        // }
        $data = '';
        $selected = 0;
        $count = 0;
        if ($request->data) {
            $s = $this->hub_users(1, $request->limit, $request->data);
        } else {
            $s = DB::table('course_students')
                ->leftJoin('hub_users', 'hub_users.id', '=', 'course_students.std_id')
                ->where('course_students.cid', $request->cid);
                if($request->group){
                    $s = $s->where('course_students.gid', $request->group);
                }
                $s = $s->select('course_students.*', 'hub_users.name', 'hub_users.email', 'hub_users.type')
                ->get();
            $selected = count(collect($s));
        }
        $count = count(collect($s));
        foreach ($s as $r) {
            if (Auth::user()->ins_id == $r->ins_id && $r->type == 1) {
                if ($request->data) {
                    $has2 = DB::table('course_students')
                        ->where('cid', $request->cid)
                        // ->where('gid', $request->group)
                        ->where('std_id', $r->id)->get();
                    $has = count(collect($has2));
                    if ($has == 0) {
                        $sel = '';
                    } else {
                        $sel = 'checked';
                        ++$selected;
                    }
                    $uid = $r->id;
                } else {
                    $sel = 'checked';
                    $has = 0;
                    $uid = $r->std_id;
                }
                if ($has == 0 || isset($has2[0]->gid) && $has2[0]->gid == $request->group) {
                    $data .= '<span class="student-details ">
                            <span class="group-student-remove">' . $r->name . '</span>
                            <span class="group-student-remove">' . $r->email . '</span>
                            <span class="group-student-remove">
                                    <div class="form-check">
                                    <input class="form-check-input std_ck" type="checkbox" value="" id="flexCheckDefault" data-id="' . $uid . '" ' . $sel . '>
                                    <label class="form-check-label" for="flexCheckDefault">
                                        Assign
                                    </label>
                                    </div>
                            </span>
                        </span>';
                }
            }
        }
        // if ($selected > 0) {
        //     $selected = $selected - 1;
        // }
        return compact('data', 'count', 'selected');
    }

    public function assignTeacher(Request $request)
    {
        $s = $this->hub_users(2, $request->limit, $request->data);
        $count = DB::table('hub_users')
            ->where('ins_id', Auth::user()->ins_id)
            ->where('type', 2)
            ->count();
        $selected = 0;
        $data = '';
        foreach ($s as $r) {
            $has = DB::table('co_teachers')
                ->where('cid', $request->cid)
                ->where('thr_id', $r->id)->first();
            $sel1 = '';
            $sel2 = '';
            if ($has == null) {
                $sel = '';
            } else {
                $sel = 'checked';
                $sel1 = ($has->add_option == 1) ? 'checked' : '';
                $sel2 = ($has->edit_option == 1) ? 'checked' : '';
                ++$selected;
            }

            $data .= '<span class="student-details ">
                            <span class="group-student-remove">' . $r->name . '</span>
                            <span class="group-student-remove">' . $r->email . '</span>
                            <span class="group-student-remove">
                                    <div class="form-check">
                                    <input class="form-check-input thr_ck" type="checkbox" value="" id="flexCheckDefault" data-type="1" data-id="' . $r->id . '" ' . $sel . '>
                                    <label class="form-check-label" for="flexCheckDefault">
                                        Assign
                                    </label>
                                    </div>
                            </span>
                            <span class="group-student-remove">
                                    <div class="form-check">
                                    <input class="form-check-input thr_ck" type="checkbox" value="" id="flexCheckDefault" data-type="2" data-id="' . $r->id . '" ' . $sel1 . '>
                                    <label class="form-check-label" for="flexCheckDefault">
                                        Add
                                    </label>
                                    </div>
                            </span>
                            <span class="group-student-remove">
                                    <div class="form-check">
                                    <input class="form-check-input thr_ck" type="checkbox" value="" id="flexCheckDefault" data-type="3" data-id="' . $r->id . '" ' . $sel2 . '>
                                    <label class="form-check-label" for="flexCheckDefault">
                                        Edit
                                    </label>
                                    </div>
                            </span>
                        </span>';
        }

        return compact('data', 'count', 'selected');
    }

    public function hub_users($type = '', $limit = 0, $q = '')
    {
        $s = DB::table('hub_users')->where('ins_id', Auth::user()->ins_id);
        if ($type) {
            $s = $s->where('type', $type);
        }
        if ($q != '') {
            $s = $s->where('name', 'like', '%' . $q . '%')
                ->orWhere('email', 'like', '%' . $q . '%');
        }
        if ($limit > 0) {
            $s = $s->limit($limit);
        }
        $s = $s->get();

        return $s;
    }

    public function assignStd(Request $request)
    {
        $ct = 0;
        $selected = 0;
        $cc = DB::table('course_students')
            ->where('cid', $request->cid)
            ->where('gid', $request->gid)
            ->where('ins_id', Auth::user()->ins_id)
            ->where('std_id', $request->uid)
            ->first();

        if ($cc == null) {
            $ct = 1;
            $c = new CourseStudent();
            $c->std_id = $request->uid;
            $c->cid = $request->cid;
            $c->gid = $request->gid;
            $c->ins_id = Auth::user()->ins_id;
            $c->save();
        } else {
            $c = CourseStudent::find($cc->id);
            $c->delete();
        }

        $selected = DB::table('course_students')
            ->where('cid', $request->cid)
            ->where('gid', $request->gid)
            ->count();
        // if ($selected > 0) {
        //     $selected = $selected - 1;
        // }
        return compact('ct', 'selected');
    }

    public function assignThr(Request $request)
    {
        $ct = 0;
        $selected = 0;
        $cc = DB::table('co_teachers')
            ->where('cid', $request->cid)
            ->where('thr_id', $request->uid)
            ->first();

        if ($cc == null) {
            $ct = 1;
            if ($request->ck == 1) {
                $c = new CoTeacherCourse();
                $c->thr_id = $request->uid;
                $c->cid = $request->cid;
                $c->ins_id = Auth::user()->ins_id;
                if ($request->type == 2) {
                    $c->add_option = 1;
                }
                if ($request->type == 3) {
                    $c->edit_option = 1;
                }
                $c->save();
            }
        } else {
            $c = CoTeacherCourse::find($cc->id);
            if ($request->type == 2) {
                $c->add_option = $request->ck;
            }
            if ($request->type == 3) {
                $c->edit_option = $request->ck;
            }
            $c->update();
            if ($request->type == 1 && $request->ck == 0) {
                $c->delete();
            }
        }

        $selected = DB::table('co_teachers')
            ->where('cid', $request->cid)
            ->count();

        return compact('ct', 'selected');
    }

    public function new_course(Request $request){
        //return $request;
        $c = new Course();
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
        $c->save();

        $s = DB::table('course_students')
        ->where('cid', $request->cid)
        ->update([
            'cid' => $c->id
        ]);

        $t = DB::table('co_teachers')
        ->where('cid', $request->cid)
        ->update([
            'cid' => $c->id
        ]);

        Session::flash('success', 'New course added');

        return redirect('/teacher/my_courses');
    }
}
