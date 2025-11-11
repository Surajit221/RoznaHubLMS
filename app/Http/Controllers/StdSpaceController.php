<?php

namespace App\Http\Controllers;

use App\Models\HubUser;
use App\Models\PostComment;
use App\Models\PostLike;
use App\Models\Space;
use App\Models\SpaceContent;
use App\Models\SpacePoll;
use App\Models\SpacePost;
use App\Models\SpaceQuiz;
use App\Models\SpaceScore;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class StdSpaceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
        //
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
        $data = Space::where('skey', $id)->first();
        $sid = $data->id;
        $owner = HubUser::find($data->thr_id);
        return view('student.space_wall2', compact('data', 'owner', 'sid'));
        return view('student.space_wall', compact('data', 'owner'));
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

    public function space_update(Request $request)
    {
        $s = DB::table('hub_space')
            ->where('id', $request->id)
            ->update([
                $request->col => $request->data
            ]);

        return $s;
    }

    public function new_post(Request $request)
    {
        //return $request;

        $s = new SpacePost();
        $s->subject = $request->subject;
        $s->description = $request->description;
        $s->image = $request->image;
        $s->cid = $request->cid;
        $s->sid = $request->sid;
        $s->type = $request->type;
        $s->cid = $request->cid;
        $s->create_at = date('Y-m-d H:i:s');
        $s->uid = Auth::user()->uid;
        $s->save();

        $s = DB::table('users')
        ->update([
            'space_data' => 1
        ]);

        return $s;
    }

    public function content_update(Request $request)
    {
        //return $request;
        $c = SpaceContent::find($request->id);
        $c->description = $request->description;
        if ($request->content) {
            $c->content = $request->content;
        }
        if ($request->file) {
            $c->content = env('APP_URL') . 'storage/' . $request->file->store('media', 'public');
        }

        if ($request->content == 'remove') {
            $c->content = '';
        }

        $c->update();

        $s = DB::table('users')
        ->update([
            'space_data' => 1
        ]);

        return back();
    }

    public function content_del(Request $request)
    {
        $c = SpaceContent::find($request->id);
        $c->delete();

        $s = DB::table('users')
        ->update([
            'space_data' => 1
        ]);

        return $c;
    }

    public function space_post_color(Request $request)
    {
        $s = SpacePost::find($request->id);
        $s->color = $request->color;
        $s->update();

        $s = DB::table('users')
        ->update([
            'space_data' => 1
        ]);

        return $s;
    }

    public function post_del(Request $request)
    {
        $s = SpacePost::find($request->id);
        $s->delete();

        $s = DB::table('users')
        ->update([
            'space_data' => 1
        ]);

        return $s;
    }

    public function post_update(Request $request)
    {
        $s = SpacePost::find($request->id);
        $s->description = $request->description;
        $s->subject = $request->subject;
        if ($request->content == 'remove') {
            $s->image = '';
            $s->video = '';
        } else {
            $s->image = $request->content;
        }
        $s->update();

        $s = DB::table('users')
        ->update([
            'space_data' => 1
        ]);

        return back();
    }

    public function load_post(Request $request)
    {
        $uid = Auth::user()->uid;
        $u = User::find(Auth::id());
        $u->space_data = 0;
        $u->update();
        $s = Space::find($request->id);
        $p = DB::table('space_post')
            ->leftJoin('hub_users', 'hub_users.id', '=', 'space_post.uid')
            ->leftJoin('hub_space', 'hub_space.id', '=', 'space_post.sid')
            ->where('sid', $request->id)
            ->select('space_post.*', 'hub_users.name', 'hub_users.profile', 'hub_space.like_btn', 'hub_space.comment', 'hub_space.rating', 'hub_space.check_btn', 'hub_space.check_value', 'hub_space.thr_id')
            ->orderBy('id', 'asc')
            ->get();

        $data = '';
        foreach ($p as $r) {
            $c = DB::table('post_like')->where('post_id', $r->id)->where('uid', $uid)->where('type', 1)->count();
            $like_c = ($c) ? 'fa-solid' : 'fa-regular';
            $type = ($c) ? '0' : '1';
            $image = ($r->image) ? '<img class="image" data-img="' . $r->image . '" src="' . asset($r->image) . '" alt="Image" style="width:100%; height:100%; object-fit:cover; border-radius:8px">' : '';
            //$pp = ($r->profile) ? $r->profile : 'https://roznahub.com/images/profile/download.png';
            $uname = ($s->username == 1) ? $r->name : 'Anonymous';
            $pp = ($r->profile) ? '<img class="circle-img" src="' . asset($r->profile) . '" width="30" height="30"> ' : '<span>' . $this->getFirstLatter($uname) . '</span>';
            $l = DB::table('post_like')->where('post_id', $r->id)->where('type', 1)->count();
            $like = ($l) ? $l : '';
            $rating_c = DB::table('post_like')->where('post_id', $r->id)->where('uid', $uid)->where('type', 2)->count();
            $rating = DB::table('post_like')->where('post_id', $r->id)->where('type', 2)->count();
            $res = DB::table('post_like')->where('post_id', $r->id)->where('type', 2)->sum('rating');
            if ($rating > 0 && $rating_c > 0) {
                $res = round($res / $rating, 0);
                $ratings = ($rating_c) ? '(' . $rating . ')' : '';
            } else {
                $ratings = '';
            }

            $check_c = DB::table('post_like')->where('post_id', $r->id)->where('uid', $uid)->where('type', 3)->first();
            $check = DB::table('post_like')->where('post_id', $r->id)->where('type', 3)->count();
            $ch = DB::table('post_like')->where('post_id', $r->id)->where('type', 3)->sum('rating');
            if ($check > 0 && $check_c != null) {
                $ress = round($ch / $check, 0);
                $checks_all = ($check_c->rating) ? $ress . '/10' : '';
                $checks = ($check_c->rating) ? $check_c->rating : 0;
            } else {
                $checks_all = '';
                $checks = '0';
            }

            $data .= '
            <div class="listen-song-area" id="post_' . $r->id . '" style="background-color: #' . $r->color . ';">
                                <div class="listen-song-content">
                                <div class="hero-listen-content-header">
                                    <div class="lishen-song-header">
                                        ' . $pp . '
                                        <span>' . $uname . '</span>
                                        <span>' . $this->timeAgo($r->create_at) . '</span>
                                    </div>';
            if ($uid == $r->uid && $uid > 0) {
                $data .= '<button class="hero-listen-content-btn" id="btnGroupDrop' . $r->id . '" data-bs-toggle="dropdown">
                                        <img src="' . url('assets/images/content-guest/three-dot.svg') . '" alt="">
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $r->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                            <a class="dropdown-item post_ed" data-bs-toggle="modal" data-bs-target="#post_modal" data-id="' . $r->id . '" data-sub="' . $r->subject . '" data-desc="' . $r->description . '" data-img="' . $r->image . '" data-video="' . $r->video . '" href="#"><i class="fa-solid fa-pen-to-square"></i>
                                                Edit</a>
                                            <a class="dropdown-item post_del" onClick="postDel(' . $r->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                                Delete</a>
                                                <div class="dot-layout">
                                                    <span class="color-dot dot0" onClick="changeColor(' . $r->id . ', 1)"></span>
                                                    <span class="color-dot dot1" onClick="changeColor(' . $r->id . ', 2)"></span>
                                                    <span class="color-dot dot2" onClick="changeColor(' . $r->id . ', 3)"></span>
                                                    <span class="color-dot dot3" onClick="changeColor(' . $r->id . ', 4)"></span>
                                                    <span class="color-dot dot4" onClick="changeColor(' . $r->id . ', 5)"></span>
                                                    </div>
                                        </div>';
            }
            $data .= '</div>
                                    <span class="listen-title">' . $r->subject . '</span>
                                    <div class="song-images"  style="width:330px;height:180px;box-sizing:border-box">
                                    ' . $image . '
                                    </div>
                                    <span class="song-description-title">
                                    ' . $r->description . '
                                    </span>
                                    <!--<span class="song-description">

                                    </span>-->
                                    <div class="like-and-review">
                                        <span class="like">';
            if ($r->like_btn) {
                $data .= '<i class="' . $like_c . ' fa-thumbs-up" data-id="' . $r->id . '" data-type="' . $type . '"></i> ' . $l;
            }
            $data .= '</span>
                                        <span class="review">';
            if ($r->rating) {
                if ($rating_c > 0) {
                    $cc = 0;
                    $bal = 5 - $res;
                    for ($i = 0; $i < $res; $i++) {
                        ++$cc;
                        $data .= '<i class="fa-solid fa-star" onclick="starRating(' . $r->id . ',' . $cc . ')"></i>';
                    }
                    for ($i = 0; $i < $bal; $i++) {
                        ++$cc;
                        $data .= '<i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',' . $cc . ')"></i>';
                    }
                    $data .= '<span>' . $ratings . '</span>';
                } else {
                    $data .= '
                                            <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',1)"></i>
                                            <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',1)"></i>
                                            <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',1)"></i>
                                            <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',1)"></i>
                                            <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',1)"></i>
                                            <span>' . $ratings . '</span>
                                            ';
                }
            }
            $data .= ' </span>
                                    </div>';
            if ($r->check_btn) {
                $data .= '<span class="review-title">
                                        Give Score out of 10
                                    </span>
                                    <div class="review-status">
                                        <span class="review-awart"><img
                                                src="' . url('assets/images/rozna-space-page-six/start.svg') . '"
                                                alt=""></span>
                                        <i class="fa-solid fa-plus squer-shap" onclick="checkNumber(' . $r->id . ', 1)"></i>
                                        <span id="review_number-' . $r->id . '">' . $checks . '</span>
                                        <i class="fa-solid fa-minus squer-shap" onclick="checkNumber(' . $r->id . ', 0)"></i>
                                        <span>' . $checks_all . '</span>
                                    </div>';
            }
            if ($r->comment) {
                $com = DB::table('post_comment')
                    ->leftJoin('hub_users', 'hub_users.id', 'post_comment.uid')
                    ->where('post_comment.post_id', $r->id)
                    ->select('hub_users.name', 'hub_users.profile', 'post_comment.*')
                    ->get();

                $data .= '<div class="post-comments" id="myDiv">';
                foreach ($com as $c) {
                    $cuname = ($s->username == 1) ? $c->name : 'Anonymous';
                    $cc = ($c->profile) ? '<img class="circle-img" src="' . asset($c->profile) . '" width="30" height="30"> ' : '<span class="user-images">' . $this->getFirstLatter($cuname) . '</span>';
                    //$cc = ($c->profile) ? asset($c->profile) : 'https://roznahub.com/images/profile/download.png';
                    $comment = "'" . $c->comment . "'";
                    if ($c->uid == $uid) {
                        $data .= '<div class="user-person-two">
                        <span class="chatting-header">
                        ' . $c->name . '
                    </span>
                    <span class="user-last-online"> &nbsp; ' . $this->timeAgo($c->created_at) . '</span>
                    </div>
                    <div class="user-person-two">
                        <span class="usertwo-chat-content">' . $c->comment . '</span>
                        <span class="usertwo-images">
                        <img style="cursor:pointer" class="comment_edit_delete_button" src="' . url('assets/images/rozna-space-page-six/three-dot.svg') . '"
                                alt="" onclick="comDelOption(' . $c->id . ')">
                                <div id="comment_del-' . $c->id . '" class="comment-edit-delete-content">
                                <a href="#!" onclick="edit_comment(' . $c->id . ', ' . $comment . ')"><svg class="svg-inline--fa fa-pencil" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="pencil" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M410.3 231l11.3-11.3-33.9-33.9-62.1-62.1L291.7 89.8l-11.3 11.3-22.6 22.6L58.6 322.9c-10.4 10.4-18 23.3-22.2 37.4L1 480.7c-2.5 8.4-.2 17.5 6.1 23.7s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L387.7 253.7 410.3 231zM160 399.4l-9.1 22.7c-4 3.1-8.5 5.4-13.3 6.9L59.4 452l23-78.1c1.4-4.9 3.8-9.4 6.9-13.3l22.7-9.1v32c0 8.8 7.2 16 16 16h32zM362.7 18.7L348.3 33.2 325.7 55.8 314.3 67.1l33.9 33.9 62.1 62.1 33.9 33.9 11.3-11.3 22.6-22.6 14.5-14.5c25-25 25-65.5 0-90.5L453.3 18.7c-25-25-65.5-25-90.5 0zm-47.4 168l-144 144c-6.2 6.2-16.4 6.2-22.6 0s-6.2-16.4 0-22.6l144-144c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6z"></path></svg><!-- <i class="fa fa-pencil" aria-hidden="true"></i> Font Awesome fontawesome.com --> Edit</a>
                                <a href="#!" onclick="delete_comment(' . $c->id . ')"><svg class="svg-inline--fa fa-trash" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="trash" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z"></path></svg><!-- <i class="fa fa-trash" aria-hidden="true"></i> Font Awesome fontawesome.com --> Delete</a>
                            </div>
                        </span>
                    </div>';
                    } else {
                        $data .= '<span class="chatting-header">
                        ' . $cuname . '
                    </span>
                    <span class="user-last-online">' . $this->timeAgo($c->created_at) . '</span>
                    <div class="user-chatting-person-one">
                    ' . $cc . '
                        <span class="user-chat-content">' . $c->comment . '</span>
                    </div>';
                    }
                }
                $data .= '</div>';

                $data .= '<div class="write-msg-area">
                                        <input type="text" class="write-msg" id="comment_text-' . $r->id . '" placeholder="Type Your message here">
                                        <button class="attachment">
                                            <i class="fa-solid fa-plus"></i>
                                        </button>
                                        <button class="msg-send" onclick="commentSend(' . $r->id . ')"><img
                                                src="' . url('assets/images/rozna-space-page-six/msg-send.svg') . '"
                                                alt=""></button>
                                    </div>';
            }
            $data .= '</div>
                            </div>';
        }

        return $data;
    }

    public function add_like(Request $request)
    {
        $uid = Auth::user()->uid;

        if ($request->type == 1) {
            if ($request->data == 1) {
                $p = new PostLike();
                $p->uid = $uid;
                $p->post_id = $request->id;
                $p->type = $request->type;
                $p->save();
            } else {
                $p = DB::table('post_like')->where('post_id', $request->id)->where('uid', $uid)->where('type', $request->type)->delete();
            }
        } else {
            $d = DB::table('post_like')->where('post_id', $request->id)->where('uid', $uid)->where('type', $request->type)->delete();

            $p = new PostLike();
            $p->uid = $uid;
            $p->post_id = $request->id;
            $p->rating = $request->data;
            $p->type = $request->type;
            $p->save();
        }

        $s = DB::table('users')
        ->update([
            'space_data' => 1
        ]);
    }

    public function add_comment(Request $request)
    {

        $uid = Auth::user()->uid;

        $c = new PostComment();
        $c->comment = $request->data;
        $c->post_id = $request->id;
        $c->uid = $uid;
        $c->save();

        $s = DB::table('users')
            ->update([
                'space_data' => 1
            ]);

        return $c;
    }

    public function del_comment(Request $request)
    {
        $c = PostComment::find($request->id);
        $c->delete();

        $s = DB::table('users')
        ->update([
            'space_data' => 1
        ]);
    }

    public function update_comment(Request $request)
    {
        $c = PostComment::find($request->id);
        $c->comment = $request->data;
        $c->update();

        $s = DB::table('users')
        ->update([
            'space_data' => 1
        ]);
    }

    public function space_clear(Request $request)
    {

        $p = DB::table('space_post')->where('sid', $request->id)->delete();
        $p = DB::table('space_content')->where('sid', $request->id)->delete();
        $s = DB::table('users')
        ->update([
            'space_data' => 1
        ]);
    }

    public function space_report($id)
    {

        $d = DB::table('space_post')
            ->leftJoin('hub_users', 'hub_users.id', 'space_post.uid')
            ->where('space_post.sid', $id)
            ->select('space_post.*', 'hub_users.name')
            ->get();

        $us = array();
        foreach ($d as $r) {
            $pid = $r->id;
            $uid2 = $r->uid;
            if (!array_key_exists($uid2, $us)) {
                $us[$uid2] = array(
                    'uid' => $r->uid,
                    'name' => $r->name,
                    'post' => 0,
                    'type' => 0,
                    'like' => 0,
                    'rating' => 0,
                    'score' => 0,
                    'comment' => 0,
                );
            } else {
                $us[$uid2]['post'] += 1;
            }

            $l = DB::table('post_like')
                ->leftJoin('hub_users', 'hub_users.id', 'post_like.uid')
                ->where('post_like.post_id', $r->id)
                ->select('post_like.*', 'hub_users.name')
                ->get();
            foreach ($l as $p) {
                $uid = $p->uid;
                if (!array_key_exists($uid, $us)) {
                    if ($p->type == 1) {
                        $us[$uid] = array(
                            'uid' => $p->uid,
                            'name' => $p->name,
                            'post' => 0,
                            'type' => $p->type,
                            'like' => 1,
                            'rating' => 0,
                            'score' => 0,
                            'comment' => 0,
                        );
                    } else if ($p->type == 2) {
                        $us[$uid] = array(
                            'uid' => $p->uid,
                            'name' => $p->name,
                            'post' => 0,
                            'type' => $p->type,
                            'like' => 0,
                            'rating' => 1,
                            'score' => 0,
                            'comment' => 0,
                        );
                    } else if ($p->type == 3) {
                        $us[$uid] = array(
                            'uid' => $p->uid,
                            'name' => $p->name,
                            'post' => 0,
                            'type' => $p->type,
                            'rating' => 0,
                            'like' => 0,
                            'score' => 1,
                            'comment' => 0,
                        );
                    }
                } else {
                    if ($p->type == 1) {
                        $us[$uid]['like'] += 1;
                    } else if ($p->type == 2) {
                        $us[$uid]['rating'] += 1;
                    } else if ($p->type == 3) {
                        $us[$uid]['score'] += 1;
                    }
                }
            }

            $l = DB::table('post_comment')
                ->leftJoin('hub_users', 'hub_users.id', 'post_comment.uid')
                ->where('post_comment.post_id', $r->id)
                ->select('post_comment.*', 'hub_users.name')
                ->get();
            foreach ($l as $p) {
                $uid1 = $p->uid;
                if (!array_key_exists($uid1, $us)) {
                    $us[$uid1] = array(
                        'uid' => $p->uid,
                        'name' => $p->name,
                        'post' => 0,
                        'type' => 0,
                        'like' => 0,
                        'rating' => 0,
                        'score' => 0,
                        'comment' => 1,
                    );
                } else {
                    $us[$uid1]['comment'] += 1;
                }
            }
        }

        return view('student.space_report', compact('us'));
    }

    public function space_score_add(Request $request)
    {
        $uid = Auth::user()->uid;
        $c = DB::table('space_score')
            ->where('uid', $request->uid)
            ->where('sid', $request->sid)
            ->where('thr_id', $uid)
            ->first();

        if ($c == null) {
            $s = new SpaceScore();
            $s->uid = $request->uid;
            $s->post = $request->post;
            $s->likes = $request->like;
            $s->rating = $request->rating;
            $s->score = $request->score;
            $s->comment = $request->comment;
            $s->mark = $request->mark;
            $s->sid = $request->sid;
            $s->thr_id = $uid;
            $s->save();
        } else {
            $s = SpaceScore::find($c->id);
            $s->mark = $request->mark;
            $s->update();
        }
    }

    public function content_space_view($id)
    {

        $data = Space::where('skey',$id)->first();
        $sid = $data->id;
        $owner = HubUser::find($data->thr_id);
        return view('student.spacec', compact('data', 'owner', 'sid'));
        return view('student.space_content', compact('data', 'owner', 'sid'));
    }

    public function space_content(Request $request)
    {
        //return $request;
        if ($request->type == null) {
            return back();
        }



        $uid = Auth::user()->uid;

        $quiz = array();
        if ($request->type == 4) {

            $anwser_text = '';

            $quiz = array(
                'question' => $request->question,
                'quiz_time' => $request->quiz_time,
                'option_a' => $request->option_a,
                'option_b' => $request->option_b,
                'option_c' => $request->option_c,
                'option_d' => $request->option_d,
            );
        }

        if ($request->type == 5) {

            $anwser_text = '';
            if ($request->checkboxGroup == 1) {
                $anwser_text = $request->option_a;
            }
            if ($request->checkboxGroup == 2) {
                $anwser_text = $request->option_b;
            }
            if ($request->checkboxGroup == 3) {
                $anwser_text = $request->option_c;
            }
            if ($request->checkboxGroup == 4) {
                $anwser_text = $request->option_d;
            }

            if ($request->quiz_type == 2) {
                $anwser_text = $request->quiz_fill_ans;
            }

            $quiz = array(
                'question' => $request->quiz_question,
                'quiz_type' => $request->quiz_type,
                'quiz_time' => $request->quiz_time,
                'anwser' => $request->checkboxGroup,
                'option_a' => $request->quiz_option_a,
                'option_b' => $request->quiz_option_b,
                'option_c' => $request->quiz_option_c,
                'option_d' => $request->quiz_option_d,
                'anwser_text' => $anwser_text,
            );
        }

        //return $quiz;

        $s = new SpaceContent();
        $s->description = $request->desc;
        $s->type = $request->type;
        $s->content = $request->content;
        $s->sid = $request->sid;
        $s->uid = $uid;
        $s->quiz = json_encode($quiz);
        $s->save();

        $u = User::find(Auth::id());
        $u->space_data = 0;
        $u->update();

        return back();
    }

    public function load_post_content(Request $request)
    {
        $uid = Auth::user()->uid;
        $u = User::find(Auth::id());
        $u->space_data = 0;
        $u->update();
        $con = DB::table('space_content')
            ->leftJoin('hub_users', 'hub_users.id', '=', 'space_content.uid')
            ->leftJoin('hub_space', 'hub_space.id', '=', 'space_content.sid')
            ->where('sid', $request->id)
            ->select('space_content.*', 'hub_users.name', 'hub_users.profile', 'hub_space.like_btn', 'hub_space.comment', 'hub_space.rating', 'hub_space.check_btn', 'hub_space.check_value', 'hub_space.thr_id')
            ->orderBy('id', 'asc')
            ->get();
        $s = Space::find($request->id);
        $data = '';
        foreach ($con as $c) {
            $content = '';
            $uname = ($s->username == 1) ? $c->name : 'Anonymous';
            $ppp = ($c->profile) ? '<img class="circle-img" src="' . asset($c->profile) . '" width="30" height="30"> ' : '<span>' . $this->getFirstLatter($uname) . '</span>';

            if ($c->type == 1) {
                $content = '<img src="' . $c->content . '" alt="" >';
            }

            if ($c->type == 2) {
                $content = '<iframe width="100%" height="450px" src="https://www.youtube.com/embed/' . $c->content . '" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen=""></iframe>';
            }

            if ($c->type == 3) {
                $content = '<img class="ppt_btn" src="https://freepowerpointtemplates.com/wp-content/uploads/PowerPoint-Logo-Cover-FreePowerPointTemplates-580x320.png" alt="Content" data-bs-toggle="modal" data-bs-target="#ppt_modal" data-id="' . $c->content . '">';
            }



            if ($c->type < 4) {

                $data .= '<div class="content-guestlisten-song-area">
                        <div class="listen-song-content">
                            <div class="hero-listen-content-header">
                                <div class="lishen-song-header">
                                ' . $ppp . '
                                    <span>' . $uname . '</span>
                                    <span>' . $this->timeAgo($c->created_at) . '</span>
                                </div>';
                if ($uid == $c->uid && $uid > 0) {
                    $data .= '<button class="hero-listen-content-btn" id="btnGroupDrop' . $c->id . '" data-bs-toggle="dropdown">
                                    <img src="' . url('assets/images/content-guest/three-dot.svg') . '" alt="">
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $c->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                        <a class="dropdown-item con_ed" data-bs-toggle="modal" data-bs-target="#content_edit_modal" data-type="' . $c->type . '" data-con="' . $c->content . '" data-id="' . $c->id . '" data-desc="' . $c->description . '" href="#"><i class="fa-solid fa-pen-to-square"></i>
                                            Edit</a>
                                        <a class="dropdown-item post_del" onClick="contentDel(' . $c->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                            Delete</a>
                                    </div>';
                }
                $data .= '</div>
                            <span class="song-description-title">
                                Description
                            </span> <br>
                            <span class="song-description">
                                ' . $c->description . '
                            </span>
                            <div class="song-images">
                                ' . $content . '
                            </div>
                        </div>
                    </div>';
                if ($s->post == 1) {
                    $data .= '<div class="col-12 mb-3">
                        <div class="row mt-3 ml-0 justify-content-center">
                            <div class="card text-center" onclick="newpost(' . $c->id . ')" style="cursor: pointer; padding: 5px 0; width: 200px;">
                                <i class="fa-solid fa-circle-plus"></i>
                                Contribute
                            </div>
                        </div>
                    </div>
                    ';
                }
            } else {

                if ($c->type == 4) {


                    $quiz = json_decode($c->quiz);

                    if ($uid == $c->uid && $uid > 0) {

                        $qq = DB::table('space_polls')
                            ->leftJoin('hub_users', 'hub_users.id', '=', 'space_polls.uid')
                            ->where('space_polls.cid', $c->id)
                            ->select('space_polls.*', 'hub_users.name')
                            ->get();
                        $poll1 = 0;
                        $poll2 = 0;
                        $poll3 = 0;
                        $poll4 = 0;

                        $per1 = 0;
                        $per2 = 0;
                        $per3 = 0;
                        $per4 = 0;

                        foreach ($qq as $q) {

                            if ($q->answer == 1) {
                                ++$poll1;
                            }

                            if ($q->answer == 2) {
                                ++$poll2;
                            }

                            if ($q->answer == 3) {
                                ++$poll3;
                            }

                            if ($q->answer == 4) {
                                ++$poll4;
                            }
                        }

                        if ($poll1 > 0) {
                            $per1 = ($poll1 / count(collect($qq))) * 100;
                            $per1 = round($per1,1);
                        }
                        if ($poll2 > 0) {
                            $per2 = ($poll2 / count(collect($qq))) * 100;
                            $per2 = round($per2,1);
                        }
                        if ($poll3 > 0) {
                            $per3 = ($poll3 / count(collect($qq))) * 100;
                            $per3 = round($per3,1);
                        }
                        if ($poll4 > 0) {
                            $per4 = ($poll4 / count(collect($qq))) * 100;
                            $per4 = round($per4,1);
                        }

                        $data .= '<div class="content-guestlisten-song-area">
                        <div class="listen-song-content">
                            <div class="hero-listen-content-header">
                                <div class="user-respons-and-question">
                                    <button class="user_poll" data-bs-toggle="collapse" data-bs-target="#collapseExample1' . $c->id . '">User Responses</button>
                                    <button class="user_poll" data-bs-toggle="collapse" data-bs-target="#collapseExample2' . $c->id . '">Poll</button>
                                    <button class="user_poll" data-bs-toggle="collapse" data-bs-target="#collapseExample3' . $c->id . '">Poll Summary</button>
                                </div>
                                <button class="hero-listen-content-btn" id="btnGroupDrop' . $c->id . '" data-bs-toggle="dropdown">
                                    <img src="' . url('assets/images/content-guest/three-dot.svg') . '" alt="">
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $c->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">

                                        <a class="dropdown-item post_del" onClick="contentDel(' . $c->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                            Delete</a>
                                    </div>
                            </div>
                            <div class="collapse" id="collapseExample1' . $c->id . '">
                            <span class="people-participant">
                                <img src="' . url('assets/images/content-guest/people.svg') . '" alt="people">
                                ' . count(collect($qq)) . ' Participants
                            </span>
                            <!-- respons rate table start -->
                            <div class="respons-table-head">
                                <div class="respons-table-columns">
                                    <span>Name</span>
                                </div>
                                <div class="respons-table-columns">
                                    <span>Response</span>
                                </div>

                            </div>';
                        foreach ($qq as $ans) {
                            $pass = ($ans->uid == 1) ? '<span class="like-progress"></span>
                                        <span class="like-icon"><svg class="svg-inline--fa fa-thumbs-up white-color" aria-hidden="true" focusable="false" data-prefix="far" data-icon="thumbs-up" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M323.8 34.8c-38.2-10.9-78.1 11.2-89 49.4l-5.7 20c-3.7 13-10.4 25-19.5 35l-51.3 56.4c-8.9 9.8-8.2 25 1.6 33.9s25 8.2 33.9-1.6l51.3-56.4c14.1-15.5 24.4-34 30.1-54.1l5.7-20c3.6-12.7 16.9-20.1 29.7-16.5s20.1 16.9 16.5 29.7l-5.7 20c-5.7 19.9-14.7 38.7-26.6 55.5c-5.2 7.3-5.8 16.9-1.7 24.9s12.3 13 21.3 13L448 224c8.8 0 16 7.2 16 16c0 6.8-4.3 12.7-10.4 15c-7.4 2.8-13 9-14.9 16.7s.1 15.8 5.3 21.7c2.5 2.8 4 6.5 4 10.6c0 7.8-5.6 14.3-13 15.7c-8.2 1.6-15.1 7.3-18 15.1s-1.6 16.7 3.6 23.3c2.1 2.7 3.4 6.1 3.4 9.9c0 6.7-4.2 12.6-10.2 14.9c-11.5 4.5-17.7 16.9-14.4 28.8c.4 1.3 .6 2.8 .6 4.3c0 8.8-7.2 16-16 16H286.5c-12.6 0-25-3.7-35.5-10.7l-61.7-41.1c-11-7.4-25.9-4.4-33.3 6.7s-4.4 25.9 6.7 33.3l61.7 41.1c18.4 12.3 40 18.8 62.1 18.8H384c34.7 0 62.9-27.6 64-62c14.6-11.7 24-29.7 24-50c0-4.5-.5-8.8-1.3-13c15.4-11.7 25.3-30.2 25.3-51c0-6.5-1-12.8-2.8-18.7C504.8 273.7 512 257.7 512 240c0-35.3-28.6-64-64-64l-92.3 0c4.7-10.4 8.7-21.2 11.8-32.2l5.7-20c10.9-38.2-11.2-78.1-49.4-89zM32 192c-17.7 0-32 14.3-32 32V448c0 17.7 14.3 32 32 32H96c17.7 0 32-14.3 32-32V224c0-17.7-14.3-32-32-32H32z"></path></svg><!-- <i class="fa-regular fa-thumbs-up white-color"></i> Font Awesome fontawesome.com --></span>' : '<span class="like-dislik-progress"></span>
                                        <span class="dislik-icon"><svg class="svg-inline--fa fa-thumbs-down white-color" aria-hidden="true" focusable="false" data-prefix="far" data-icon="thumbs-down" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M323.8 477.2c-38.2 10.9-78.1-11.2-89-49.4l-5.7-20c-3.7-13-10.4-25-19.5-35l-51.3-56.4c-8.9-9.8-8.2-25 1.6-33.9s25-8.2 33.9 1.6l51.3 56.4c14.1 15.5 24.4 34 30.1 54.1l5.7 20c3.6 12.7 16.9 20.1 29.7 16.5s20.1-16.9 16.5-29.7l-5.7-20c-5.7-19.9-14.7-38.7-26.6-55.5c-5.2-7.3-5.8-16.9-1.7-24.9s12.3-13 21.3-13L448 288c8.8 0 16-7.2 16-16c0-6.8-4.3-12.7-10.4-15c-7.4-2.8-13-9-14.9-16.7s.1-15.8 5.3-21.7c2.5-2.8 4-6.5 4-10.6c0-7.8-5.6-14.3-13-15.7c-8.2-1.6-15.1-7.3-18-15.2s-1.6-16.7 3.6-23.3c2.1-2.7 3.4-6.1 3.4-9.9c0-6.7-4.2-12.6-10.2-14.9c-11.5-4.5-17.7-16.9-14.4-28.8c.4-1.3 .6-2.8 .6-4.3c0-8.8-7.2-16-16-16H286.5c-12.6 0-25 3.7-35.5 10.7l-61.7 41.1c-11 7.4-25.9 4.4-33.3-6.7s-4.4-25.9 6.7-33.3l61.7-41.1c18.4-12.3 40-18.8 62.1-18.8H384c34.7 0 62.9 27.6 64 62c14.6 11.7 24 29.7 24 50c0 4.5-.5 8.8-1.3 13c15.4 11.7 25.3 30.2 25.3 51c0 6.5-1 12.8-2.8 18.7C504.8 238.3 512 254.3 512 272c0 35.3-28.6 64-64 64l-92.3 0c4.7 10.4 8.7 21.2 11.8 32.2l5.7 20c10.9 38.2-11.2 78.1-49.4 89zM32 384c-17.7 0-32-14.3-32-32V128c0-17.7 14.3-32 32-32H96c17.7 0 32 14.3 32 32V352c0 17.7-14.3 32-32 32H32z"></path></svg><!-- <i class="fa-regular fa-thumbs-down white-color"></i> Font Awesome fontawesome.com --></span>';

                            $res = '';
                            if ($ans->answer == 1) {
                                $res = 'A';
                            }
                            if ($ans->answer == 2) {
                                $res = 'B';
                            }
                            if ($ans->answer == 3) {
                                $res = 'C';
                            }
                            if ($ans->answer == 4) {
                                $res = 'D';
                            }

                            $data .= '<div class="respons-table-data">
                                        <div class="respons-table-data-columns">
                                            <span>' . $ans->name . '</span>
                                        </div>
                                        <div class="respons-table-data-columns like-dislike-progress-section">
                            <span class="like-progress"></span>
                            <span class="like-icon"><svg class="svg-inline--fa fa-thumbs-up white-color" aria-hidden="true" focusable="false" data-prefix="far" data-icon="thumbs-up" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M323.8 34.8c-38.2-10.9-78.1 11.2-89 49.4l-5.7 20c-3.7 13-10.4 25-19.5 35l-51.3 56.4c-8.9 9.8-8.2 25 1.6 33.9s25 8.2 33.9-1.6l51.3-56.4c14.1-15.5 24.4-34 30.1-54.1l5.7-20c3.6-12.7 16.9-20.1 29.7-16.5s20.1 16.9 16.5 29.7l-5.7 20c-5.7 19.9-14.7 38.7-26.6 55.5c-5.2 7.3-5.8 16.9-1.7 24.9s12.3 13 21.3 13L448 224c8.8 0 16 7.2 16 16c0 6.8-4.3 12.7-10.4 15c-7.4 2.8-13 9-14.9 16.7s.1 15.8 5.3 21.7c2.5 2.8 4 6.5 4 10.6c0 7.8-5.6 14.3-13 15.7c-8.2 1.6-15.1 7.3-18 15.1s-1.6 16.7 3.6 23.3c2.1 2.7 3.4 6.1 3.4 9.9c0 6.7-4.2 12.6-10.2 14.9c-11.5 4.5-17.7 16.9-14.4 28.8c.4 1.3 .6 2.8 .6 4.3c0 8.8-7.2 16-16 16H286.5c-12.6 0-25-3.7-35.5-10.7l-61.7-41.1c-11-7.4-25.9-4.4-33.3 6.7s-4.4 25.9 6.7 33.3l61.7 41.1c18.4 12.3 40 18.8 62.1 18.8H384c34.7 0 62.9-27.6 64-62c14.6-11.7 24-29.7 24-50c0-4.5-.5-8.8-1.3-13c15.4-11.7 25.3-30.2 25.3-51c0-6.5-1-12.8-2.8-18.7C504.8 273.7 512 257.7 512 240c0-35.3-28.6-64-64-64l-92.3 0c4.7-10.4 8.7-21.2 11.8-32.2l5.7-20c10.9-38.2-11.2-78.1-49.4-89zM32 192c-17.7 0-32 14.3-32 32V448c0 17.7 14.3 32 32 32H96c17.7 0 32-14.3 32-32V224c0-17.7-14.3-32-32-32H32z"></path></svg><!-- <i class="fa-regular fa-thumbs-up white-color"></i> Font Awesome fontawesome.com --></span>
                        </div>

                                    </div>';
                        }

                        $data .= '</div>';


                        $data .= '<div class="question-and-answer collapse" id="collapseExample2' . $c->id . '">
                        <div class="question">
                            <span class="qus_qus" data-id="' . $c->id . '" contenteditable>' . $quiz->question . '</span>
                        </div>
                        <label for="check-b" style="width: 100%;">
                        <div class="answer-b ans-hover">
                            <div class="ans-main-content">
                                <span class="right-answer option-one">a</span>
                                <span class="ans-content-a ops-a" data-id="' . $c->id . '" contenteditable>' . $quiz->option_a . '</span>
                            </div>

                        </div>
                        </label>
                        <label for="check-b" style="width: 100%;">
                        <div class="answer-b ans-hover">
                            <div class="ans-main-content">
                                <span class="right-answer option-two">b</span>
                                <span class="ans-content-a ops-b" data-id="' . $c->id . '" contenteditable>' . $quiz->option_b . '</span>
                            </div>

                        </div>
                         </label>';
                        if ($quiz->option_c) {
                            $data .= '<label for="check-c" style="width: 100%;">
                                <div class="answer-c ans-hover">
                                    <div class="ans-main-content">
                                        <span class="right-answer option-three">c</span>
                                        <span class="ans-content-a ops-c" data-id="' . $c->id . '" contenteditable>' . $quiz->option_c . '</span>
                                    </div>

                                </div>
                                </label>';
                        }
                        if ($quiz->option_d) {
                            $data .= '<label for="check-d" style="width: 100%;">
                                <div class="answer-d ans-hover">
                                    <div class="ans-main-content">
                                        <span class="right-answer option-four">d</span>
                                        <span class="ans-content-a ops-d" data-id="' . $c->id . '" contenteditable>' . $quiz->option_d . '</span>
                                    </div>

                                </div>
                                </label>';
                        }
                        $data .= '</div>';


                        $data .= '<div class="collapse" id="collapseExample3' . $c->id . '">
                        <div class="poll-summery">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                        <div class="poll-for-like" style="height: ' . $per1 . '%">
                                            <div class="poll-dislikecontent-area">
                                                <span class="poll-percentage">' . $per1 . '%</span>
                                                <span class="poll-content">A</span>
                                            </div>
                                        </div>
                                        <div class="poll-for-dislike" style="height: ' . $per2 . '%">
                                            <div class="poll-dislikecontent-area">
                                                <span class="poll-percentage">' . $per2 . '%</span>
                                                <span class="poll-content">B</span>
                                            </div>
                                        </div>';
                        if ($quiz->option_c) {
                            $data .= '<div class="poll-for-like2" style="height: ' . $per3 . '%">
                                            <div class="poll-dislikecontent-area">
                                                <span class="poll-percentage">' . $per3 . '%</span>
                                                <span class="poll-content">C</span>
                                            </div>
                                        </div>';
                        }
                        if ($quiz->option_d) {
                            $data .= '<div class="poll-for-dislike2" style="height: ' . $per4 . '%">
                                            <div class="poll-dislikecontent-area">
                                                <span class="poll-percentage">' . $per4 . '%</span>
                                                <span class="poll-content">D</span>
                                            </div>
                                        </div>';
                        }

                        $data .= '</div>
                        <div style="height: 200px"></div>
                        </div></div></div>';
                    } else {
                        $qq = DB::table('space_polls')
                            ->where('uid', $uid)
                            ->where('cid', $c->id)->first();
                        $qqs = ($qq == null) ? 'Start Your Quiz' : 'Quiz Submited';
                        $has = ($qq == null) ? 0 : 1;

                        $ans1 = 'hidden';
                        $ans2 = 'hidden';
                        $ans3 = 'hidden';
                        $ans4 = 'hidden';
                        $ans11 = '';
                        $ans22 = '';
                        $ans33 = '';
                        $ans44 = '';
                        $answer_hover = 'answer-hover';
                        $isHas = 0;

                        if($qq != null){
                            $isHas = 1;
                            $answer_hover = '';
                        }


                        if ($qq != null) {
                            $ans1 = ($qq->answer == 1) ? 'visible' : 'hidden';
                            $ans2 = ($qq->answer == 2) ? 'visible' : 'hidden';
                            $ans3 = ($qq->answer == 3) ? 'visible' : 'hidden';
                            $ans4 = ($qq->answer == 4) ? 'visible' : 'hidden';

                            $ans11 = ($qq->answer == 1) ? 'sel_ans' : '';
                            $ans22 = ($qq->answer == 2) ? 'sel_ans' : '';
                            $ans33 = ($qq->answer == 3) ? 'sel_ans' : '';
                            $ans44 = ($qq->answer == 4) ? 'sel_ans' : '';
                        }
                        $data .= '<div class="content-guestlisten-song-area">
                                <div class="listen-song-content">
                        <div class="hero-listen-content-header">
                            <div class="quiz-select-area">
                                <div class="quiz-main-area">
                                    Poll
                                </div>
                            </div>
                        </div>
                        <span class="question">
                        ' . $quiz->question . '
                        </span>
                        <ul class="answer-list">
                                <li class="answer op1 ' . $ans11 . ' '.$answer_hover.'" onclick="pollOptionsel(' . $c->id . ', 1, '.$isHas.')">
                                    <span>
                                        <span class="right-answer option-one">a</span>' . $quiz->option_a . '</span>
                                        <span  style="visibility: ' . $ans1 . '" class="answer-checkmark ans1"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </li>
                                <li class="answer op2 ' . $ans22 . ' '.$answer_hover.'" onclick="pollOptionsel(' . $c->id . ', 2, '.$isHas.')">
                                    <span>
                                        <span class="right-answer option-two">b</span>' . $quiz->option_b . '</span>
                                        <span  style="visibility: ' . $ans2 . '" class="answer-checkmark ans2"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </li>';
                        if ($quiz->option_c) {
                            $data .= '<li class="answer op3 ' . $ans33 . ' '.$answer_hover.'" onclick="pollOptionsel(' . $c->id . ', 3, '.$isHas.')">
                                    <span>
                                        <span class="right-answer option-three">c</span>' . $quiz->option_c . '</span>
                                        <span  style="visibility: ' . $ans3 . '" class="answer-checkmark ans3"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </li>';
                        }
                        if ($quiz->option_d) {
                            $data .= '<li class="answer op4 ' . $ans44 . ' '.$answer_hover.'" onclick="pollOptionsel(' . $c->id . ', 4, '.$isHas.')">
                                    <span>
                                        <span class="right-answer option-four">d</span>' . $quiz->option_d . '</span>
                                        <span  style="visibility: ' . $ans4 . '" class="answer-checkmark ans4"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </li>';
                        }
                        $data .= '</ul>
                        </div>
                        </div>';
                    }
                }

                if ($c->type == 5) {
                    $quiz = json_decode($c->quiz);

                    if ($uid == $c->uid) {

                        $qq = DB::table('space_quizzes')
                            ->leftJoin('hub_users', 'hub_users.id', '=', 'space_quizzes.uid')
                            ->where('space_quizzes.cid', $c->id)
                            ->select('space_quizzes.*', 'hub_users.name')
                            ->get();

                        $poll1 = 0;
                        $poll2 = 0;
                        $poll3 = 0;
                        $poll4 = 0;

                        $per1 = 0;
                        $per2 = 0;
                        $per3 = 0;
                        $per4 = 0;

                        foreach ($qq as $q) {

                            if ($q->answer == 1) {
                                ++$poll1;
                            }

                            if ($q->answer == 2) {
                                ++$poll2;
                            }

                            if ($q->answer == 3) {
                                ++$poll3;
                            }

                            if ($q->answer == 4) {
                                ++$poll4;
                            }
                        }

                        if ($poll1 > 0) {
                            $per1 = ($poll1 / count(collect($qq))) * 100;
                            $per1 = round($per1,1);
                        }
                        if ($poll2 > 0) {
                            $per2 = ($poll2 / count(collect($qq))) * 100;
                            $per2 = round($per2,1);
                        }
                        if ($poll3 > 0) {
                            $per3 = ($poll3 / count(collect($qq))) * 100;
                            $per3 = round($per3,1);
                        }
                        if ($poll4 > 0) {
                            $per4 = ($poll4 / count(collect($qq))) * 100;
                            $per4 = round($per4,1);
                        }

                        $data .= '<div class="content-guestlisten-song-area">
                        <div class="listen-song-content">
                            <div class="hero-listen-content-header">
                                <div class="user-respons-and-question">
                                    <button class="user_poll" data-bs-toggle="collapse" data-bs-target="#collapseExample1' . $c->id . '">User Responses</button>
                                    <button class="user_poll" data-bs-toggle="collapse" data-bs-target="#collapseExample2' . $c->id . '">Question</button>';
                        if ($quiz->quiz_type == 1) {
                            $data .= '<button class="user_poll" data-bs-toggle="collapse" data-bs-target="#collapseExample3' . $c->id . '">Question Summary</button>';
                        }
                        $data .= '</div>
                                    <button class="hero-listen-content-btn" id="btnGroupDrop' . $c->id . '" data-bs-toggle="dropdown">
                                    <img src="' . url('assets/images/content-guest/three-dot.svg') . '" alt="">
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $c->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">

                                        <a class="dropdown-item post_del" onClick="contentDel(' . $c->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                            Delete</a>
                                    </div>
                            </div>
                            <div class="collapse" id="collapseExample1' . $c->id . '">
                            <span class="people-participant">
                                <img src="' . url('assets/images/content-guest/people.svg') . '" alt="people">
                                ' . count(collect($qq)) . ' Participants
                            </span>
                            <!-- respons rate table start -->
                            <div class="respons-table-head">
                                <div class="respons-table-columns">
                                    <span>Name</span>
                                </div>
                                <div class="respons-table-columns">
                                    <span>Response</span>
                                </div>
                                <div class="respons-table-columns">
                                    <span>Score</span>
                                </div>
                            </div>';
                        foreach ($qq as $ans) {
                            $pass = ($ans->pass == 1) ? '<div class="respons-table-data-columns like-dislike-progress-section">
                            <span class="like-progress"></span>
                            <span class="like-icon"><svg class="svg-inline--fa fa-thumbs-up white-color" aria-hidden="true" focusable="false" data-prefix="far" data-icon="thumbs-up" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M323.8 34.8c-38.2-10.9-78.1 11.2-89 49.4l-5.7 20c-3.7 13-10.4 25-19.5 35l-51.3 56.4c-8.9 9.8-8.2 25 1.6 33.9s25 8.2 33.9-1.6l51.3-56.4c14.1-15.5 24.4-34 30.1-54.1l5.7-20c3.6-12.7 16.9-20.1 29.7-16.5s20.1 16.9 16.5 29.7l-5.7 20c-5.7 19.9-14.7 38.7-26.6 55.5c-5.2 7.3-5.8 16.9-1.7 24.9s12.3 13 21.3 13L448 224c8.8 0 16 7.2 16 16c0 6.8-4.3 12.7-10.4 15c-7.4 2.8-13 9-14.9 16.7s.1 15.8 5.3 21.7c2.5 2.8 4 6.5 4 10.6c0 7.8-5.6 14.3-13 15.7c-8.2 1.6-15.1 7.3-18 15.1s-1.6 16.7 3.6 23.3c2.1 2.7 3.4 6.1 3.4 9.9c0 6.7-4.2 12.6-10.2 14.9c-11.5 4.5-17.7 16.9-14.4 28.8c.4 1.3 .6 2.8 .6 4.3c0 8.8-7.2 16-16 16H286.5c-12.6 0-25-3.7-35.5-10.7l-61.7-41.1c-11-7.4-25.9-4.4-33.3 6.7s-4.4 25.9 6.7 33.3l61.7 41.1c18.4 12.3 40 18.8 62.1 18.8H384c34.7 0 62.9-27.6 64-62c14.6-11.7 24-29.7 24-50c0-4.5-.5-8.8-1.3-13c15.4-11.7 25.3-30.2 25.3-51c0-6.5-1-12.8-2.8-18.7C504.8 273.7 512 257.7 512 240c0-35.3-28.6-64-64-64l-92.3 0c4.7-10.4 8.7-21.2 11.8-32.2l5.7-20c10.9-38.2-11.2-78.1-49.4-89zM32 192c-17.7 0-32 14.3-32 32V448c0 17.7 14.3 32 32 32H96c17.7 0 32-14.3 32-32V224c0-17.7-14.3-32-32-32H32z"></path></svg><!-- <i class="fa-regular fa-thumbs-up white-color"></i> Font Awesome fontawesome.com --></span>
                                        </div>' : '<div class="respons-table-data-columns like-dislike-progress-section">
                                        <span class="like-dislik-progress"></span>
                                        <span class="dislik-icon"><svg class="svg-inline--fa fa-thumbs-down white-color" aria-hidden="true" focusable="false" data-prefix="far" data-icon="thumbs-down" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M323.8 477.2c-38.2 10.9-78.1-11.2-89-49.4l-5.7-20c-3.7-13-10.4-25-19.5-35l-51.3-56.4c-8.9-9.8-8.2-25 1.6-33.9s25-8.2 33.9 1.6l51.3 56.4c14.1 15.5 24.4 34 30.1 54.1l5.7 20c3.6 12.7 16.9 20.1 29.7 16.5s20.1-16.9 16.5-29.7l-5.7-20c-5.7-19.9-14.7-38.7-26.6-55.5c-5.2-7.3-5.8-16.9-1.7-24.9s12.3-13 21.3-13L448 288c8.8 0 16-7.2 16-16c0-6.8-4.3-12.7-10.4-15c-7.4-2.8-13-9-14.9-16.7s.1-15.8 5.3-21.7c2.5-2.8 4-6.5 4-10.6c0-7.8-5.6-14.3-13-15.7c-8.2-1.6-15.1-7.3-18-15.2s-1.6-16.7 3.6-23.3c2.1-2.7 3.4-6.1 3.4-9.9c0-6.7-4.2-12.6-10.2-14.9c-11.5-4.5-17.7-16.9-14.4-28.8c.4-1.3 .6-2.8 .6-4.3c0-8.8-7.2-16-16-16H286.5c-12.6 0-25 3.7-35.5 10.7l-61.7 41.1c-11 7.4-25.9 4.4-33.3-6.7s-4.4-25.9 6.7-33.3l61.7-41.1c18.4-12.3 40-18.8 62.1-18.8H384c34.7 0 62.9 27.6 64 62c14.6 11.7 24 29.7 24 50c0 4.5-.5 8.8-1.3 13c15.4 11.7 25.3 30.2 25.3 51c0 6.5-1 12.8-2.8 18.7C504.8 238.3 512 254.3 512 272c0 35.3-28.6 64-64 64l-92.3 0c4.7 10.4 8.7 21.2 11.8 32.2l5.7 20c10.9 38.2-11.2 78.1-49.4 89zM32 384c-17.7 0-32-14.3-32-32V128c0-17.7 14.3-32 32-32H96c17.7 0 32 14.3 32 32V352c0 17.7-14.3 32-32 32H32z"></path></svg><!-- <i class="fa-regular fa-thumbs-down white-color"></i> Font Awesome fontawesome.com --></span>
                                    </div>';

                            $res = '';
                            if ($ans->answer == 1) {
                                $res = 'A';
                            }
                            if ($ans->answer == 2) {
                                $res = 'B';
                            }
                            if ($ans->answer == 3) {
                                $res = 'C';
                            }
                            if ($ans->answer == 4) {
                                $res = 'D';
                            }

                            if ($quiz->quiz_type == 2) {
                                $res = $ans->answer_text;
                            }

                            $data .= '<div class="respons-table-data">
                                        <div class="respons-table-data-columns">
                                            <span>' . $ans->name . '</span>
                                        </div>
                                        <div class="respons-table-data-columns like-dislike-progress-section">
                                            ' . $pass . '
                                        </div>
                                        <div class="respons-table-data-columns">
                                            <span>' . $ans->pass . '</span>
                                        </div>
                                    </div>';
                        }

                        $data .= '</div>';

                        $ck11 = '';
                        $ck22 = '';
                        $ck33 = '';
                        $ck44 = '';
                        if ($quiz->anwser == 1) {

                            $ck11 = 'checked';
                        }
                        if ($quiz->anwser == 2) {

                            $ck22 = 'checked';
                        }
                        if ($quiz->anwser == 3) {

                            $ck33 = 'checked';
                        }
                        if ($quiz->anwser == 4) {

                            $ck44 = 'checked';
                        }

                        $data .= '<div class="question-and-answer collapse" id="collapseExample2' . $c->id . '">
                        <div class="question">
                            <span class="qus_qus" data-id="' . $c->id . '" contenteditable>' . $quiz->question . '</span>
                        </div>';
                        if ($quiz->quiz_type == 2) {
                            $data .= '<label for="check-b" style="width: 100%;">
                            <div class="answer-b ans-hover">
                                <div class="ans-main-content">

                                    <span class="ans-content-a short_quiz_ans" data-id="' . $c->id . '" contenteditable>' . $quiz->anwser_text . '</span>
                                </div>

                            </div>
                        </label>';
                        }
                        if ($quiz->option_a) {
                            $data .= '<label for="check-b" style="width: 100%;">
                            <div class="answer-b ans-hover">
                                <div class="ans-main-content">
                                    <span class="right-answer option-one">a</span>
                                    <span class="ans-content-a ops-a" data-id="' . $c->id . '" contenteditable>' . $quiz->option_a . '</span>
                                </div>
                                <input type="radio" name="checkboxGroup' . $c->id . '" onclick="quizOpsupdate(' . $c->id . ', 1)" value="1" class="ans-check" ' . $ck11 . '>
                            </div>
                        </label>';
                        }
                        if ($quiz->option_b) {
                            $data .= '<label for="check-b" style="width: 100%;">
                            <div class="answer-b ans-hover">
                                <div class="ans-main-content">
                                    <span class="right-answer option-two">b</span>
                                    <span class="ans-content-a ops-b" data-id="' . $c->id . '" contenteditable>' . $quiz->option_b . '</span>
                                </div>
                                <input type="radio" name="checkboxGroup' . $c->id . '" onclick="quizOpsupdate(' . $c->id . ', 2)" value="2" class="ans-check" ' . $ck22 . '>
                            </div>
                         </label>';
                        }
                        if ($quiz->option_c) {
                            $data .= '<label for="check-c" style="width: 100%;">
                                <div class="answer-c ans-hover">
                                    <div class="ans-main-content">
                                        <span class="right-answer option-three">c</span>
                                        <span class="ans-content-a ops-c" data-id="' . $c->id . '" contenteditable>' . $quiz->option_c . '</span>
                                    </div>
                                    <input type="radio" name="checkboxGroup' . $c->id . '" onclick="quizOpsupdate(' . $c->id . ', 3)" value="3" class="ans-check" ' . $ck33 . '>
                                </div>
                                </label>';
                        }
                        if ($quiz->option_d) {
                            $data .= '<label for="check-d" style="width: 100%;">
                                <div class="answer-d ans-hover">
                                    <div class="ans-main-content">
                                        <span class="right-answer option-four">d</span>
                                        <span class="ans-content-a ops-d" data-id="' . $c->id . '" contenteditable>' . $quiz->option_d . '</span>
                                    </div>
                                    <input type="radio" name="checkboxGroup' . $c->id . '" onclick="quizOpsupdate(' . $c->id . ', 4)" value="4" class="ans-check" ' . $ck44 . '>
                                </div>
                                </label>';
                        }
                        $data .= '</div>';


                        $data .= '<div class="collapse" id="collapseExample3' . $c->id . '">
                        <div class="poll-summery">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                        <div class="poll-for-like" style="height: ' . $per1 . '%">
                                            <div class="poll-dislikecontent-area">
                                                <span class="poll-percentage">' . $per1 . '%</span>
                                                <span class="poll-content">A</span>
                                            </div>
                                        </div>
                                        <div class="poll-for-dislike" style="height: ' . $per2 . '%">
                                            <div class="poll-dislikecontent-area">
                                                <span class="poll-percentage">' . $per2 . '%</span>
                                                <span class="poll-content">B</span>
                                            </div>
                                        </div>';
                        if ($quiz->option_c) {
                            $data .= '<div class="poll-for-like2" style="height: ' . $per3 . '%">
                                            <div class="poll-dislikecontent-area">
                                                <span class="poll-percentage">' . $per3 . '%</span>
                                                <span class="poll-content">C</span>
                                            </div>
                                        </div>';
                        }
                        if ($quiz->option_d) {
                            $data .= '<div class="poll-for-dislike2" style="height: ' . $per4 . '%">
                                            <div class="poll-dislikecontent-area">
                                                <span class="poll-percentage">' . $per4 . '%</span>
                                                <span class="poll-content">D</span>
                                            </div>
                                        </div>';
                        }

                        $data .= '</div>
                        <div style="height: 200px"></div>
                        </div></div></div>';
                    } else {

                        $time = $this->calculateTime($quiz->quiz_time);
                        $qq = DB::table('space_quizzes')
                            ->where('uid', $uid)
                            ->where('cid', $c->id)->first();
                        $qqs = ($qq == null) ? 'Start Your Quiz' : 'Quiz Submited';
                        $has = ($qq == null) ? 0 : 1;

                        $ans1 = 'hidden';
                        $ans2 = 'hidden';
                        $ans3 = 'hidden';
                        $ans4 = 'hidden';
                        $ans11 = '';
                        $ans22 = '';
                        $ans33 = '';
                        $ans44 = '';
                        $answer_text = '';
                        $answer_hover = 'answer-hover';
                        $isHas = 0;
                        $disa = '';

                        if($qq != null){
                            $isHas = 1;
                            $disa = 'disabled';
                            $answer_hover = '';
                        }

                        if ($quiz->quiz_type == 1 && $qq != null) {
                            $ans1 = ($qq->answer == 1) ? 'visible' : 'hidden';
                            $ans2 = ($qq->answer == 2) ? 'visible' : 'hidden';
                            $ans3 = ($qq->answer == 3) ? 'visible' : 'hidden';
                            $ans4 = ($qq->answer == 4) ? 'visible' : 'hidden';

                            $ans11 = ($qq->answer == 1) ? 'sel_ans' : '';
                            $ans22 = ($qq->answer == 2) ? 'sel_ans' : '';
                            $ans33 = ($qq->answer == 3) ? 'sel_ans' : '';
                            $ans44 = ($qq->answer == 4) ? 'sel_ans' : '';
                        }

                        if ($quiz->quiz_type == 2 && $qq != null) {
                            $answer_text = ($qq->answer_text) ? $qq->answer_text : '';
                        }

                        $data .= '<div class="content-guestlisten-song-area">
                        <div class="listen-song-content">
                            <div class="hero-listen-content-header">
                                <div class="quiz-area">
                                    <button class="quiz-main-area" onclick="openQuiz(' . $c->id . ', ' . $quiz->quiz_time . ', ' . $has . ')">
                                        <div class="quiz-left-area">
                                            <span>' . $qqs . '</span>
                                        </div>
                                        <div class="quiz-right-area">
                                            <span><i class="fa-regular fa-clock"></i> ' . $time['minutes'] . ' Min ' . $time['seconds'] . ' seconds</span>
                                        </div>
                                    </button>
                                </div>
                                <button class="hero-listen-content-btn">
                                    <img src="assets/images/content-guest/three-dot.svg" alt="">
                                </button>
                            </div>

                        </div>
                    </div>';

                        if ($quiz->quiz_type == 1) {
                            $data .= '<div class="content-guestlisten-song-area" id="startQuizzlist-' . $c->id . '" style="display: none;">
                        <div class="listen-song-content">
                            <div class="hero-listen-content-header">
                                <div class="quiz-select-area">
                                    <div class="quiz-main-area">

                                        <div class="quiz-right-area">
                                            <span><i class="fa-regular fa-clock"></i> <span id="timer"> 0h ' . $time['minutes'] . ' m ' . $time['seconds'] . ' s</span></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span class="question">
                            ' . $quiz->question . '
                            </span>
                            <ul class="answer-list">
                                <li class="answer op1 ' . $ans11 . ' '.$answer_hover.'" onclick="quizOptionsel(' . $c->id . ', 1, '.$isHas.')">
                                    <span>
                                        <span class="right-answer option-one">a</span>' . $quiz->option_a . '</span>
                                        <span  style="visibility: ' . $ans1 . '" class="answer-checkmark ans1"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </li>
                                <li class="answer op2 ' . $ans22 . ' '.$answer_hover.'" onclick="quizOptionsel(' . $c->id . ', 2, '.$isHas.')">
                                    <span>
                                        <span class="right-answer option-two">b</span>' . $quiz->option_b . '</span>
                                        <span  style="visibility: ' . $ans2 . '" class="answer-checkmark ans2"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </li>';
                            if ($quiz->option_c) {
                                $data .= '<li class="answer op3 ' . $ans33 . ' '.$answer_hover.'" onclick="quizOptionsel(' . $c->id . ', 3, '.$isHas.')">
                                    <span>
                                        <span class="right-answer option-three">c</span>' . $quiz->option_c . '</span>
                                        <span  style="visibility: ' . $ans3 . '" class="answer-checkmark ans3"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </li>';
                            }
                            if ($quiz->option_d) {
                                $data .= '<li class="answer op4 ' . $ans44 . ' '.$answer_hover.'" onclick="quizOptionsel(' . $c->id . ', 4, '.$isHas.')">
                                    <span>
                                        <span class="right-answer option-four">d</span>' . $quiz->option_d . '</span>
                                        <span  style="visibility: ' . $ans4 . '" class="answer-checkmark ans4"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </li>';
                            }
                            $data .= '</ul>

                        </div>
                    </div>';
                        }
                        if ($quiz->quiz_type == 2) {
                            $data .= '<div class="content-guestlisten-song-area" id="startQuizzlist-' . $c->id . '" style="display: none;">
                        <div class="listen-song-content">
                            <div class="hero-listen-content-header">
                                <div class="quiz-select-area">
                                    <div class="quiz-main-area">

                                        <div class="quiz-right-area">
                                            <span><i class="fa-regular fa-clock"></i> <span id="timer"> 0h ' . $time['minutes'] . ' m ' . $time['seconds'] . ' s</span></span>
                                        </div>
                                    </div>
                                </div>
                                <button class="quiz-answer-submit" data-id="' . $c->id . '" onclick="shortSub(' . $c->id . ')">
                                Submit
                            </button>
                            </div>
                            <span class="question">
                            ' . $quiz->question . '
                            </span>
                            <span class="ans-to-the-question">
                                <textarea id="quiz_short-' . $c->id . '" data-id="' . $c->id . '" rows="3" placeholder="Write your answer" style="width: 100%" required="required" '.$disa.'>' . $answer_text . '</textarea>
                            </span>
                        </div>
                    </div>';
                        }
                    }
                }
            }



            $p = DB::table('space_post')
                ->leftJoin('hub_users', 'hub_users.id', '=', 'space_post.uid')
                ->leftJoin('hub_space', 'hub_space.id', '=', 'space_post.sid')
                ->where('space_post.cid', $c->id)
                ->select('space_post.*', 'hub_users.name', 'hub_users.profile', 'hub_space.like_btn', 'hub_space.comment', 'hub_space.rating', 'hub_space.check_btn', 'hub_space.check_value', 'hub_space.thr_id')
                ->orderBy('id', 'asc')
                ->get();

            foreach ($p as $r) {
                $cc = DB::table('post_like')->where('post_id', $r->id)->where('uid', $uid)->where('type', 1)->count();
                $like_c = ($cc) ? 'fa-solid' : 'fa-regular';
                $type = ($cc) ? '0' : '1';
                $image = ($r->image) ? '<img class="image" data-img="' . $r->image . '" src="' . asset($r->image) . '" alt="Image" style="width:100%; height:100%; object-fit:cover; border-radius:8px">' : '';
                //$pp = ($r->profile) ? $r->profile : 'https://roznahub.com/images/profile/download.png';
                $uuname = ($s->username == 1) ? $r->name : 'Anonymous';
                $pp = ($r->profile) ? '<img class="circle-img" src="' . asset($c->profile) . '" width="30" height="30"> ' : '<span>' . $this->getFirstLatter($uuname) . '</span>';
                $l = DB::table('post_like')->where('post_id', $r->id)->where('type', 1)->count();
                $like = ($l) ? $l : '';
                $rating_c = DB::table('post_like')->where('post_id', $r->id)->where('uid', $uid)->where('type', 2)->count();
                $rating = DB::table('post_like')->where('post_id', $r->id)->where('type', 2)->count();
                $res = DB::table('post_like')->where('post_id', $r->id)->where('type', 2)->sum('rating');
                if ($rating > 0 && $rating_c > 0) {
                    $res = round($res / $rating, 0);
                    $ratings = ($rating_c) ? '(' . $rating . ')' : '';
                } else {
                    $ratings = '';
                }

                $check_c = DB::table('post_like')->where('post_id', $r->id)->where('uid', $uid)->where('type', 3)->first();
                $check = DB::table('post_like')->where('post_id', $r->id)->where('type', 3)->count();
                $ch = DB::table('post_like')->where('post_id', $r->id)->where('type', 3)->sum('rating');
                if ($check > 0 && $check_c != null) {
                    $ress = round($ch / $check, 0);
                    $checks_all = ($check_c->rating) ? $ress . '/10' : '';
                    $checks = ($check_c->rating) ? $check_c->rating : 0;
                } else {
                    $checks_all = '';
                    $checks = '0';
                }

                $data .= '
                <div class="listen-song-area" id="post_' . $r->id . '" style="background-color: #' . $r->color . ';">
                                    <div class="listen-song-content">
                                    <div class="hero-listen-content-header">
                                        <div class="lishen-song-header">
                                            ' . $pp . '
                                            <span>' . $uuname . '</span>
                                            <span>' . $this->timeAgo($r->create_at) . '</span>
                                        </div>';
                if ($uid == $c->uid || $uid == $r->uid && $uid > 0) {
                    $data .= '<button class="hero-listen-content-btn" id="btnGroupDrop' . $r->id . '" data-bs-toggle="dropdown">
                                            <img src="' . url('assets/images/content-guest/three-dot.svg') . '" alt="">
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $r->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                                <a class="dropdown-item post_ed" data-bs-toggle="modal" data-bs-target="#post_modal" data-id="' . $r->id . '" data-sub="' . $r->subject . '" data-desc="' . $r->description . '" data-img="' . $r->image . '" data-video="' . $r->video . '" href="#"><i class="fa-solid fa-pen-to-square"></i>
                                                    Edit</a>
                                                <a class="dropdown-item post_del" onClick="postDel(' . $r->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                                    Delete</a>
                                                    <div class="dot-layout">
                                                    <span class="color-dot dot0" onClick="changeColor(' . $r->id . ', 1)"></span>
                                                    <span class="color-dot dot1" onClick="changeColor(' . $r->id . ', 2)"></span>
                                                    <span class="color-dot dot2" onClick="changeColor(' . $r->id . ', 3)"></span>
                                                    <span class="color-dot dot3" onClick="changeColor(' . $r->id . ', 4)"></span>
                                                    <span class="color-dot dot4" onClick="changeColor(' . $r->id . ', 5)"></span>
                                                    </div>
                                            </div>';
                }
                $data .= '</div>
                                        <span class="listen-title">' . $r->subject . '</span>
                                        <div class="song-images"  style="width:330px;height:180px;box-sizing:border-box">
                                        ' . $image . '
                                        </div>
                                        <span class="song-description-title">
                                        ' . $r->description . '
                                        </span>
                                        <!--<span class="song-description">

                                        </span>-->
                                        <div class="like-and-review">
                                            <span class="like">';
                if ($r->like_btn) {
                    $data .= '<i class="' . $like_c . ' fa-thumbs-up" data-id="' . $r->id . '" data-type="' . $type . '"></i> ' . $l;
                }
                $data .= '</span>
                                            <span class="review">';
                if ($r->rating) {
                    if ($rating_c > 0) {
                        $cc = 0;
                        $bal = 5 - $res;
                        for ($i = 0; $i < $res; $i++) {
                            ++$cc;
                            $data .= '<i class="fa-solid fa-star" onclick="starRating(' . $r->id . ',' . $cc . ')"></i>';
                        }
                        for ($i = 0; $i < $bal; $i++) {
                            ++$cc;
                            $data .= '<i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',' . $cc . ')"></i>';
                        }
                        $data .= '<span>' . $ratings . '</span>';
                    } else {
                        $data .= '
                                                <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',1)"></i>
                                                <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',1)"></i>
                                                <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',1)"></i>
                                                <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',1)"></i>
                                                <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',1)"></i>
                                                <span>' . $ratings . '</span>
                                                ';
                    }
                }
                $data .= ' </span>
                                        </div>';
                if ($r->check_btn) {
                    $data .= '<span class="review-title">
                                            Give Score out of 10
                                        </span>
                                        <div class="review-status">
                                            <span class="review-awart"><img
                                                    src="' . url('assets/images/rozna-space-page-six/start.svg') . '"
                                                    alt=""></span>
                                            <i class="fa-solid fa-plus squer-shap" onclick="checkNumber(' . $r->id . ', 1)"></i>
                                            <span id="review_number-' . $r->id . '">' . $checks . '</span>
                                            <i class="fa-solid fa-minus squer-shap" onclick="checkNumber(' . $r->id . ', 0)"></i>
                                            <span>' . $checks_all . '</span>
                                        </div>';
                }
                if ($r->comment) {
                    $com = DB::table('post_comment')
                        ->leftJoin('hub_users', 'hub_users.id', 'post_comment.uid')
                        ->where('post_comment.post_id', $r->id)
                        ->select('hub_users.name', 'hub_users.profile', 'post_comment.*')
                        ->get();

                    $data .= '<div class="post-comments" id="myDiv">';
                    foreach ($com as $cm) {
                        $cuname = ($s->username == 1) ? $cm->name : 'Anonymous';
                        $cc = ($cm->profile) ? '<img class="circle-img" src="' . asset($cm->profile) . '" width="30" height="30"> ' : '<span class="user-images">' . $this->getFirstLatter($cuname) . '</span>';

                        $comment = "'" . $cm->comment . "'";
                        if ($cm->uid == $uid) {
                            $data .= '<div class="user-person-two">
                            <span class="chatting-header">
                            ' . $cuname . '
                        </span>
                        <span class="user-last-online"> &nbsp; ' . $this->timeAgo($cm->created_at) . '</span>
                        </div>
                        <div class="user-person-two">
                            <span class="usertwo-chat-content">' . $cm->comment . '</span>
                            <span class="usertwo-images">
                            <img style="cursor:pointer" class="comment_edit_delete_button" src="' . url('assets/images/rozna-space-page-six/three-dot.svg') . '"
                                    alt="" onclick="comDelOption(' . $cm->id . ')">
                                    <div id="comment_del-' . $cm->id . '" class="comment-edit-delete-content">
                                    <a href="#!" onclick="edit_comment(' . $cm->id . ', ' . $comment . ')"><svg class="svg-inline--fa fa-pencil" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="pencil" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M410.3 231l11.3-11.3-33.9-33.9-62.1-62.1L291.7 89.8l-11.3 11.3-22.6 22.6L58.6 322.9c-10.4 10.4-18 23.3-22.2 37.4L1 480.7c-2.5 8.4-.2 17.5 6.1 23.7s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L387.7 253.7 410.3 231zM160 399.4l-9.1 22.7c-4 3.1-8.5 5.4-13.3 6.9L59.4 452l23-78.1c1.4-4.9 3.8-9.4 6.9-13.3l22.7-9.1v32c0 8.8 7.2 16 16 16h32zM362.7 18.7L348.3 33.2 325.7 55.8 314.3 67.1l33.9 33.9 62.1 62.1 33.9 33.9 11.3-11.3 22.6-22.6 14.5-14.5c25-25 25-65.5 0-90.5L453.3 18.7c-25-25-65.5-25-90.5 0zm-47.4 168l-144 144c-6.2 6.2-16.4 6.2-22.6 0s-6.2-16.4 0-22.6l144-144c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6z"></path></svg><!-- <i class="fa fa-pencil" aria-hidden="true"></i> Font Awesome fontawesome.com --> Edit</a>
                                    <a href="#!" onclick="delete_comment(' . $cm->id . ')"><svg class="svg-inline--fa fa-trash" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="trash" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z"></path></svg><!-- <i class="fa fa-trash" aria-hidden="true"></i> Font Awesome fontawesome.com --> Delete</a>
                                </div>
                            </span>
                        </div>';
                        } else {
                            $data .= '<span class="chatting-header">
                            ' . $cuname . '
                        </span>
                        <span class="user-last-online">' . $this->timeAgo($cm->created_at) . '</span>
                        <div class="user-chatting-person-one">

                                ' . $cc . '

                            <span class="user-chat-content">' . $cm->comment . '</span>
                        </div>';
                        }
                    }
                    $data .= '</div>';

                    $data .= '<div class="write-msg-area">
                                            <input type="text" class="write-msg" id="comment_text-' . $r->id . '" placeholder="Type Your message here">
                                            <button class="attachment">
                                                <i class="fa-solid fa-plus"></i>
                                            </button>
                                            <button class="msg-send" onclick="commentSend(' . $r->id . ')"><img
                                                    src="' . url('assets/images/rozna-space-page-six/msg-send.svg') . '"
                                                    alt=""></button>
                                        </div>';
                }
                $data .= '</div>
                                </div>';
            }
        }

        return $data;
    }

    function space_quiz_ans(Request $request)
    {

        $uid = Auth::user()->uid;
        $c = SpaceContent::find($request->id);
        $pass = 0;

        if ($request->type == 2) {

            $s = new SpacePoll();
            $s->uid = $uid;
            $s->cid = $request->id;
            $s->answer = $request->ans;
            $s->save();
        } else {
            $quiz = json_decode($c->quiz);

            if ($quiz->quiz_type == 1) {
                if ($request->ans == $quiz->anwser) {
                    $pass = 1;
                }
            }
            if ($quiz->quiz_type == 2) {
                if ($quiz->anwser_text == $request->text) {
                    $pass = 1;
                }
            }

            $ss = DB::table('space_quizzes')
                ->where('uid', $uid)
                ->where('cid', $request->id)
                ->delete();

            $s = new SpaceQuiz();
            $s->uid = $uid;
            $s->cid = $request->id;
            $s->answer = $request->ans;
            $s->answer_text = $request->text;
            $s->pass = $pass;
            $s->save();
        }

        $ss = DB::table('users')
            ->update([
                'space_data' => 1
            ]);
            return $s;
    }

    function calculateTime($totalSeconds)
    {
        // Calculate minutes
        $minutes = floor($totalSeconds / 60);

        // Calculate remaining seconds
        $seconds = $totalSeconds % 60;

        return array('minutes' => $minutes, 'seconds' => $seconds);
    }

    public function space_join(Request $request)
    {
        $s = Space::find($request->code);

        if ($s == null) {
            return back();
        }
        if ($s->layout == 1) {
            return redirect('/student/wall_space_view/' . $s->id);
        }
        if ($s->layout == 2) {
            return redirect('/student/content_space_view/' . $s->id);
        }
    }

    public function pollQusUpdate(Request $request)
    {

        $s = SpaceContent::find($request->id);
        $q = json_decode($s->quiz);

        if ($s->type == 4) {
            $quiz = array(
                'question' => $request->data,
                'quiz_time' => $q->quiz_time,
                'option_a' => $q->option_a,
                'option_b' => $q->option_b,
                'option_c' => $q->option_c,
                'option_d' => $q->option_d,
            );
        } else {

            $quiz = array(
                'question' => $request->data,
                'quiz_type' => $q->quiz_type,
                'quiz_time' => $q->quiz_time,
                'anwser' => $q->anwser,
                'option_a' => $q->option_a,
                'option_b' => $q->option_b,
                'option_c' => $q->option_c,
                'option_d' => $q->option_d,
                'anwser_text' => $q->anwser_text,
            );
        }

        $s->quiz = json_encode($quiz);
        $s->update();
        return $s;
    }

    public function pollOptionUpdate(Request $request)
    {
        $s = SpaceContent::find($request->id);
        $q = json_decode($s->quiz);

        if ($request->op == 'a') {
            if ($s->type == 4) {
                $quiz = array(
                    'question' => $q->question,
                    'quiz_time' => $q->quiz_time,
                    'option_a' => $request->data,
                    'option_b' => $q->option_b,
                    'option_c' => $q->option_c,
                    'option_d' => $q->option_d,
                );
            } else {
                $quiz = array(
                    'question' => $request->data,
                    'quiz_type' => $q->quiz_type,
                    'quiz_time' => $q->quiz_time,
                    'anwser' => $q->anwser,
                    'option_a' => $request->data,
                    'option_b' => $q->option_b,
                    'option_c' => $q->option_c,
                    'option_d' => $q->option_d,
                    'anwser_text' => $q->anwser_text,
                );
            }
        }

        if ($request->op == 'b') {
            if ($s->type == 4) {
                $quiz = array(
                    'question' => $q->question,
                    'quiz_time' => $q->quiz_time,
                    'option_a' => $q->option_a,
                    'option_b' => $request->data,
                    'option_c' => $q->option_c,
                    'option_d' => $q->option_d,
                );
            } else {
                $quiz = array(
                    'question' => $request->data,
                    'quiz_type' => $q->quiz_type,
                    'quiz_time' => $q->quiz_time,
                    'anwser' => $q->anwser,
                    'option_a' => $q->option_a,
                    'option_b' => $request->data,
                    'option_c' => $q->option_c,
                    'option_d' => $q->option_d,
                    'anwser_text' => $q->anwser_text,
                );
            }
        }

        if ($request->op == 'c') {
            if ($s->type == 4) {
                $quiz = array(
                    'question' => $q->question,
                    'quiz_time' => $q->quiz_time,
                    'option_a' => $q->option_a,
                    'option_b' => $q->option_b,
                    'option_c' => $request->data,
                    'option_d' => $q->option_d,
                );
            } else {
                $quiz = array(
                    'question' => $request->data,
                    'quiz_type' => $q->quiz_type,
                    'quiz_time' => $q->quiz_time,
                    'anwser' => $q->anwser,
                    'option_a' => $q->option_a,
                    'option_b' => $q->option_b,
                    'option_c' => $request->data,
                    'option_d' => $q->option_d,
                    'anwser_text' => $q->anwser_text,
                );
            }
        }

        if ($request->op == 'd') {
            if ($s->type == 4) {
                $quiz = array(
                    'question' => $q->question,
                    'quiz_time' => $q->quiz_time,
                    'option_a' => $q->option_a,
                    'option_b' => $q->option_b,
                    'option_c' => $q->option_c,
                    'option_d' => $request->data,
                );
            } else {
                $quiz = array(
                    'question' => $request->data,
                    'quiz_type' => $q->quiz_type,
                    'quiz_time' => $q->quiz_time,
                    'anwser' => $q->anwser,
                    'option_a' => $q->option_a,
                    'option_b' => $q->option_b,
                    'option_c' => $q->option_c,
                    'option_d' => $request->data,
                    'anwser_text' => $q->anwser_text,
                );
            }
        }

        $s->quiz = json_encode($quiz);
        $s->update();
        return $s;
    }

    public function quizOpsupdate(Request $request){

        $s = SpaceContent::find($request->id);
        $q = json_decode($s->quiz);

        $anwser_text = '';
        if ($request->data == 1) {
            $anwser_text = $q->option_a;
        }
        if ($request->data == 2) {
            $anwser_text = $q->option_b;
        }
        if ($request->data == 3) {
            $anwser_text = $q->option_c;
        }
        if ($request->data == 4) {
            $anwser_text = $q->option_d;
        }

        $quiz = array(
            'question' => $q->question,
            'quiz_type' => $q->quiz_type,
            'quiz_time' => $q->quiz_time,
            'anwser' => $request->data,
            'option_a' => $q->option_a,
            'option_b' => $q->option_b,
            'option_c' => $q->option_c,
            'option_d' => $q->option_d,
            'anwser_text' => $anwser_text,
        );

        $s->quiz = json_encode($quiz);
        $s->update();
        return $s;
    }

    public function quizShortUpdate(Request $request){
        $s = SpaceContent::find($request->id);
        $q = json_decode($s->quiz);

        if ($s->type == 4) {
            $quiz = array(
                'question' => $q->question,
                'quiz_time' => $q->quiz_time,
                'option_a' => $q->option_a,
                'option_b' => $q->option_b,
                'option_c' => $q->option_c,
                'option_d' => $q->option_d,
            );
        } else {

            $quiz = array(
                'question' => $q->question,
                'quiz_type' => $q->quiz_type,
                'quiz_time' => $q->quiz_time,
                'anwser' => $q->anwser,
                'option_a' => $q->option_a,
                'option_b' => $q->option_b,
                'option_c' => $q->option_c,
                'option_d' => $q->option_d,
                'anwser_text' => $request->data,
            );
        }

        $s->quiz = json_encode($quiz);
        $s->update();
        return $s;
    }

    public function getFirstLatter($name)
    {
        return mb_substr($name, 0, 1);
    }
}
