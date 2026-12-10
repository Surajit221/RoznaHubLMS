<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\AnswerAttempt;
use App\Models\Course;
use App\Models\Question;
use App\Models\Resource;
use App\Models\ResourcesAssignment;
use App\Models\SelfPace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class LRController extends Controller
{
    public function rozna_lr(Request $request)
    {
        //$data = $this->filter($request)->paginate(20);
        //return $data;
        $data = (new StudentController)->myCourses();
        return view('student.teacher_led', compact('data'));
    }

    private function filter(Request $request)
    {
        $query = Resource::where('privacy', 1)
            ->where('ins_id', Auth::user()->ins_id);
        //->where('published', TRUE);

        if ($request->title)
            $query->where('title', 'like', '%' . $request->title . '%');
        if ($request->level)
            $query->where('level', $request->level);
        if ($request->type)
            $query->where('type', $request->type);
        if ($request->category)
            $query->where('category', $request->category);

        return $query;
    }

    public function rozna_lr_assignment($id)
    {
        $data = DB::table('resources_students')
            ->join('resources_assignments', 'resources_assignments.id', 'resources_students.aid')
            ->where('resources_students.std_id', Auth::user()->uid)
            ->where('resources_assignments.cid', $id)
            ->select('resources_assignments.*')
            ->get();

        return view('student.lr_assigment', compact('data'));
    }

    public function lr_assinment_view($id)
    {
        $data = ResourcesAssignment::find($id);

        $v = DB::table('resources_videos')
            ->join('lr_resources', 'lr_resources.id', '=', 'resources_videos.rid')
            ->join('hub_users', 'hub_users.id', 'lr_resources.user_id')
            ->where('resources_videos.aid', $id)
            ->select('lr_resources.*', 'hub_users.name as user')
            ->get();
        if (count(collect($v)) == 0) {
            $res = DB::table('lr_resources')
                ->join('hub_users', 'hub_users.id', 'lr_resources.user_id')
                ->where('lr_resources.privacy', 1)
                // ->where('lr_resources.user_id', $data->thr_id)
                ->where('lr_resources.type', $data->resource_type)
                ->where('lr_resources.level', $data->level)
                ->select('lr_resources.*', 'hub_users.name as user')
                ->get();
        } else {
            $res = $v;
        }
        return view('student.lr_assignment_view', compact('data', 'res'));
    }

    public function lr_view(Request $request)
    {
        $data = Resource::find($request->id);
        return view('student.lr_view', compact('data'));
    }

    public function lr_quiz(Request $request)
    {
        $resource = Resource::find($request->id);
        if (isset($request->sid)) {
            $qus = DB::table('lr_questions')
                ->where('resource_id', $resource->id)
                ->inRandomOrder()
                ->limit(1)
                ->get();
            $total = count(collect($qus));

            $attempt = AnswerAttempt::where('rid', $resource->id)
                ->where('sid', $request->aid)
                ->where('uid', Auth::user()->uid)
                ->count();
            if ($attempt > 1) {
                Session::flash('error', 'No more attempt');
                return back();
            }

            $last = AnswerAttempt::where('rid', $resource->id)
                ->where('sid', $request->sid)
                ->where('uid', Auth::user()->uid)
                ->where('end', null)->first();
            if ($last == null) {
                $a  = new AnswerAttempt();
                $a->rid = $resource->id;
                $a->sid = $request->sid;
                //$a->cid = $as->cid;
                $a->uid = Auth::user()->uid;
                $a->att = 1;
                $a->word = 0;
                $a->start = date('Y-m-d H:i:s');
                $a->save();
                $unique = $a->id;
                $att = $a->att;
            } else {
                $unique = $last->id;
                $att = $last->att;
                $t = Answer::where('unique_key', $unique)
                    ->delete();
            }

            return view('student.lr_quiz_show', compact('resource', 'unique', 'qus', 'att', 'total'));
        }


        $as = ResourcesAssignment::find($request->aid);
        $q = DB::table('lr_questions')
            ->where('resource_id', $resource->id)
            ->get()->count();
        $per = $as->questions;


        $attempt = AnswerAttempt::where('rid', $resource->id)
            ->where('aid', $request->aid)
            ->where('uid', Auth::user()->uid)
            ->count();
        if ($attempt > $as->attempt) {
            Session::flash('error', 'No more attempt');
            return back();
        }

        $last = AnswerAttempt::where('rid', $resource->id)
            ->where('aid', $request->aid)
            ->where('uid', Auth::user()->uid)
            ->where('end', null)->first();
        if ($last == null) {
            if ($attempt == $as->attempt) {
                Session::flash('error', 'No more attempt');
                return back();
            }
            $a  = new AnswerAttempt();
            $a->rid = $resource->id;
            $a->aid = $request->aid;
            $a->cid = $as->cid;
            $a->uid = Auth::user()->uid;
            $a->att = $attempt + 1;
            $a->word = 0;
            $a->start = date('Y-m-d H:i:s');
            $a->save();
            $unique = $a->id;
            $att = $a->att;
        } else {
            $unique = $last->id;
            $att = $last->att;
            $t = Answer::where('unique_key', $unique)
                ->delete();
        }

        $limt = round($q * $per / 100);

        $qus = DB::table('lr_questions')
            ->where('resource_id', $resource->id);
        if ($as->q_type != 'all') {
            $qus = $qus->where('type', $as->q_type);
        }
        $qus = $qus->limit($limt);
        if ($as->randomize == 1) {
            $qus = $qus->inRandomOrder();
        }
        $qus = $qus->get();
        $total = count(collect($qus));
        //return $qus;
        return view('student.lr_quiz_show', compact('resource', 'unique', 'qus', 'att', 'total'));
    }


    public function quiz_ans_submit(Request $request)
    {

        $att = AnswerAttempt::find($request->unique);

        $ans = DB::table('answers')
            ->where('uid', Auth::user()->uid)
            ->where('rid', $request->rid)
            ->where('qid', $request->qid)
            ->where('unique_key', $request->unique)->first();

        $q = Question::find($request->qid);
        //$pass = 0;

        if ($q->type == "short_answer") {
            $aa = strtolower($q->answer_text);
            $aa = trim($aa, " ");
            $ua = strtolower($request->ans);
            $ua = trim($ua, " ");
            $pass = ($aa == $ua) ? 1 : 0;
        } else {
            $aa = strtolower($q->answer);
            $aa = trim($aa, " ");
            $ua = strtolower($request->ans);
            $ua = trim($ua, " ");
            $pass = ($aa == $ua) ? 1 : 0;
        }

        if ($ans == null) {
            $a = new Answer();
        } else {
            $a = Answer::find($ans->id);
        }
        $a->uid = Auth::user()->uid;
        $a->aid = $att->aid;
        $a->cid = $att->cid;
        $a->self_paced_id = $att->sid;
        $a->rid = $request->rid;
        $a->qid = $request->qid;
        $a->unique_key = $request->unique;
        $a->answer = $request->ans;
        $a->pass = $pass;
        $a->save();

        return $a;
    }

    public function quiz_submit($unique, $total)
    {
        $score = DB::table('answers')
            ->where('unique_key', $unique)
            ->sum('pass');
        $pass = 0;
        $a = AnswerAttempt::find($unique);
        $resource = Resource::find($a->rid);
        $a->score = $score;
        $a->total = $total;
        if ($score == $total) {
            $a->word = $resource->word_count;
            $pass = 1;
        }
        $a->end = date('Y-m-d H:i:s');
        $a->update();

        Session::remove('quiz');

        if ($a->sid) {
            $url = '/student/self_paces_view/' . $a->sid;
            //return redirect('/student/self_paces_view/' . $a->sid);
        } else {
            $url = '/student/lr_assinment_view/' . $a->aid;
            //return redirect('/student/lr_assinment_view/' . $a->aid);
        }
        return compact('pass', 'url');
    }

    public function lr_reports(Request $request)
    {

        $data = DB::table('resources_students')
            ->join('resources_assignments', 'resources_assignments.id', 'resources_students.aid')
            ->where('resources_students.std_id', Auth::user()->uid)
            ->select('resources_assignments.*')
            ->get();

        return view('student.lr_report', compact('data'));
    }

    public function lr_report_view($id)
    {

        $as = ResourcesAssignment::find($id);
        $res = DB::table('answer_attempts')
            ->join('lr_resources', 'lr_resources.id', 'answer_attempts.rid')
            ->where('answer_attempts.aid', $id)
            ->where('answer_attempts.sid', null)
            ->where('answer_attempts.end', '!=', null)
            ->select('lr_resources.title', 'answer_attempts.*')
            ->get();
        return view('student.lr_report_view', compact('as', 'res'));
    }

    public function lr_target_set(Request $request)
    {
        $s = new SelfPace();
        $s->name = $request->name;
        $s->words = $request->words;
        $s->uid = Auth::user()->uid;
        $s->save();
        Session::flash('success', 'Set new target');
        return back();
    }

    public function self_paces(Request $request)
    {
        $data = SelfPace::where('uid', Auth::user()->uid)->get();
        return view('student.self_paced', compact('data'));
    }

    public function self_paces_view($id)
    {
        $data = SelfPace::find($id);
        $res = DB::table('lr_resources')
            ->join('hub_users', 'hub_users.id', 'lr_resources.user_id')
            ->where('lr_resources.privacy', 1)
            // ->where('lr_resources.user_id', $data->thr_id)
            ->select('lr_resources.*', 'hub_users.name as user')
            ->get();


        $wscore = 0;
        $ss = DB::table('answer_attempts')
            ->where('sid', $id)
            ->groupBy('rid')
            ->get();
        foreach ($ss as $rr) {
            $wscore += $rr->word;
        }

        $current = $wscore;
        $total = $data->words;
        $progress = ($total > 0) ? round(($current / $total) * 100) : 0;
        return view('student.self_paced_view', compact('data', 'res', 'progress', 'current', 'total'));
    }
}
