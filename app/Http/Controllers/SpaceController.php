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
use App\Models\SpaceScale;
use App\Models\SpaceScaleData;
use App\Models\SpaceScore;
use App\Models\SpaceUsers;
use App\Models\SpaceWheel;
use App\Models\SpaceWriting;
use App\Models\User;
use App\Models\WordCloud;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Calculation\MathTrig\Arabic;

class SpaceController extends Controller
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
        //$data = Space::find($id);
        $data = Space::where('skey', $id)->first();
        $sid = $data->skey;
        $owner = HubUser::find($data->thr_id);
        $ck = SpaceUsers::where('uid', Auth::user()->uid)->where('sid', $sid)->count();
        if ($ck == 0) {
            $s = new SpaceUsers();
            $s->uid = Auth::user()->uid;
            $s->sid = $sid;
            $s->save();
        }
        $t = DB::table('space_users')
            ->join('hub_users', 'hub_users.id', 'space_users.uid')
            ->where('space_users.sid', $sid)
            ->select('hub_users.*', 'space_users.id as gid')
            ->get();
        $total = count(collect($t));
        return view('teacher.space_wall2', compact('data', 'owner', 't', 'total', 'sid'));
    }

    public function newWall($id)
    {
        $data = Space::find($id);
        $owner = HubUser::find($data->thr_id);
        return view('teacher.space_content', compact('data', 'owner'));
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
        $this->spaceData();
        return $s;
    }

    public function spaceData($own = 1, $cid = 0, $type = 0, $space_content = 0)
    {

        $s = DB::table('users');
        if ($own == 1) {
            $s = $s->where('id', '!=', Auth::id());
        }
        if ($cid > 0) {
            $s = $s->update([
                'space_data' => $cid,
                'space_content' => $space_content,
                'space_data_type' => $type,
            ]);
        } else {
            $s = $s->update([
                'space_data' => 1
            ]);
        }

        $s = DB::table('space_users')
            ->update([
                'status' => 0
            ]);
    }

    public function new_post(Request $request)
    {
        //return $request;
        if ($request->edit_id) {
            $s = SpacePost::find($request->edit_id);
            $s->subject = $request->subject;
            $s->description = $request->description;
            $s->image = $request->image;
            $s->update();
        } else {
            $s = new SpacePost();
            $s->subject = $request->subject;
            $s->description = $request->description;
            $s->image = $request->image;
            $s->cid = $request->cid;
            $s->sid = $request->sid;
            $s->type = $request->type;
            $s->cid = $request->cid;
            $s->color = $request->color;
            $s->create_at = date('Y-m-d H:i:s');
            $s->uid = Auth::user()->uid;
            $s->save();
        }

        $this->spaceData(1, $request->cid, 100, $s->id);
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

        $this->spaceData();

        return back();
    }

    public function contentUpdate(Request $request)
    {
        if($request->col == 'indexing'){
            $index = $request->data;
            $s = SpaceContent::find($request->id);
            $s->indexing = $index;
            $s->update();
        }else{
            $s = DB::table('space_content')
                ->where('id', $request->id)
                ->update([
                    $request->col => $request->data
                ]);
        }
        $this->spaceData(1);
    }

    public function spaceUserUpdate(Request $request)
    {
        $ss = DB::table('users')
            ->where('id', Auth::id())
            ->update([
                'space_data' => 0,
                'space_content' => 0,
                'space_data_type' => 0
            ]);
    }

    public function content_del(Request $request)
    {
        if ($request->type == 1) {
            $c = SpaceContent::find($request->id);
            $c->delete();
        } else {
            $c = DB::table('space_post')->where('cid', $request->id)->delete();
        }

        $this->spaceData();

        return $c;
    }

    public function space_post_color(Request $request)
    {
        if ($request->type == 2) {
            $s = SpaceContent::find($request->id);
            $s->color = $request->color;
            $s->update();
        } else {
            $s = SpacePost::find($request->id);
            $s->color = $request->color;
            $s->update();
        }

        $this->spaceData();

        return $s;
    }

    public function post_del(Request $request)
    {
        $s = SpacePost::find($request->id);
        $s->delete();

        $this->spaceData();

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

        $this->spaceData();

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

        $data = '<div class="post_hero">';
        foreach ($p as $r) {
            $cc = DB::table('post_like')->where('post_id', $r->id)->where('uid', $uid)->where('type', 1)->count();
            $like_c = ($cc) ? 'fa-solid' : 'fa-regular';
            $type = ($cc) ? '0' : '1';
            $image = ($r->image) ? '<img class="image2" data-id="' . $r->id . '" data-img="' . $r->image . '" src="' . asset($r->image) . '" alt="Image" style="border-radius:8px">' : '<img class="no_image" data-id="' . $r->id . '" data-sub="' . $r->subject . '" data-desc="' . $r->description . '" data-img="' . $r->image . '" src="/assets/space/images/placeholder.png" alt="Image" style="object-fit: none; width:100%;">';
            //$pp = ($r->profile) ? $r->profile : 'https://roznahub.com/images/profile/download.png';
            $uuname = ($s->username == 1) ? $r->name : 'Anonymous';
            $pp = ($r->profile) ? '<img class="circle-img" src="' . asset($r->profile) . '" width="30" height="30"> ' : '<span>' . $this->getFirstLatter($uuname) . '</span>';
            $l = DB::table('post_like')->where('post_id', $r->id)->where('type', 1)->count();
            $like = ($l) ? '<span id="l-' . $r->id . '">' . $l . '</span>' : '<span id="l-' . $r->id . '">0</span>';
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
            if ($uid == $r->uid && $uid > 0) {
                $data .= '<button class="hero-listen-content-btn2" id="btnGroupDrop' . $r->id . '" data-bs-toggle="dropdown">
                                            <img src="' . url('assets/images/content-guest/three-dot.svg') . '" alt="">
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $r->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                                <a class="dropdown-item post_ed" data-id="' . $r->id . '" data-sub="' . $r->subject . '" data-desc="' . $r->description . '" data-img="' . $r->image . '" data-video="' . $r->video . '" href="#"><i class="fa-solid fa-pen-to-square"></i>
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
                                        Description
                                        </span>
                                        <span class="song-description">
                                        ' . $r->description . '
                                        </span>
                                        <div class="like-and-review">
                                            <span class="like" id="like-' . $r->id . '">';
            if ($r->like_btn) {
                // $data .= '<i class="' . $like_c . ' fa-thumbs-up" data-id="' . $r->id . '" data-type="' . $type . '"></i> ' . $l;
                if ($type == 0) {
                    $data .= '<img class="fa-thumbs-up" data-id="' . $r->id . '" data-like="' . $l . '" data-type="' . $type . '" src="/assets/space/images/like.png">' . $like;
                } else {
                    $data .= '<img class="fa-thumbs-up" data-id="' . $r->id . '" data-like="' . $l . '" data-type="' . $type . '" src="/assets/space/images/unlike.png">' . $like;
                }
            }
            $data .= '</span>
                    <div id="reaction-container-' . $r->id . '"></div>
                                            <span class="review" id="review-' . $r->id . '">';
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
                                                <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',2)"></i>
                                                <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',3)"></i>
                                                <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',4)"></i>
                                                <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',5)"></i>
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
                                        <div class="review-status" id="score-' . $r->id . '">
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

                $data .= '<div class="post-comments cm_' . $r->id . '" id="myDiv">';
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
                                <span class="usertwo-chat-content">';
                        if ($cm->type == 2) {
                            $data .= '<img src="' . $cm->comment . '">';
                        } else {
                            $data .= $cm->comment;
                        }
                        $data .= '</span>
                            <span class="usertwo-images">
                            <img style="cursor:pointer" class="comment_edit_delete_button" id="btnGroupDrop' . $cm->id . '" data-bs-toggle="dropdown" src="' . url('assets/images/rozna-space-page-six/three-dot.svg') . '"
                                    alt="" onclick="comDelOption(' . $cm->id . ')">
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $cm->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                            <a class="dropdown-item dropdown-item2"  onclick="edit_comment(' . $cm->id . ', ' . $comment . ')" href="#"><i class="fa-solid fa-pen-to-square"></i>
                                                Edit</a>
                                            <a class="dropdown-item dropdown-item2" onclick="delete_comment(' . $cm->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                                Delete</a>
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
                            <span class="user-chat-content">';
                        if ($cm->type == 2) {
                            $data .= '<img src="' . $cm->comment . '">';
                        } else {
                            $data .= $cm->comment;
                        }
                        $data .= '</span>';
                        if ($r->uid == $uid) {
                            $data .= '<span class="usertwo-images">
                            <img style="cursor:pointer" class="comment_edit_delete_button" id="btnGroupDrop' . $cm->id . '" data-bs-toggle="dropdown" src="' . url('assets/images/rozna-space-page-six/three-dot.svg') . '"
                                    alt="" onclick="comDelOption(' . $cm->id . ')">
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $cm->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                            <a class="dropdown-item dropdown-item2"  onclick="edit_comment(' . $cm->id . ', ' . $comment . ')" href="#"><i class="fa-solid fa-pen-to-square"></i>
                                                Edit</a>
                                            <a class="dropdown-item dropdown-item2" onclick="delete_comment(' . $cm->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                                Delete</a>
                                    </div>
                            </span>';
                        }
                        $data .= '</div>';
                    }
                }
                $data .= '</div>';

                $data .= '<div class="write-msg-area">
                                            <input type="text" class="write-msg" id="comment_text-' . $r->id . '" placeholder="Type Your message here">
                                            <button class="attachment" onclick="commentSend2(' . $r->id . ')">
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
        $data .= '</div>';
        return $data;
    }

    public function add_like(Request $request)
    {
        $uid = Auth::user()->uid;

        if ($request->id == 'main') {
            $d = DB::table('post_like')->where('post_id', $request->data)->where('uid', $uid)->where('type', $request->type)->count();
            if ($d == 0) {
                $p = new PostLike();
                $p->uid = $uid;
                $p->post_id = $request->data;
                $p->type = $request->type;
                $p->save();


                $this->spaceData(0, 1, 99);
                return $p;
            } else {
                $this->spaceData(0, 1, 99);
                return $d;
            }
        }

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

            // $s = DB::table('users')
            // ->where('id', '!=', Auth::id())
            // ->update([
            //     'space_data' => $request->id,
            //     'space_data_type' => 3
            // ]);
            $this->spaceData(1, $request->id, 3);
        } else {
            $d = DB::table('post_like')->where('post_id', $request->id)->where('uid', $uid)->where('type', $request->type)->delete();

            $p = new PostLike();
            $p->uid = $uid;
            $p->post_id = $request->id;
            $p->rating = $request->data;
            $p->type = $request->type;
            $p->save();

            $this->spaceData(1, $request->id, 3);
        }
    }

    public function add_comment(Request $request)
    {

        $uid = Auth::user()->uid;

        if ($request->type == 2) {
            $c = new PostComment();
            $c->comment = $request->data;
            $c->post_id = $request->id;
            $c->uid = $uid;
            $c->type = 2;
            $c->save();
        } else {
            $c = new PostComment();
            $c->comment = $request->data;
            $c->post_id = $request->id;
            $c->uid = $uid;
            $c->save();
        }

        $this->spaceData(1, $request->id, 99);

        return $c;
    }

    public function add_word_cloud(Request $request)
    {

        $uid = Auth::user()->uid;
        if ($request->type == 1) {
            $c = new WordCloud();
            $c->name = $request->data;
            $c->cid = $request->id;
            $c->sid = $request->sid;
            $c->uid = $uid;
            $c->save();
            $this->spaceData(1, $request->id, 7);
        } else {
            $c = new SpaceWriting();
            $c->content = $request->data;
            $c->cid = $request->id;
            $c->sid = $request->sid;
            $c->uid = $uid;
            $c->save();
            $this->spaceData(1, $request->id, 8);
        }


        return $c;
    }

    public function del_comment(Request $request)
    {
        $c = PostComment::find($request->id);
        $c->delete();

        $this->spaceData();
    }

    public function update_comment(Request $request)
    {
        $c = PostComment::find($request->id);
        $c->comment = $request->data;
        $c->update();

        $this->spaceData();
    }

    public function space_clear(Request $request)
    {

        $p = DB::table('space_post')->where('sid', $request->id)->delete();
        $p = DB::table('space_content')->where('sid', $request->id)->delete();

        $this->spaceData();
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

        return view('teacher.space_report', compact('us'));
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
            if($s != null){
                $s->mark = $request->mark;
                $s->update();
            }
        }
    }

    public function content_space_view($id)
    {

        $data = Space::where('skey', $id)->first();
        $sid = $data->id;
        $owner = HubUser::find($data->thr_id);
        $ck = SpaceUsers::where('uid', Auth::user()->uid)->where('sid', $sid)->count();
        if ($ck == 0) {
            $s = new SpaceUsers();
            $s->uid = Auth::user()->uid;
            $s->sid = $sid;
            $s->save();
        }
        $t = DB::table('space_users')
            ->join('hub_users', 'hub_users.id', 'space_users.uid')
            ->where('space_users.sid', $sid)
            ->select('hub_users.*', 'space_users.id as gid')
            ->get();
        $total = count(collect($t));
        return view('teacher.spacec', compact('data', 'owner', 't', 'total', 'sid'));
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
                'op_img1' => $request->op_img1,
                'op_img2' => $request->op_img2,
                'op_img3' => $request->op_img3,
                'op_img4' => $request->op_img4,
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
                'op_img1' => $request->op_img1,
                'op_img2' => $request->op_img2,
                'op_img3' => $request->op_img3,
                'op_img4' => $request->op_img4,
                'anwser_text' => $anwser_text,
            );
        }

        // return $quiz;
        if ($request->edit_id) {
            $s = SpaceContent::find($request->edit_id);
            $s->description = $request->desc;
            //$s->type = $request->type;
            $s->content = $request->content;
            //$s->sid = $request->sid;
            $s->color = $request->color;
            //$s->uid = $uid;
            $s->quiz = json_encode($quiz);
            $s->update();
        } else {
            $cc = SpaceContent::where('sid', $request->sid)->count();
            $s = new SpaceContent();
            $s->description = $request->desc;
            $s->type = $request->type;
            $s->content = $request->content;
            $s->sid = $request->sid;
            $s->color = $request->color;
            $s->uid = $uid;
            $s->indexing = $cc + 1;
            $s->quiz = json_encode($quiz);
            $s->save();

            if ($request->type == 9) {
                $ss = DB::table('space_scales')
                    ->where('cid', $request->temp_id)
                    ->update([
                        'cid' => $s->id
                    ]);
            }
        }



        //$this->spaceData();
        $sp = Space::find($request->sid);

        return redirect('/teacher/content_space_view/' . $sp->skey . '#content-id_' . $s->id);
    }

    public function load_post_content(Request $request)
    {
        $uid = Auth::user()->uid;
        $u = User::find(Auth::id());
        $u->space_data = 0;
        $u->space_data_type = 0;
        $u->update();
        if($request->cid){
            $con = DB::table('space_content')
            ->leftJoin('hub_users', 'hub_users.id', '=', 'space_content.uid')
            ->leftJoin('hub_space', 'hub_space.id', '=', 'space_content.sid')
            ->where('space_content.id', $request->cid)
            ->select('space_content.*', 'hub_users.name', 'hub_users.profile', 'hub_space.like_btn', 'hub_space.comment', 'hub_space.rating', 'hub_space.check_btn', 'hub_space.check_value', 'hub_space.thr_id')
            ->orderBy('indexing', 'asc')
            ->get();
        }else{
            $con = DB::table('space_content')
                ->leftJoin('hub_users', 'hub_users.id', '=', 'space_content.uid')
                ->leftJoin('hub_space', 'hub_space.id', '=', 'space_content.sid')
                ->where('sid', $request->id)
                ->select('space_content.*', 'hub_users.name', 'hub_users.profile', 'hub_space.like_btn', 'hub_space.comment', 'hub_space.rating', 'hub_space.check_btn', 'hub_space.check_value', 'hub_space.thr_id')
                ->orderBy('indexing', 'asc')
                ->get();
        }
        $s = Space::find($request->id);
        $data = '';
        foreach ($con as $c) {
            $content = '';
            $status = ($c->status == 1) ? 'checked' : '';
            $status2 = ($c->lock_activity == 1) ? 'checked' : '';
            $status3 = ($c->layout_size == 1) ? 'checked' : '';
            $uname = ($s->username == 1) ? $c->name : 'Anonymous';
            $ppp = ($c->profile) ? '<img class="circle-img" src="' . asset($c->profile) . '" width="30" height="30"> ' : '<span>' . $this->getFirstLatter($uname) . '</span>';

            if ($c->type == 1) {
                $content = ($c->content) ? '<img class="image" data-img="' . $c->content . '" src="' . $c->content . '" alt="" >' : '<img class="no_image2"  data-type="' . $c->type . '" data-con="' . $c->content . '" data-id="' . $c->id . '"  data-img="' . $c->content . '" src="/assets/space/images/placeholder.png" alt="Image" style="object-fit: none;">';
            }

            if ($c->type == 2) {
                $content = '<iframe class="youtube_player" src="https://www.youtube.com/embed/' . $c->content . '" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen=""></iframe>';
            }

            if ($c->type == 3) {
                //$content = '<img class="ppt_btn" src="https://freepowerpointtemplates.com/wp-content/uploads/PowerPoint-Logo-Cover-FreePowerPointTemplates-580x320.png" alt="Content" data-bs-toggle="modal" data-bs-target="#ppt_modal" data-id="' . $c->content . '">';
                $content = '<iframe id="i-' . $c->id . '" class="youtube_player" src="https://view.officeapps.live.com/op/embed.aspx?src=' . asset($c->content) . '&embedded=true"></iframe>';
            }

            if ($c->type == 6) {
                $extension = pathinfo($c->content, PATHINFO_EXTENSION);
                if ($extension == 'pdf') {
                    $content = '<iframe id="i-' . $c->id . '" class="youtube_player" src="https://docs.google.com/gview?url=' . asset($c->content) . '&embedded=true"></iframe>';
                } else {
                    $content = '<iframe id="i-' . $c->id . '" class="youtube_player" src="https://view.officeapps.live.com/op/embed.aspx?src=' . asset($c->content) . '&embedded=true"></iframe>';
                }
            }

            if ($c->type == 7) {
                $content = '<div class="word_cloud" id="word-canvas-' . $c->id . '"></div>';
            }

            if ($c->type == 8) {
                $writing = '';
                $w = DB::table('space_writings')->where('cid', $c->id)->get();
                foreach ($w as $wr) {
                    $writing .= '
                    <div class="col-md-4 mb-3">
                        <div class="msg_box">
                            ' . $wr->content . '
                        </div>
                    </div>
                    ';
                }
                $content = '<div class="writing_layout" id="writing_layout-' . $c->id . '">
                                <div class="response">
                                    ' . count(collect($w)) . ' Responses
                                </div>
                                <div class="row animated-bg">' . $writing . '</div>
                        </div>';
            }

            if ($c->type == 9) {
                $content .= '<div class="rc p-1">';
                //$w = DB::table('space_scales')->where('cid', $c->id)->get();
                $wuu = DB::table('space_scale_data')->where('cid', $c->id)->where('uid', Auth::user()->uid)->where('status', 1)->count();
                if ($wuu > 0) {
                    $w = DB::table('space_scales')->where('cid', $c->id)->orderBy('scale', 'desc')->get();
                } else {
                    $w = DB::table('space_scales')->where('cid', $c->id)->get();
                }
                foreach ($w as $wr) {
                    // $wd = DB::table('space_scale_data')->where('scale_id', $wr->id)->sum('scale');
                    $wc = DB::table('space_scale_data')->where('scale_id', $wr->id)->count();
                    $wu = DB::table('space_scale_data')->where('scale_id', $wr->id)->where('uid', Auth::user()->uid)->first();
                    $sc = 0;
                    $count = '';
                    $pre = 0;
                    $min = 0;
                    $max = 5;
                    $red = 'disabled';
                    //if($wd > 0 && $wuu > 0){
                    if ($wuu > 0 || $uid == $c->uid) {
                        $sc = $wr->scale;
                        // $pre = ($sc - 1) / (5 - 1) * 100;
                        $pre = ($sc - $min) / ($max - $min) * 100;
                        $count = '(' . $wc . ')';
                    } elseif ($wu != null) {
                        $sc = $wu->scale;
                        $pre = ($sc - $min) / ($max - $min) * 100;
                    }
                    if ($wuu == 0) {
                        $red = '';
                    }
                    if($uid == $c->uid){
                        $red = 'disabled';
                    }
                    $content .= '
                    <div class="range-layout-main">
                        <div class="range-layout">
                            <div class="range-container mt-4">
                                <div class="progress-track"></div>
                                <div class="progress-fill" id="progressFill-' . $wr->id . '" style="background: ' . $wr->color . '; width: ' . $pre . '%"></div>
                                <span id="rangeValue-' . $wr->id . '" class="range-value" style="background: ' . $wr->color . '; left: calc(' . $pre . '% + 8px)">' . $sc . '</span>
                                <input type="range" class="form-range" id="customRange" min="0" max="5" value="' . $sc . '"
                                    oninput="updateValue(this, ' . $wr->id . ')" data-id="' . $wr->id . '" ' . $red . '>

                            </div>
                            <h2 class="mb-5">' . $wr->name . '</h2>
                        </div>
                        <div class="range-layout-count">' . $count . '</div>
                    </div>
                        ';
                }
                if ($wuu == 0 && $uid != $c->uid) {
                    $content .= '
                <div class="day-and-week-header-right" style="display: flex; justify-content: center">
                        <button type="button" class="save-btn" onclick="updateValue2(' . $c->id . ')">Submit</button>
                    </div>';
                }
                $content .= ' </div>';
            }

            if ($c->type < 4 || 5 < $c->type) {
                if ($c->status == 1 || $uid == $c->uid) {
                    $data .= '<div class="content-guestlisten-song-area" id="content-id_' . $c->id . '" style="background-color: #' . $c->color . ';">
                        <div class="listen-song-content">
                            <div class="hero-listen-content-header">
                                <div class="lishen-song-header">
                                ' . $ppp . '
                                    <span>' . $uname . '</span>
                                    <span>' . $this->timeAgo($c->created_at) . '</span>
                                </div>';
                    if ($uid == $c->uid && $uid > 0) {
                        $data .= '
                         <div class="tooltip-container" id="tooltip' . $c->id . '">
                         <div class="tooltip-text" id="tooltipText' . $c->id . '">
                        <span></span>
                        </div>
                        </div>
                        <label style="color: #CCCCCC; margin-top: 2px; margin-right: 10px; cursor: pointer" onclick="openContentqrlink(' . $c->id . ')" data-bs-toggle="modal" data-bs-target="#shareScreen2"><i class="fa fa-link"></i></label>
                        <label style="color: #CCCCCC; margin-top: 2px; margin-right: 10px">#&nbsp;'.$c->indexing.'</label>
                        <label class="switch">
                            <input type="checkbox" ' . $status . ' class="switch_c" data-id="' . $c->id . '">
                            <span class="slider round"></span>
                        </label>
                        <button class="hero-listen-content-btn2" id="btnGroupDrop' . $c->id . '" data-bs-toggle="dropdown">
                            <img src="' . url('assets/images/content-guest/three-dot.svg') . '" alt="">
                        </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $c->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                        <a class="dropdown-item con_ed2" data-type="' . $c->type . '" data-con="' . $c->content . '" data-id="' . $c->id . '" href="#"><i class="fa-solid fa-pen-to-square"></i>
                                            Edit</a>
                                        <a class="dropdown-item post_del" onClick="contentDel(' . $c->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                            Delete</a>
                                        <a class="dropdown-item post_del" onClick="contentDel2(' . $c->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                            Contribute Delete</a>
                                             <a class="dropdown-item switch_h" href="#!" data-id="' . $c->id . '"><i class="fa-solid fa-lock"></i> Lock <label class="switch">
                                        <input type="checkbox" ' . $status2 . ' class="switch_hh" data-id="' . $c->id . '">
                                        <span class="slider round"></span>
                                    </label></a>';
                                    if ($c->type != 7 && $c->type != 8 && $c->type != 4 && $c->type != 5) {
                                    $data .= '<a class="dropdown-item switch_h" href="#!" data-id="' . $c->id . '"><i class="fa-solid fa-lock"></i> Contribution Resize <label class="switch">
                                        <input type="checkbox" ' . $status3 . ' class="switch_hhs" data-id="' . $c->id . '">
                                        <span class="slider round"></span>
                                    </label></a>';
                                    }
                                            $data .= '<div class="dot-layout">
                                                    <span class="color-dot dot0" onClick="changeColor2(' . $c->id . ', 1)"></span>
                                                    <span class="color-dot dot1" onClick="changeColor2(' . $c->id . ', 2)"></span>
                                                    <span class="color-dot dot2" onClick="changeColor2(' . $c->id . ', 3)"></span>
                                                    <span class="color-dot dot3" onClick="changeColor2(' . $c->id . ', 4)"></span>
                                                    <span class="color-dot dot4" onClick="changeColor2(' . $c->id . ', 5)"></span>
                                                    </div>
                                    </div>';
                    }
                    $data .= '</div>
                            <span class="song-description-title" data-id="' . $c->id . '">
                                Description
                            </span>
                            <span class="song-description">
                                ' . $c->description . '
                            </span>
                            <div class="song-images">
                                ' . $content . '
                            </div>
                        </div>';
                    if ($s->post == 1) {
                        if ($c->type == 7) {
                            if ($c->lock_activity == 0) {
                                $data .= '
                        <div class="row ml-0 justify-content-center">
                            <div class="card text-center word_input" style="cursor: pointer; padding: 15px 10px; font-family: Gilroy; border: none">
                                        <div class="write-msg-area">
                                                <input type="text" class="write-msg" id="word_text-' . $c->id . '" placeholder="Type any word">
                                                <button class="msg-send" onclick="wordSend(' . $c->id . ')"><img src="/assets/images/rozna-space-page-six/msg-send.svg" alt=""></button>
                                        </div>
                            </div>
                        </div></div>
                        ';
                            }
                        }else  if ($c->type == 8) {
                            if ($c->lock_activity == 0) {
                            $data .= '<div class="row mt-3 ml-0 justify-content-center">
                                    <div class="card text-center word_input" style="cursor: pointer; padding: 15px 10px; font-family: Gilroy; border: none">
                                        <div class="write-msg-area">
                                                <textarea type="text" class="write-msg word_count" data-id="' . $c->id . '" id="writing_text-' . $c->id . '" placeholder="Write anything..." maxlength="200"></textarea>
                                                <button class="msg-send" onclick="writingSend(' . $c->id . ')"  style="top: 15px;"><img src="/assets/images/rozna-space-page-six/msg-send.svg" alt=""></button>
                                        </div>
                                        <span style="display: flex; justify-content: end; margin-top: 10px" id="word-counter-' . $c->id . '">0/200</span>
                                    </div>
                                </div>';
                            }
                        }
                    }
                    $data .= '</div>';
                    if ($s->post == 1) {
                        if ($c->type == 7) {
                        //     if ($c->lock_activity == 0) {
                        //         $data .= '<div class="col-12 mb-3">
                        //     <div class="row mt-3 ml-0 justify-content-center">
                        //         <div class="card text-center word_input" style="cursor: pointer; padding: 15px 10px; font-family: Gilroy;">
                        //             <div class="write-msg-area">
                        //                     <input type="text" class="write-msg" id="word_text-' . $c->id . '" placeholder="Type any word">
                        //                     <button class="msg-send" onclick="wordSend(' . $c->id . ')"><img src="/assets/images/rozna-space-page-six/msg-send.svg" alt=""></button>
                        //                 </div>
                        //         </div>
                        //     </div>
                        // </div>
                        // ';
                        //     }
                        } else
                        if ($c->type == 8) {
                            // if ($c->lock_activity == 0) {
                            //     $data .= '<div class="col-12 mb-3">
                            //     <div class="row mt-3 ml-0 justify-content-center">
                            //         <div class="card text-center word_input" style="cursor: pointer; padding: 15px 10px; font-family: Gilroy;">
                            //             <div class="write-msg-area">
                            //                     <textarea type="text" class="write-msg word_count" data-id="' . $c->id . '" id="writing_text-' . $c->id . '" placeholder="Write anything..." maxlength="200"></textarea>
                            //                     <button class="msg-send" onclick="writingSend(' . $c->id . ')"  style="top: 15px;"><img src="/assets/images/rozna-space-page-six/msg-send.svg" alt=""></button>
                            //             </div>
                            //             <span style="display: flex; justify-content: end; margin-top: 10px" id="word-counter-' . $c->id . '">0/200</span>
                            //         </div>
                            //     </div>
                            // </div>
                            // ';
                            // }
                        } else {
                            $data .= '<div class="col-12 mb-3">
                            <div class="row mt-3 ml-0 justify-content-center">
                                <div class="card text-center" onclick="newpost(' . $c->id . ')" style="cursor: pointer; padding: 5px 0; width: 200px; font-family: Gilroy;">
                                    <i class="fa-solid fa-circle-plus mb-2"></i>
                                    Contribute
                                </div>
                            </div>
                        </div>
                        ';
                        }
                    }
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
                            $per1 = round($per1);;
                        }
                        if ($poll2 > 0) {
                            $per2 = ($poll2 / count(collect($qq))) * 100;
                            $per2 = round($per2);
                        }
                        if ($poll3 > 0) {
                            $per3 = ($poll3 / count(collect($qq))) * 100;
                            $per3 = round($per3);
                        }
                        if ($poll4 > 0) {
                            $per4 = ($poll4 / count(collect($qq))) * 100;
                            $per4 = round($per4);
                        }

                        $data .= '<div class="content-guestlisten-song-area" id="content-id_' . $c->id . '" style="background-color: #' . $c->color . ';">
                        <div class="listen-song-content">
                            <div class="hero-listen-content-header">
                                <div class="user-respons-and-question">
                                    <button class="user_poll" data-bs-toggle="collapse" data-bs-target="#collapseExample1' . $c->id . '">User Responses</button>
                                    <button class="user_poll" data-bs-toggle="collapse" data-bs-target="#collapseExample2' . $c->id . '">Poll</button>
                                    <button class="user_poll" data-bs-toggle="collapse" data-bs-target="#collapseExample3' . $c->id . '">Poll Summary</button>
                                </div>
                                <div class="tooltip-container" id="tooltip' . $c->id . '">
                         <div class="tooltip-text" id="tooltipText' . $c->id . '">
                        <span></span>
                        </div>
                        </div>
                         <label style="color: #CCCCCC; margin-top: 2px; margin-right: 10px; cursor: pointer" onclick="openContentqrlink(' . $c->id . ')" data-bs-toggle="modal" data-bs-target="#shareScreen2"><i class="fa fa-link"></i></label>
                         <label style="color: #CCCCCC; margin-top: 2px; margin-right: 10px">#&nbsp;'.$c->indexing.'</label>
                                <label class="switch">
                                        <input type="checkbox" ' . $status . ' class="switch_c" data-id="' . $c->id . '">
                                        <span class="slider round"></span>
                                    </label>
                                <button class="hero-listen-content-btn2" id="btnGroupDrop' . $c->id . '" data-bs-toggle="dropdown">
                                    <img src="' . url('assets/images/content-guest/three-dot.svg') . '" alt="">
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $c->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                                <a class="dropdown-item con_ed2" data-id="' . $c->id . '" href="#"><i class="fa-solid fa-pen-to-square"></i>
                                                    Edit</a>
                                        <a class="dropdown-item post_del" onClick="contentDel(' . $c->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                            Delete</a>
                                             <a class="dropdown-item switch_h" href="#!" data-id="' . $c->id . '"><i class="fa-solid fa-lock"></i> Lock <label class="switch">
                                        <input type="checkbox" ' . $status2 . ' class="switch_hh" data-id="' . $c->id . '">
                                        <span class="slider round"></span>
                                    </label></a>';
                                    if ($c->type != 7 && $c->type != 8 && $c->type != 4 && $c->type != 5) {
                                    $data .= '
                                    <a class="dropdown-item switch_h" href="#!" data-id="' . $c->id . '"><i class="fa-solid fa-lock"></i> Contribution Resize <label class="switch">
                                        <input type="checkbox" ' . $status3 . ' class="switch_hhs" data-id="' . $c->id . '">
                                        <span class="slider round"></span>
                                    </label></a>';
                                    }
                                            $data .= '
                                            <div class="dot-layout">
                                                    <span class="color-dot dot0" onClick="changeColor2(' . $c->id . ', 1)"></span>
                                                    <span class="color-dot dot1" onClick="changeColor2(' . $c->id . ', 2)"></span>
                                                    <span class="color-dot dot2" onClick="changeColor2(' . $c->id . ', 3)"></span>
                                                    <span class="color-dot dot3" onClick="changeColor2(' . $c->id . ', 4)"></span>
                                                    <span class="color-dot dot4" onClick="changeColor2(' . $c->id . ', 5)"></span>
                                                    </div>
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
                            <span class="qus_qus" data-id="' . $c->id . '" >' . $quiz->question . '</span>
                        </div>';
                        if ($c->content) {
                            $data .= '<div class="poll_imgs"><img class="poll_img image" data-img="' . $c->content . '" src="' . $c->content . '" alt="" ></div>';
                        }
                        $data .= '<div class="row opss">
                            <div class="col-md-9">
                            <label for="check-b" style="width: 100%;">
                        <div class="answer-b ans-hover">
                            <div class="ans-main-content">
                                <span class="right-answer option-one">a</span>
                                <span class="ans-content-a ops-a" data-id="' . $c->id . '">' . $quiz->option_a . '</span>
                            </div>
                        </div></label></div>';
                        if (isset($quiz->op_img1) && $quiz->op_img1) {
                            $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img1 . '" /></div>';
                        }
                        $data .= '</div>
                        <div class="row opss">
                            <div class="col-md-9">
                        <label for="check-b" style="width: 100%;">
                        <div class="answer-b ans-hover">
                            <div class="ans-main-content">
                                <span class="right-answer option-two">b</span>
                                <span class="ans-content-a ops-b" data-id="' . $c->id . '">' . $quiz->option_b . '</span>
                            </div>

                        </div></label></div>';
                        if (isset($quiz->op_img2) && $quiz->op_img2) {
                            $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img2 . '" /></div>';
                        }
                        $data .= '</div>';
                        if ($quiz->option_c) {
                            $data .= '<div class="row opss">
                            <div class="col-md-9"><label for="check-c" style="width: 100%;">
                                <div class="answer-c ans-hover">
                                    <div class="ans-main-content">
                                        <span class="right-answer option-three">c</span>
                                        <span class="ans-content-a ops-c" data-id="' . $c->id . '">' . $quiz->option_c . '</span>
                                    </div>

                                </div></label></div>';
                            if (isset($quiz->op_img3) && $quiz->op_img3) {
                                $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img3 . '" /></div>';
                            }
                            $data .= '</div>';
                        }
                        if ($quiz->option_d) {
                            $data .= '<div class="row opss">
                            <div class="col-md-9"><label for="check-d" style="width: 100%;">
                                <div class="answer-d ans-hover">
                                    <div class="ans-main-content">
                                        <span class="right-answer option-four">d</span>
                                        <span class="ans-content-a ops-d" data-id="' . $c->id . '" contenteditable>' . $quiz->option_d . '</span>
                                    </div>

                                </div></label></div>';
                            if (isset($quiz->op_img4) && $quiz->op_img4) {
                                $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img4 . '" /></div>';
                            }
                            $data .= '</div>';
                        }
                        $data .= '</div>';


                        $data .= '<div class="collapse show" id="collapseExample3' . $c->id . '">
                         <div class="question2 mt-3">
                            <span class="qus_qus" data-id="' . $c->id . '" >' . $quiz->question . '</span>
                        </div>
                        <div class="summary_layout mt-5">
                                        <div class="options">
                                            <div class="options_per" id="pa-' . $c->id . '">' . $per1 . '% (' . $poll1 . ')</div>
                                            <div class="option_a"  id="pha-' . $c->id . '" style="height: ' . $per1 + 150 . 'px;';
                        if (isset($quiz->op_img1) && $quiz->op_img1) {
                            $data .= 'background-image: url(' . $quiz->op_img1 . ')';
                        }
                        $data .= '">';
                        $data .= '</div>
                                            <div class="options_text">' . $quiz->option_a . '</div>
                                        </div>
                                        <div class="options">
                                            <div class="options_per" id="pb-' . $c->id . '">' . $per2 . '% (' . $poll2 . ')</div>
                                            <div class="option_b"  id="phb-' . $c->id . '" style="height: ' . $per2 + 150 . 'px;';
                        if (isset($quiz->op_img2) && $quiz->op_img2) {
                            $data .= 'background-image: url(' . $quiz->op_img2 . ')';
                        }
                        $data .= '">';
                        $data .= '</div>
                                            <div class="options_text">' . $quiz->option_b . '</div>
                                        </div>';
                        if ($quiz->option_c) {
                            $data .= '<div class="options">
                                            <div class="options_per" id="pc-' . $c->id . '">' . $per3 . '% (' . $poll3 . ')</div>
                                            <div class="option_c"  id="phc-' . $c->id . '" style="height: ' . $per3 + 150 . 'px;';
                            if (isset($quiz->op_img3) && $quiz->op_img3) {
                                $data .= 'background-image: url(' . $quiz->op_img3 . ')';
                            }
                            $data .= '">';
                            $data .= '</div>
                                            <div class="options_text">' . $quiz->option_c . '</div>
                                        </div>';
                        }
                        if ($quiz->option_d) {
                            $data .= '<div class="options">
                                            <div class="options_per" id="pd-' . $c->id . '">' . $per4 . '% (' . $poll4 . ')</div>
                                            <div class="option_d"  id="phd-' . $c->id . '" style="height: ' . $per4 + 150 . 'px;';
                            if (isset($quiz->op_img4) && $quiz->op_img4) {
                                $data .= 'background-image: url(' . $quiz->op_img4 . ')';
                            }
                            $data .= '">';
                            $data .= '</div>
                                            <div class="options_text">' . $quiz->option_d . '</div>
                                        </div>';
                        }
                        $data .= ' </div>';
                        $data .= '</div>';
                        $data .= '
                        </div>
                        </div>
                        </div>';
                    } else {
                        if ($c->status == 1) {
                            $qq = DB::table('space_polls')
                                ->where('uid', $uid)
                                ->where('cid', $c->id)->first();
                            $qqs = ($qq == null) ? 'Start Your Quiz' : 'Quiz Submited';
                            $has = ($qq == null) ? 0 : 1;
                            $lock = '';
                            if ($c->lock_activity == 1) {
                                $lock = '&nbsp;&nbsp; <i class="fa fa-lock" aria-hidden="true"></i>';
                            }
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

                            if ($qq != null) {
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
                            $data .= '<div class="content-guestlisten-song-area" style="background-color: #' . $c->color . ';">
                                <div class="listen-song-content">
                        <div class="hero-listen-content-header">
                            <div class="quiz-select-area">
                                <div class="quiz-main-area">
                                    Poll ' . $lock . '
                                </div>
                            </div></div>';
                            if ($c->lock_activity == 0) {
                                $data .= '<span class="question">
                        ' . $quiz->question . '
                        </span>';
                                if ($c->content) {
                                    $data .= '<img class="poll_img image" data-img="' . $c->content . '" src="' . $c->content . '" alt="" >';
                                }
                                $data .= '
                        <ul class="answer-list">
                                <li>
                                <div class="row opss">
                                <div class="col-md-9">
                                <div class="answer op1 ' . $ans11 . ' ' . $answer_hover . '" onclick="pollOptionsel(' . $c->id . ', 1, ' . $isHas . ', ' . $c->lock_activity . ')">
                                    <span>
                                        <span class="right-answer option-one">a</span>' . $quiz->option_a . '</span>
                                        <span  style="visibility: ' . $ans1 . '" class="answer-checkmark ans1' . $c->id . '"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </div>
                                </div>';
                                if (isset($quiz->op_img1) && $quiz->op_img1) {
                                    $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img1 . '" /></div>';
                                }
                                $data .= '</div>
                                </li>
                                <li>
                                <div class="row opss">
                                <div class="col-md-9">
                                <div class="answer op2 ' . $ans22 . ' ' . $answer_hover . '" onclick="pollOptionsel(' . $c->id . ', 2, ' . $isHas . ', ' . $c->lock_activity . ')">
                                    <span>
                                        <span class="right-answer option-two">b</span>' . $quiz->option_b . '</span>
                                        <span  style="visibility: ' . $ans2 . '" class="answer-checkmark ans2' . $c->id . '"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </div>
                                </div>';
                                if (isset($quiz->op_img2) && $quiz->op_img2) {
                                    $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img2 . '" /></div>';
                                }
                                $data .= '</div>
                                </li>';
                                if ($quiz->option_c) {
                                    $data .= '<li>
                                <div class="row opss">
                                <div class="col-md-9">
                                <div class="answer op3 ' . $ans33 . ' ' . $answer_hover . '" onclick="pollOptionsel(' . $c->id . ', 3, ' . $isHas . ', ' . $c->lock_activity . ')">
                                    <span>
                                        <span class="right-answer option-three">c</span>' . $quiz->option_c . '</span>
                                        <span  style="visibility: ' . $ans3 . '" class="answer-checkmark ans3' . $c->id . '"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </div>
                                </div>';
                                    if (isset($quiz->op_img3) && $quiz->op_img3) {
                                        $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img3 . '" /></div>';
                                    }
                                    $data .= '</div>
                                </li>';
                                }
                                if ($quiz->option_d) {
                                    $data .= '<li>
                                <div class="row opss">
                                <div class="col-md-9">
                                <div class="answer op4 ' . $ans44 . ' ' . $answer_hover . '" onclick="pollOptionsel(' . $c->id . ', 4, ' . $isHas . ', ' . $c->lock_activity . ')">
                                    <span>
                                        <span class="right-answer option-four">d</span>' . $quiz->option_d . '</span>
                                        <span  style="visibility: ' . $ans4 . '" class="answer-checkmark ans4' . $c->id . '"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </div>
                                </div>';
                                    if (isset($quiz->op_img4) && $quiz->op_img4) {
                                        $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img4 . '" /></div>';
                                    }
                                    $data .= '</div>
                                </li>';
                                }
                                $data .= '</ul>';

                            if ($isHas == 0) {
                                $data .= '<button class="quiz-answer-submit option_submit" data-id="' . $c->id . '" data-type="2" data-op="0" id="qs-' . $c->id . '">
                                            Submit
                                          </button>';
                            }

                            }
                            $data .= '</div>
                        </div>';
                        }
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
                            $per1 = round($per1);
                        }
                        if ($poll2 > 0) {
                            $per2 = ($poll2 / count(collect($qq))) * 100;
                            $per2 = round($per2);
                        }
                        if ($poll3 > 0) {
                            $per3 = ($poll3 / count(collect($qq))) * 100;
                            $per3 = round($per3);
                        }
                        if ($poll4 > 0) {
                            $per4 = ($poll4 / count(collect($qq))) * 100;
                            $per4 = round($per4);
                        }

                        $data .= '<div class="content-guestlisten-song-area" id="content-id_' . $c->id . '" style="background-color: #' . $c->color . ';">
                        <div class="listen-song-content">
                            <div class="hero-listen-content-header">
                                <div class="user-respons-and-question">
                                    <button class="user_poll" data-bs-toggle="collapse" data-bs-target="#collapseExample1' . $c->id . '">User Responses</button>
                                    <button class="user_poll" data-bs-toggle="collapse" data-bs-target="#collapseExample2' . $c->id . '">Question</button>';
                        if ($quiz->quiz_type == 1) {
                            $data .= '<button class="user_poll" data-bs-toggle="collapse" data-bs-target="#collapseExample3' . $c->id . '">Question Summary</button>';
                        }
                        $data .= '</div>
                        <div class="tooltip-container" id="tooltip' . $c->id . '">
                         <div class="tooltip-text" id="tooltipText' . $c->id . '">
                        <span></span>
                        </div>
                        </div>
                         <label style="color: #CCCCCC; margin-top: 2px; margin-right: 10px; cursor: pointer" onclick="openContentqrlink(' . $c->id . ')" data-bs-toggle="modal" data-bs-target="#shareScreen2"><i class="fa fa-link"></i></label>
                        <label style="color: #CCCCCC; margin-top: 2px; margin-right: 10px">#&nbsp;'.$c->indexing.'</label>
                                    <label class="switch">
                                        <input type="checkbox" ' . $status . ' class="switch_c" data-id="' . $c->id . '">
                                        <span class="slider round"></span>
                                    </label>
                                    <button class="hero-listen-content-btn2" id="btnGroupDrop' . $c->id . '" data-bs-toggle="dropdown">
                                    <img src="' . url('assets/images/content-guest/three-dot.svg') . '" alt="">
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $c->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                                    <a class="dropdown-item con_ed2" data-id="' . $c->id . '" href="#"><i class="fa-solid fa-pen-to-square"></i>
                                                    Edit</a>
                                        <a class="dropdown-item post_del" onClick="contentDel(' . $c->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                            Delete</a>
                                            <a class="dropdown-item switch_a" href="#!" data-id="' . $c->id . '"><i class="fa-solid fa-eye"></i> Answer Show/Hide</a>
                                            <a class="dropdown-item switch_h" href="#!" data-id="' . $c->id . '"><i class="fa-solid fa-lock"></i> Lock <label class="switch">
                                        <input type="checkbox" ' . $status2 . ' class="switch_hh" data-id="' . $c->id . '">
                                        <span class="slider round"></span>
                                    </label></a>
                                                    <div class="dot-layout">
                                                    <span class="color-dot dot0" onClick="changeColor2(' . $c->id . ', 1)"></span>
                                                    <span class="color-dot dot1" onClick="changeColor2(' . $c->id . ', 2)"></span>
                                                    <span class="color-dot dot2" onClick="changeColor2(' . $c->id . ', 3)"></span>
                                                    <span class="color-dot dot3" onClick="changeColor2(' . $c->id . ', 4)"></span>
                                                    <span class="color-dot dot4" onClick="changeColor2(' . $c->id . ', 5)"></span>
                                                    </div>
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
                        $img1 = 'https://cdn-icons-png.flaticon.com/512/12702/12702749.png';
                        $img2 = 'https://cdn-icons-png.flaticon.com/512/12702/12702749.png';
                        $img3 = 'https://cdn-icons-png.flaticon.com/512/12702/12702749.png';
                        $img4 = 'https://cdn-icons-png.flaticon.com/512/12702/12702749.png';
                        if ($quiz->anwser == 1) {

                            $ck11 = 'checked';
                            $img1 = 'https://cdn-icons-png.flaticon.com/512/14035/14035695.png';
                        }
                        if ($quiz->anwser == 2) {

                            $ck22 = 'checked';
                            $img2 = 'https://cdn-icons-png.flaticon.com/512/14035/14035695.png';
                        }
                        if ($quiz->anwser == 3) {

                            $ck33 = 'checked';
                            $img3 = 'https://cdn-icons-png.flaticon.com/512/14035/14035695.png';
                        }
                        if ($quiz->anwser == 4) {

                            $ck44 = 'checked';
                            $img4 = 'https://cdn-icons-png.flaticon.com/512/14035/14035695.png';
                        }

                        $data .= '<div class="question-and-answer collapse" id="collapseExample2' . $c->id . '">
                        <div class="question">
                            <span class="qus_qus" data-id="' . $c->id . '" >' . $quiz->question . '</span>
                        </div>';
                        if ($c->content) {
                            $data .= '<img class="poll_img image" data-img="' . $c->content . '" src="' . $c->content . '" alt="" >';
                        }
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
                            $data .= '<div class="row opss">
                            <div class="col-md-9"><label for="check-b" style="width: 100%;">
                            <div class="answer-b ans-hover">
                                <div class="ans-main-content">
                                    <span class="right-answer option-one">a</span>
                                    <span class="ans-content-a ops-a" data-id="' . $c->id . '">' . $quiz->option_a . '</span>
                                </div>
                                <!-- <input type="radio" name="checkboxGroup' . $c->id . '" onclick="quizOpsupdate(' . $c->id . ', 1)" value="1" class="ans-check" ' . $ck11 . '> -->
                            </div></label></div>';
                            if (isset($quiz->op_img1) && $quiz->op_img1) {
                                $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img1 . '" /></div>';
                            }
                            $data .= '</div>';
                        }
                        if ($quiz->option_b) {
                            $data .= '<div class="row opss">
                            <div class="col-md-9"><label for="check-b" style="width: 100%;">
                            <div class="answer-b ans-hover">
                                <div class="ans-main-content">
                                    <span class="right-answer option-two">b</span>
                                    <span class="ans-content-a ops-b" data-id="' . $c->id . '">' . $quiz->option_b . '</span>
                                </div>
                                <!-- <input type="radio" name="checkboxGroup' . $c->id . '" onclick="quizOpsupdate(' . $c->id . ', 2)" value="2" class="ans-check" ' . $ck22 . '> -->
                            </div></label></div>';
                            if (isset($quiz->op_img2) && $quiz->op_img2) {
                                $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img2 . '" /></div>';
                            }
                            $data .= '</div>';
                        }
                        if ($quiz->option_c) {
                            $data .= '<div class="row opss">
                            <div class="col-md-9"><label for="check-c" style="width: 100%;">
                                <div class="answer-c ans-hover">
                                    <div class="ans-main-content">
                                        <span class="right-answer option-three">c</span>
                                        <span class="ans-content-a ops-c" data-id="' . $c->id . '">' . $quiz->option_c . '</span>
                                    </div>
                                    <!-- <input type="radio" name="checkboxGroup' . $c->id . '" onclick="quizOpsupdate(' . $c->id . ', 3)" value="3" class="ans-check" ' . $ck33 . '> -->
                                </div></label></div>';
                            if (isset($quiz->op_img3) && $quiz->op_img3) {
                                $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img3 . '" /></div>';
                            }
                            $data .= '</div>';
                        }
                        if ($quiz->option_d) {
                            $data .= '<div class="row opss">
                            <div class="col-md-9"><label for="check-d" style="width: 100%;">
                                <div class="answer-d ans-hover">
                                    <div class="ans-main-content">
                                        <span class="right-answer option-four">d</span>
                                        <span class="ans-content-a ops-d" data-id="' . $c->id . '">' . $quiz->option_d . '</span>
                                    </div>
                                    <!-- <input type="radio" name="checkboxGroup' . $c->id . '" onclick="quizOpsupdate(' . $c->id . ', 4)" value="4" class="ans-check" ' . $ck44 . '> -->
                                </div></label></div>';
                            if (isset($quiz->op_img4) && $quiz->op_img4) {
                                $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img4 . '" /></div>';
                            }
                            $data .= '</div>';
                        }
                        $data .= '</div>';


                        $data .= '<div class="collapse show" id="collapseExample3' . $c->id . '">
                        <div class="question2 mt-3">
                            <span class="qus_qus" data-id="' . $c->id . '" >' . $quiz->question . '</span>
                        </div>
                        <div class="poll-summery">
                                        <div class="summary_layout mt-5">
                                        <div class="options">
                                            <div class="row"><div class="options_per" id="qa-' . $c->id . '">' . $per1 . '% (' . $poll1 . ')</div> <img class="quiz-ans-img quiz-ans-' . $c->id . '" src="' . $img1 . '" style="width: 50px"> </div>
                                            <div class="option_a" id="qha-' . $c->id . '" style="height: ' . $per1 + 150 . 'px;';
                        if (isset($quiz->op_img1) && $quiz->op_img1) {
                            $data .= 'background-image: url(' . $quiz->op_img1 . ')';
                        }
                        $data .= '">';
                        $data .= '</div>
                                            <div class="options_text">' . $quiz->option_a . '</div>
                                        </div>
                                        <div class="options">
                                            <div class="row"><div class="options_per" id="qb-' . $c->id . '">' . $per2 . '% (' . $poll2 . ')</div> <img class="quiz-ans-img quiz-ans-' . $c->id . '" src="' . $img2 . '" style="width: 50px"> </div>
                                            <div class="option_b" id="qhb-' . $c->id . '" style="height: ' . $per2 + 150 . 'px;';
                        if (isset($quiz->op_img2) && $quiz->op_img2) {
                            $data .= 'background-image: url(' . $quiz->op_img2 . ')';
                        }
                        $data .= '">';
                        $data .= '</div>
                                            <div class="options_text">' . $quiz->option_b . '</div>
                                        </div>';
                        if ($quiz->option_c) {
                            $data .= '<div class="options">
                                            <div class="row"><div class="options_per" id="qc-' . $c->id . '">' . $per3 . '% (' . $poll3 . ')</div> <img class="quiz-ans-img quiz-ans-' . $c->id . '" src="' . $img3 . '" style="width: 50px"> </div>
                                            <div class="option_c" id="qhc-' . $c->id . '" style="height: ' . $per3 + 150 . 'px;';
                            if (isset($quiz->op_img3) && $quiz->op_img3) {
                                $data .= 'background-image: url(' . $quiz->op_img3 . ')';
                            }
                            $data .= '">';
                            $data .= '</div>
                                            <div class="options_text">' . $quiz->option_c . '</div>
                                        </div>';
                        }
                        if ($quiz->option_d) {
                            $data .= '<div class="options">
                                            <div class="row"><div class="options_per" id="qd-' . $c->id . '">' . $per4 . '% (' . $poll4 . ')</div> <img class="quiz-ans-img quiz-ans-' . $c->id . '" src="' . $img4 . '" style="width: 50px"> </div>
                                            <div class="option_d" id="qhd-' . $c->id . '" style="height: ' . $per4 + 150 . 'px;';
                            if (isset($quiz->op_img4) && $quiz->op_img4) {
                                $data .= 'background-image: url(' . $quiz->op_img4 . ')';
                            }
                            $data .= '">';
                            $data .= '</div>
                                            <div class="options_text">' . $quiz->option_d . '</div>
                                        </div>';
                        }
                        $data .= ' </div>';
                        $data .= '</div>';
                        $data .= '
                        </div>
                        </div>
                        </div>';
                    } else {
                        if ($c->status == 1) {
                            $time = $this->calculateTime($quiz->quiz_time);
                            $qq = DB::table('space_quizzes')
                                ->where('uid', $uid)
                                ->where('cid', $c->id)->first();
                            $qqs = ($qq == null) ? 'Start Your Quiz' : 'Quiz Submited';
                            $has = ($qq == null) ? 0 : 1;
                            if ($c->lock_activity == 1) {
                                $qqs .= ' <i class="fa fa-lock" aria-hidden="true"></i>';
                            }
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

                            if ($qq != null) {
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

                            $data .= '<div class="content-guestlisten-song-area" style="background-color: #' . $c->color . ';">
                        <div class="listen-song-content">
                            <div class="hero-listen-content-header">
                                <div class="quiz-area">
                                    <button class="quiz-main-area" onclick="openQuiz(' . $c->id . ', ' . $quiz->quiz_time . ', ' . $has . ', ' . $c->lock_activity . ')">
                                        <div class="quiz-left-area">
                                            <span>' . $qqs . '</span>
                                        </div>
                                        <div class="quiz-right-area">
                                            <span><i class="fa-regular fa-clock"></i> ' . $time['minutes'] . ' Min ' . $time['seconds'] . ' seconds</span>
                                        </div>
                                    </button>
                                </div>
                                <button class="hero-listen-content-btn2">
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
                                            <span><i class="fa-regular fa-clock"></i> <span id="timer' . $c->id . '" data-has="0" style="display: inline-block"> 0h ' . $time['minutes'] . ' m ' . $time['seconds'] . ' s</span></span>
                                        </div>
                                    </div>
                                </div>';
                                if ($isHas == 0) {
                                    $data .= '<button class="quiz-answer-submit option_submit" data-id="' . $c->id . '" data-type="1" data-op="0" id="qs-' . $c->id . '">
                                            Submit
                                          </button>';
                                }
                                $data .= '</div>
                            <span class="question">
                            ' . $quiz->question . '
                            </span>';
                                if ($c->content) {
                                    $data .= '<img class="poll_img image" data-img="' . $c->content . '" src="' . $c->content . '" alt="" >';
                                }
                                $data .= '
                            <ul class="answer-list">
                            <li>
                                <div class="row opss">
                                <div class="col-md-9">
                                <div class="answer op1 ' . $ans11 . ' ' . $answer_hover . '" onclick="quizOptionsel(' . $c->id . ', 1, ' . $isHas . ')">
                                    <span>
                                        <span class="right-answer option-one">a</span>' . $quiz->option_a . '</span>
                                        <span  style="visibility: ' . $ans1 . '" class="answer-checkmark ans1' . $c->id . '"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </div>
                                </div>';
                                if (isset($quiz->op_img1) && $quiz->op_img1) {
                                    $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img1 . '" /></div>';
                                }
                                $data .= '</div>
                                </li>
                                <li>
                                <div class="row opss">
                                <div class="col-md-9">
                                <div class="answer op2 ' . $ans22 . ' ' . $answer_hover . '" onclick="quizOptionsel(' . $c->id . ', 2, ' . $isHas . ')">
                                    <span>
                                        <span class="right-answer option-two">b</span>' . $quiz->option_b . '</span>
                                        <span  style="visibility: ' . $ans2 . '" class="answer-checkmark ans2' . $c->id . '"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </div>
                                </div>';
                                if (isset($quiz->op_img2) && $quiz->op_img2) {
                                    $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img2 . '" /></div>';
                                }
                                $data .= '</div>
                                </li>';
                                if ($quiz->option_c) {
                                    $data .= '<li>
                                <div class="row opss">
                                <div class="col-md-9">
                                <div class="answer op3 ' . $ans33 . ' ' . $answer_hover . '" onclick="quizOptionsel(' . $c->id . ', 3, ' . $isHas . ')">
                                    <span>
                                        <span class="right-answer option-three">c</span>' . $quiz->option_c . '</span>
                                        <span  style="visibility: ' . $ans3 . '" class="answer-checkmark ans3' . $c->id . '"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </div>
                                </div>';
                                    if (isset($quiz->op_img3) && $quiz->op_img3) {
                                        $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img3 . '" /></div>';
                                    }
                                    $data .= '</div>
                                </li>';
                                }
                                if ($quiz->option_d) {
                                    $data .= '<li>
                                <div class="row opss">
                                <div class="col-md-9">
                                <div class="answer op4 ' . $ans44 . ' ' . $answer_hover . '" onclick="quizOptionsel(' . $c->id . ', 4, ' . $isHas . ')">
                                    <span>
                                        <span class="right-answer option-four">d</span>' . $quiz->option_d . '</span>
                                        <span  style="visibility: ' . $ans4 . '" class="answer-checkmark ans4' . $c->id . '"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </div>
                                </div>';
                                    if (isset($quiz->op_img4) && $quiz->op_img4) {
                                        $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img4 . '" /></div>';
                                    }
                                    $data .= '</div>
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
                                <textarea id="quiz_short-' . $c->id . '" data-id="' . $c->id . '" rows="3" placeholder="Write your answer" style="width: 100%" required="required" ' . $disa . '>' . $answer_text . '</textarea>
                            </span>
                        </div>
                        </div>';
                            }
                        }
                    }
                }
            }

            $main_class = 'listen-song-area';
            $img_size = 'width:330px; height:180px; ';
            if ($c->layout_size == 1) {
                $main_class = 'listen-song-area2';
                $img_size = 'width: 220px; height:180px; ';
            }
            if ($c->status == 1 || $uid == $c->uid) {
                $p = DB::table('space_post')
                    ->leftJoin('hub_users', 'hub_users.id', '=', 'space_post.uid')
                    ->leftJoin('hub_space', 'hub_space.id', '=', 'space_post.sid')
                    ->where('space_post.cid', $c->id)
                    ->select('space_post.*', 'hub_users.name', 'hub_users.profile', 'hub_space.like_btn', 'hub_space.comment', 'hub_space.rating', 'hub_space.check_btn', 'hub_space.check_value', 'hub_space.thr_id')
                    ->orderBy('id', 'asc')
                    ->get();
                $data .= '<div class="post_hero" id="post_hero_' . $c->id . '">';
                foreach ($p as $r) {
                    $cc = DB::table('post_like')->where('post_id', $r->id)->where('uid', $uid)->where('type', 1)->count();
                    $like_c = ($cc) ? 'fa-solid' : 'fa-regular';
                    $type = ($cc) ? '0' : '1';
                    $image = ($r->image) ? '<img class="image2" data-id="' . $r->id . '" data-img="' . $r->image . '" src="' . asset($r->image) . '" alt="Image" style="border-radius:8px">' : '<img class="no_image" data-id="' . $r->id . '" data-sub="' . $r->subject . '" data-desc="' . $r->description . '" data-img="' . $r->image . '" src="/assets/space/images/placeholder.png" alt="Image" style="object-fit: none; width:100%;">';
                    //$pp = ($r->profile) ? $r->profile : 'https://roznahub.com/images/profile/download.png';
                    $uuname = ($s->username == 1) ? $r->name : 'Anonymous';
                    $pp = ($r->profile) ? '<img class="circle-img" src="' . asset($c->profile) . '" width="30" height="30"> ' : '<span>' . $this->getFirstLatter($uuname) . '</span>';
                    $l = DB::table('post_like')->where('post_id', $r->id)->where('type', 1)->count();
                    $like = ($l) ? '<span id="l-' . $r->id . '">' . $l . '</span>' : '<span id="l-' . $r->id . '">0</span>';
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
                <div class="' . $main_class . '" id="post_' . $r->id . '" style="background-color: #' . $r->color . ';">
                                    <div class="listen-song-content">
                                    <div class="hero-listen-content-header">
                                        <div class="lishen-song-header">
                                            ' . $pp . '
                                            <span>' . $uuname . '</span>
                                            <span>' . $this->timeAgo($r->create_at) . '</span>
                                        </div>';
                    if ($uid == $c->uid || $uid == $r->uid && $uid > 0) {
                        $data .= '<button class="hero-listen-content-btn2" id="btnGroupDrop' . $r->id . '" data-bs-toggle="dropdown">
                                            <img src="' . url('assets/images/content-guest/three-dot.svg') . '" alt="">
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $r->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                                <a class="dropdown-item post_ed" data-id="' . $r->id . '" data-sub="' . $r->subject . '" data-desc="' . $r->description . '" data-img="' . $r->image . '" data-video="' . $r->video . '" href="#"><i class="fa-solid fa-pen-to-square"></i>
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
                                        <div class="song-images"  style="' . $img_size . 'box-sizing:border-box">
                                        ' . $image . '
                                        </div>
                                        <span class="song-description-title">
                                        Description
                                        </span>
                                        <span class="song-description">
                                        ' . $r->description . '
                                        </span>
                                        <div class="like-and-review">
                                            <span class="like" id="like-' . $r->id . '">';
                    if ($r->like_btn) {
                        // $data .= '<i class="' . $like_c . ' fa-thumbs-up" data-id="' . $r->id . '" data-type="' . $type . '"></i> ' . $l;
                        if ($type == 0) {
                            $data .= '<img class="fa-thumbs-up" data-id="' . $r->id . '" data-like="' . $l . '" data-type="' . $type . '" src="/assets/space/images/like.png">' . $like;
                        } else {
                            $data .= '<img class="fa-thumbs-up" data-id="' . $r->id . '" data-like="' . $l . '" data-type="' . $type . '" src="/assets/space/images/unlike.png">' . $like;
                        }
                    }
                    $data .= '</span>
                    <div id="reaction-container-' . $r->id . '"></div>
                                            <span class="review" id="review-' . $r->id . '">';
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
                                                <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',2)"></i>
                                                <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',3)"></i>
                                                <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',4)"></i>
                                                <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',5)"></i>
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
                                        <div class="review-status" id="score-' . $r->id . '">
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

                        $data .= '<div class="post-comments cm_' . $r->id . '" id="myDiv">';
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
                                <span class="usertwo-chat-content">';
                                if ($cm->type == 2) {
                                    $data .= '<img src="' . $cm->comment . '">';
                                } else {
                                    $data .= $cm->comment;
                                }
                                $data .= '</span>
                            <span class="usertwo-images">
                            <img style="cursor:pointer" class="comment_edit_delete_button" id="btnGroupDrop' . $cm->id . '" data-bs-toggle="dropdown" src="' . url('assets/images/rozna-space-page-six/three-dot.svg') . '"
                                    alt="" onclick="comDelOption(' . $cm->id . ')">
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $cm->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                            <a class="dropdown-item dropdown-item2"  onclick="edit_comment(' . $cm->id . ', ' . $comment . ')" href="#"><i class="fa-solid fa-pen-to-square"></i>
                                                Edit</a>
                                            <a class="dropdown-item dropdown-item2" onclick="delete_comment(' . $cm->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                                Delete</a>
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
                            <span class="user-chat-content">';
                                if ($cm->type == 2) {
                                    $data .= '<img src="' . $cm->comment . '">';
                                } else {
                                    $data .= $cm->comment;
                                }
                                $data .= '</span>';
                                if ($c->uid == $uid) {
                                    $data .= '<span class="usertwo-images">
                            <img style="cursor:pointer" class="comment_edit_delete_button" id="btnGroupDrop' . $cm->id . '" data-bs-toggle="dropdown" src="' . url('assets/images/rozna-space-page-six/three-dot.svg') . '"
                                    alt="" onclick="comDelOption(' . $cm->id . ')">
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $cm->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                            <a class="dropdown-item dropdown-item2"  onclick="edit_comment(' . $cm->id . ', ' . $comment . ')" href="#"><i class="fa-solid fa-pen-to-square"></i>
                                                Edit</a>
                                            <a class="dropdown-item dropdown-item2" onclick="delete_comment(' . $cm->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                                Delete</a>
                                    </div>
                            </span>';
                                }
                                $data .= '</div>';
                            }
                        }
                        $data .= '</div>';

                        $data .= '<div class="write-msg-area">
                                            <input type="text" class="write-msg" id="comment_text-' . $r->id . '" placeholder="Type Your message here">
                                            <button class="attachment" onclick="commentSend2(' . $r->id . ')">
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
            $data .= '</div>';
        }

        return compact('data', 'con');
    }

    public function load_full_content(Request $request)
    {
        $uid = Auth::user()->uid;
        $u = User::find(Auth::id());
        $u->space_data = 0;
        $u->space_data_type = 0;
        $u->update();
        $c = DB::table('space_content')
            ->leftJoin('hub_users', 'hub_users.id', '=', 'space_content.uid')
            ->leftJoin('hub_space', 'hub_space.id', '=', 'space_content.sid')
            ->where('space_content.id', $request->id)
            ->select('space_content.*', 'hub_users.name', 'hub_users.profile', 'hub_space.like_btn', 'hub_space.comment', 'hub_space.rating', 'hub_space.check_btn', 'hub_space.check_value', 'hub_space.thr_id')
            ->orderBy('id', 'asc')
            ->first();
        if($request->newC){
            $data = '<div class="content-guestlisten-song-area" id="content-id_' . $c->id . '" style="background-color: #' . $c->color . ';">';
        }else{
            $data = '';
        }
        if ($c != null) {
            $s = Space::find($c->sid);
            $content = '';
            $status = ($c->status == 1) ? 'checked' : '';
            $status2 = ($c->lock_activity == 1) ? 'checked' : '';
            $status3 = ($c->layout_size == 1) ? 'checked' : '';
            $uname = ($s->username == 1) ? $c->name : 'Anonymous';
            $ppp = ($c->profile) ? '<img class="circle-img" src="' . asset($c->profile) . '" width="30" height="30"> ' : '<span>' . $this->getFirstLatter($uname) . '</span>';

            if ($c->type == 1) {
                $content = ($c->content) ? '<img class="image" data-img="' . $c->content . '" src="' . $c->content . '" alt="" >' : '<img class="no_image2"  data-type="' . $c->type . '" data-con="' . $c->content . '" data-id="' . $c->id . '"  data-img="' . $c->content . '" src="/assets/space/images/placeholder.png" alt="Image" style="object-fit: none;">';
            }

            if ($c->type == 2) {
                $content = '<iframe class="youtube_player" src="https://www.youtube.com/embed/' . $c->content . '" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen=""></iframe>';
            }

            if ($c->type == 3) {
                //$content = '<img class="ppt_btn" src="https://freepowerpointtemplates.com/wp-content/uploads/PowerPoint-Logo-Cover-FreePowerPointTemplates-580x320.png" alt="Content" data-bs-toggle="modal" data-bs-target="#ppt_modal" data-id="' . $c->content . '">';
                $content = '<iframe id="i-' . $c->id . '" class="youtube_player" src="https://view.officeapps.live.com/op/embed.aspx?src=' . asset($c->content) . '&embedded=true"></iframe>';
            }

            if ($c->type == 6) {
                $extension = pathinfo($c->content, PATHINFO_EXTENSION);
                if ($extension == 'pdf') {
                    $content = '<iframe id="i-' . $c->id . '" class="youtube_player" src="https://docs.google.com/gview?url=' . asset($c->content) . '&embedded=true"></iframe>';
                } else {
                    $content = '<iframe id="i-' . $c->id . '" class="youtube_player" src="https://view.officeapps.live.com/op/embed.aspx?src=' . asset($c->content) . '&embedded=true"></iframe>';
                }
            }

            if ($c->type == 7) {
                $content = '<div class="word_cloud" id="word-canvas-' . $c->id . '"></div>';
            }

            if ($c->type == 8) {
                $writing = '';
                $w = DB::table('space_writings')->where('cid', $c->id)->get();
                foreach ($w as $wr) {
                    $writing .= '
                    <div class="col-md-4 mb-3">
                        <div class="msg_box">
                            ' . $wr->content . '
                        </div>
                    </div>
                    ';
                }
                $content = '<div class="writing_layout" id="writing_layout-' . $c->id . '">
                                <div class="response">
                                    ' . count(collect($w)) . ' Responses
                                </div>
                                <div class="row animated-bg">' . $writing . '</div>
                        </div>';
            }

            if ($c->type == 9) {
                $content .= '<div class="rc p-1">';
                //$w = DB::table('space_scales')->where('cid', $c->id)->get();
                $wuu = DB::table('space_scale_data')->where('cid', $c->id)->where('uid', Auth::user()->uid)->where('status', 1)->count();
                if ($wuu > 0) {
                    $w = DB::table('space_scales')->where('cid', $c->id)->orderBy('scale', 'desc')->get();
                } else {
                    $w = DB::table('space_scales')->where('cid', $c->id)->get();
                }
                foreach ($w as $wr) {
                    // $wd = DB::table('space_scale_data')->where('scale_id', $wr->id)->sum('scale');
                    $wc = DB::table('space_scale_data')->where('scale_id', $wr->id)->count();
                    $wu = DB::table('space_scale_data')->where('scale_id', $wr->id)->where('uid', Auth::user()->uid)->first();
                    $sc = 0;
                    $count = '';
                    $pre = 0;
                    $min = 0;
                    $max = 5;
                    $red = 'disabled';
                    //if($wd > 0 && $wuu > 0){
                    if ($wuu > 0) {
                        $sc = $wr->scale;
                        // $pre = ($sc - 1) / (5 - 1) * 100;
                        $pre = ($sc - $min) / ($max - $min) * 100;
                        $count = '(' . $wc . ')';
                    } elseif ($wu != null) {
                        $sc = $wu->scale;
                        $pre = ($sc - $min) / ($max - $min) * 100;
                    }
                    if ($wuu == 0) {
                        $red = '';
                    }
                    if($uid == $c->uid){
                        $red = 'disabled';
                    }
                    $content .= '
                    <div class="range-layout-main">
                        <div class="range-layout">
                            <div class="range-container mt-4">
                                <div class="progress-track"></div>
                                <div class="progress-fill" id="progressFill-' . $wr->id . '" style="background: ' . $wr->color . '; width: ' . $pre . '%"></div>
                                <span id="rangeValue-' . $wr->id . '" class="range-value" style="background: ' . $wr->color . '; left: calc(' . $pre . '% + 8px)">' . $sc . '</span>
                                <input type="range" class="form-range" id="customRange" min="0" max="5" value="' . $sc . '"
                                    oninput="updateValue(this, ' . $wr->id . ')" data-id="' . $wr->id . '" ' . $red . '>

                            </div>
                            <h2 class="mb-5">' . $wr->name . '</h2>
                        </div>
                        <div class="range-layout-count">' . $count . '</div>
                    </div>
                        ';
                }
                if ($wuu == 0) {
                    $content .= '
                <div class="day-and-week-header-right" style="display: flex; justify-content: center">
                        <button type="button" class="save-btn" onclick="updateValue2(' . $c->id . ')">Submit</button>
                    </div>';
                }
                $content .= ' </div>';
            }

            if ($c->type < 4 || 5 < $c->type) {
                if ($c->status == 1 || $uid == $c->uid) {
                    $data .= '
                        <div class="listen-song-content">
                            <div class="hero-listen-content-header">
                                <div class="lishen-song-header">
                                ' . $ppp . '
                                    <span>' . $uname . '</span>
                                    <span>' . $this->timeAgo($c->created_at) . '</span>
                                </div>';
                    if ($uid == $c->uid && $uid > 0) {
                        $data .= '
                         <div class="tooltip-container" id="tooltip' . $c->id . '">
                         <div class="tooltip-text" id="tooltipText' . $c->id . '">
                        <span></span>
                        </div>
                        </div>
                         <label style="color: #CCCCCC; margin-top: 2px; margin-right: 10px">#&nbsp;'.$c->indexing.'</label>
                        <label class="switch">
                            <input type="checkbox" ' . $status . ' class="switch_c" data-id="' . $c->id . '">
                            <span class="slider round"></span>
                        </label>
                        <button class="hero-listen-content-btn2" id="btnGroupDrop' . $c->id . '" data-bs-toggle="dropdown">
                            <img src="' . url('assets/images/content-guest/three-dot.svg') . '" alt="">
                        </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $c->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                        <a class="dropdown-item con_ed2" data-type="' . $c->type . '" data-con="' . $c->content . '" data-id="' . $c->id . '" href="#"><i class="fa-solid fa-pen-to-square"></i>
                                            Edit</a>
                                        <a class="dropdown-item post_del" onClick="contentDel(' . $c->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                            Delete</a>
                                        <a class="dropdown-item post_del" onClick="contentDel2(' . $c->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                            Contribute Delete</a>
                                             <a class="dropdown-item switch_h" href="#!" data-id="' . $c->id . '"><i class="fa-solid fa-lock"></i> Lock <label class="switch">
                                        <input type="checkbox" ' . $status2 . ' class="switch_hh" data-id="' . $c->id . '">
                                        <span class="slider round"></span>
                                    </label></a>';
                                    if ($c->type != 7 && $c->type != 8 && $c->type != 4 && $c->type != 5) {
                                    $data .= '
                                    <a class="dropdown-item switch_h" href="#!" data-id="' . $c->id . '"><i class="fa-solid fa-lock"></i> Contribution Resize <label class="switch">
                                        <input type="checkbox" ' . $status3 . ' class="switch_hhs" data-id="' . $c->id . '">
                                        <span class="slider round"></span>
                                    </label></a>';
                                    }
                                            $data .= '
                                            <div class="dot-layout">
                                                    <span class="color-dot dot0" onClick="changeColor2(' . $c->id . ', 1)"></span>
                                                    <span class="color-dot dot1" onClick="changeColor2(' . $c->id . ', 2)"></span>
                                                    <span class="color-dot dot2" onClick="changeColor2(' . $c->id . ', 3)"></span>
                                                    <span class="color-dot dot3" onClick="changeColor2(' . $c->id . ', 4)"></span>
                                                    <span class="color-dot dot4" onClick="changeColor2(' . $c->id . ', 5)"></span>
                                                    </div>
                                    </div>';
                    }
                    $data .= '</div>
                            <span class="song-description-title" data-id="' . $c->id . '">
                                Description
                            </span>
                            <span class="song-description">
                                ' . $c->description . '
                            </span>
                            <div class="song-images">
                                ' . $content . '
                            </div>
                        </div>
                    </div>';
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
                            $per1 = round($per1);;
                        }
                        if ($poll2 > 0) {
                            $per2 = ($poll2 / count(collect($qq))) * 100;
                            $per2 = round($per2);
                        }
                        if ($poll3 > 0) {
                            $per3 = ($poll3 / count(collect($qq))) * 100;
                            $per3 = round($per3);
                        }
                        if ($poll4 > 0) {
                            $per4 = ($poll4 / count(collect($qq))) * 100;
                            $per4 = round($per4);
                        }

                        $data .= '<div class="content-guestlisten-song-area" id="content-id_' . $c->id . '" style="background-color: #' . $c->color . ';">
                        <div class="listen-song-content">
                            <div class="hero-listen-content-header">
                                <div class="user-respons-and-question">
                                    <button class="user_poll" data-bs-toggle="collapse" data-bs-target="#collapseExample1' . $c->id . '">User Responses</button>
                                    <button class="user_poll" data-bs-toggle="collapse" data-bs-target="#collapseExample2' . $c->id . '">Poll</button>
                                    <button class="user_poll" data-bs-toggle="collapse" data-bs-target="#collapseExample3' . $c->id . '">Poll Summary</button>
                                </div>
                                <div class="tooltip-container" id="tooltip' . $c->id . '">
                         <div class="tooltip-text" id="tooltipText' . $c->id . '">
                        <span></span>
                        </div>
                        </div>
                         <label style="color: #CCCCCC; margin-top: 2px; margin-right: 10px">#&nbsp;'.$c->indexing.'</label>
                                <label class="switch">
                                        <input type="checkbox" ' . $status . ' class="switch_c" data-id="' . $c->id . '">
                                        <span class="slider round"></span>
                                    </label>
                                <button class="hero-listen-content-btn2" id="btnGroupDrop' . $c->id . '" data-bs-toggle="dropdown">
                                    <img src="' . url('assets/images/content-guest/three-dot.svg') . '" alt="">
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $c->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                                <a class="dropdown-item con_ed2" data-id="' . $c->id . '" href="#"><i class="fa-solid fa-pen-to-square"></i>
                                                    Edit</a>
                                        <a class="dropdown-item post_del" onClick="contentDel(' . $c->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                            Delete</a>
                                             <a class="dropdown-item switch_h" href="#!" data-id="' . $c->id . '"><i class="fa-solid fa-lock"></i> Lock <label class="switch">
                                        <input type="checkbox" ' . $status2 . ' class="switch_hh" data-id="' . $c->id . '">
                                        <span class="slider round"></span>
                                    </label></a>';
                                    if ($c->type != 7 && $c->type != 8 && $c->type != 4 && $c->type != 5) {
                                    $data .= '
                                    <a class="dropdown-item switch_h" href="#!" data-id="' . $c->id . '"><i class="fa-solid fa-lock"></i> Contribution Resize <label class="switch">
                                        <input type="checkbox" ' . $status3 . ' class="switch_hhs" data-id="' . $c->id . '">
                                        <span class="slider round"></span>
                                    </label></a>';
                                    }
                                            $data .= '
                                            <div class="dot-layout">
                                                    <span class="color-dot dot0" onClick="changeColor2(' . $c->id . ', 1)"></span>
                                                    <span class="color-dot dot1" onClick="changeColor2(' . $c->id . ', 2)"></span>
                                                    <span class="color-dot dot2" onClick="changeColor2(' . $c->id . ', 3)"></span>
                                                    <span class="color-dot dot3" onClick="changeColor2(' . $c->id . ', 4)"></span>
                                                    <span class="color-dot dot4" onClick="changeColor2(' . $c->id . ', 5)"></span>
                                                    </div>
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
                            <span class="qus_qus" data-id="' . $c->id . '" >' . $quiz->question . '</span>
                        </div>';
                        if ($c->content) {
                            $data .= '<div class="poll_imgs"><img class="poll_img image" data-img="' . $c->content . '" src="' . $c->content . '" alt="" ></div>';
                        }
                        $data .= '<div class="row opss">
                            <div class="col-md-9">
                            <label for="check-b" style="width: 100%;">
                        <div class="answer-b ans-hover">
                            <div class="ans-main-content">
                                <span class="right-answer option-one">a</span>
                                <span class="ans-content-a ops-a" data-id="' . $c->id . '">' . $quiz->option_a . '</span>
                            </div>
                        </div></label></div>';
                        if (isset($quiz->op_img1) && $quiz->op_img1) {
                            $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img1 . '" /></div>';
                        }
                        $data .= '</div>
                        <div class="row opss">
                            <div class="col-md-9">
                        <label for="check-b" style="width: 100%;">
                        <div class="answer-b ans-hover">
                            <div class="ans-main-content">
                                <span class="right-answer option-two">b</span>
                                <span class="ans-content-a ops-b" data-id="' . $c->id . '">' . $quiz->option_b . '</span>
                            </div>

                        </div></label></div>';
                        if (isset($quiz->op_img2) && $quiz->op_img2) {
                            $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img2 . '" /></div>';
                        }
                        $data .= '</div>';
                        if ($quiz->option_c) {
                            $data .= '<div class="row opss">
                            <div class="col-md-9"><label for="check-c" style="width: 100%;">
                                <div class="answer-c ans-hover">
                                    <div class="ans-main-content">
                                        <span class="right-answer option-three">c</span>
                                        <span class="ans-content-a ops-c" data-id="' . $c->id . '">' . $quiz->option_c . '</span>
                                    </div>

                                </div></label></div>';
                            if (isset($quiz->op_img3) && $quiz->op_img3) {
                                $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img3 . '" /></div>';
                            }
                            $data .= '</div>';
                        }
                        if ($quiz->option_d) {
                            $data .= '<div class="row opss">
                            <div class="col-md-9"><label for="check-d" style="width: 100%;">
                                <div class="answer-d ans-hover">
                                    <div class="ans-main-content">
                                        <span class="right-answer option-four">d</span>
                                        <span class="ans-content-a ops-d" data-id="' . $c->id . '" contenteditable>' . $quiz->option_d . '</span>
                                    </div>

                                </div></label></div>';
                            if (isset($quiz->op_img4) && $quiz->op_img4) {
                                $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img4 . '" /></div>';
                            }
                            $data .= '</div>';
                        }
                        $data .= '</div>';


                        $data .= '<div class="collapse show" id="collapseExample3' . $c->id . '">
                         <div class="question2 mt-3">
                            <span class="qus_qus" data-id="' . $c->id . '" >' . $quiz->question . '</span>
                        </div>
                        <div class="summary_layout mt-5">
                                        <div class="options">
                                            <div class="options_per" id="pa-' . $c->id . '">' . $per1 . '% (' . $poll1 . ')</div>
                                            <div class="option_a"  id="pha-' . $c->id . '" style="height: ' . $per1 + 150 . 'px;';
                        if (isset($quiz->op_img1) && $quiz->op_img1) {
                            $data .= 'background-image: url(' . $quiz->op_img1 . ')';
                        }
                        $data .= '">';
                        $data .= '</div>
                                            <div class="options_text">' . $quiz->option_a . '</div>
                                        </div>
                                        <div class="options">
                                            <div class="options_per" id="pb-' . $c->id . '">' . $per2 . '% (' . $poll2 . ')</div>
                                            <div class="option_b"  id="phb-' . $c->id . '" style="height: ' . $per2 + 150 . 'px;';
                        if (isset($quiz->op_img2) && $quiz->op_img2) {
                            $data .= 'background-image: url(' . $quiz->op_img2 . ')';
                        }
                        $data .= '">';
                        $data .= '</div>
                                            <div class="options_text">' . $quiz->option_b . '</div>
                                        </div>';
                        if ($quiz->option_c) {
                            $data .= '<div class="options">
                                            <div class="options_per" id="pc-' . $c->id . '">' . $per3 . '% (' . $poll3 . ')</div>
                                            <div class="option_c"  id="phc-' . $c->id . '" style="height: ' . $per3 + 150 . 'px;';
                            if (isset($quiz->op_img3) && $quiz->op_img3) {
                                $data .= 'background-image: url(' . $quiz->op_img3 . ')';
                            }
                            $data .= '">';
                            $data .= '</div>
                                            <div class="options_text">' . $quiz->option_c . '</div>
                                        </div>';
                        }
                        if ($quiz->option_d) {
                            $data .= '<div class="options">
                                            <div class="options_per" id="pd-' . $c->id . '">' . $per4 . '% (' . $poll4 . ')</div>
                                            <div class="option_d"  id="phd-' . $c->id . '" style="height: ' . $per4 + 150 . 'px;';
                            if (isset($quiz->op_img4) && $quiz->op_img4) {
                                $data .= 'background-image: url(' . $quiz->op_img4 . ')';
                            }
                            $data .= '">';
                            $data .= '</div>
                                            <div class="options_text">' . $quiz->option_d . '</div>
                                        </div>';
                        }
                        $data .= ' </div>';
                        $data .= '</div>';
                        $data .= '
                        </div>
                        </div>
                        </div>';
                    } else {
                        if ($c->status == 1) {
                            $qq = DB::table('space_polls')
                                ->where('uid', $uid)
                                ->where('cid', $c->id)->first();
                            $qqs = ($qq == null) ? 'Start Your Quiz' : 'Quiz Submited';
                            $has = ($qq == null) ? 0 : 1;
                            $lock = '';
                            if ($c->lock_activity == 1) {
                                $lock = '&nbsp;&nbsp; <i class="fa fa-lock" aria-hidden="true"></i>';
                            }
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

                            if ($qq != null) {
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
                            $data .= '<div class="content-guestlisten-song-area" style="background-color: #' . $c->color . ';">
                                <div class="listen-song-content">
                        <div class="hero-listen-content-header">
                            <div class="quiz-select-area">
                                <div class="quiz-main-area">
                                    Poll ' . $lock . '
                                </div>
                            </div>';
                            if ($isHas == 0) {
                                $data .= '<button class="quiz-answer-submit option_submit" data-id="' . $c->id . '" data-type="2" data-op="0" id="qs-' . $c->id . '">
                                            Submit
                                          </button>';
                            }
                            $data .= '</div>';
                            if ($c->lock_activity == 0) {
                                $data .= '<span class="question">
                        ' . $quiz->question . '
                        </span>';
                                if ($c->content) {
                                    $data .= '<img class="poll_img image" data-img="' . $c->content . '" src="' . $c->content . '" alt="" >';
                                }
                                $data .= '
                        <ul class="answer-list">
                                <li>
                                <div class="row opss">
                                <div class="col-md-9">
                                <div class="answer op1 ' . $ans11 . ' ' . $answer_hover . '" onclick="pollOptionsel(' . $c->id . ', 1, ' . $isHas . ', ' . $c->lock_activity . ')">
                                    <span>
                                        <span class="right-answer option-one">a</span>' . $quiz->option_a . '</span>
                                        <span  style="visibility: ' . $ans1 . '" class="answer-checkmark ans1' . $c->id . '"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </div>
                                </div>';
                                if (isset($quiz->op_img1) && $quiz->op_img1) {
                                    $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img1 . '" /></div>';
                                }
                                $data .= '</div>
                                </li>
                                <li>
                                <div class="row opss">
                                <div class="col-md-9">
                                <div class="answer op2 ' . $ans22 . ' ' . $answer_hover . '" onclick="pollOptionsel(' . $c->id . ', 2, ' . $isHas . ', ' . $c->lock_activity . ')">
                                    <span>
                                        <span class="right-answer option-two">b</span>' . $quiz->option_b . '</span>
                                        <span  style="visibility: ' . $ans2 . '" class="answer-checkmark ans2' . $c->id . '"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </div>
                                </div>';
                                if (isset($quiz->op_img2) && $quiz->op_img2) {
                                    $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img2 . '" /></div>';
                                }
                                $data .= '</div>
                                </li>';
                                if ($quiz->option_c) {
                                    $data .= '<li>
                                <div class="row opss">
                                <div class="col-md-9">
                                <div class="answer op3 ' . $ans33 . ' ' . $answer_hover . '" onclick="pollOptionsel(' . $c->id . ', 3, ' . $isHas . ', ' . $c->lock_activity . ')">
                                    <span>
                                        <span class="right-answer option-three">c</span>' . $quiz->option_c . '</span>
                                        <span  style="visibility: ' . $ans3 . '" class="answer-checkmark ans3' . $c->id . '"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </div>
                                </div>';
                                    if (isset($quiz->op_img3) && $quiz->op_img3) {
                                        $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img3 . '" /></div>';
                                    }
                                    $data .= '</div>
                                </li>';
                                }
                                if ($quiz->option_d) {
                                    $data .= '<li>
                                <div class="row opss">
                                <div class="col-md-9">
                                <div class="answer op4 ' . $ans44 . ' ' . $answer_hover . '" onclick="pollOptionsel(' . $c->id . ', 4, ' . $isHas . ', ' . $c->lock_activity . ')">
                                    <span>
                                        <span class="right-answer option-four">d</span>' . $quiz->option_d . '</span>
                                        <span  style="visibility: ' . $ans4 . '" class="answer-checkmark ans4' . $c->id . '"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </div>
                                </div>';
                                    if (isset($quiz->op_img4) && $quiz->op_img4) {
                                        $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img4 . '" /></div>';
                                    }
                                    $data .= '</div>
                                </li>';
                                }
                                $data .= '</ul>';
                            }
                            $data .= '</div>
                        </div>';
                        }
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
                            $per1 = round($per1);
                        }
                        if ($poll2 > 0) {
                            $per2 = ($poll2 / count(collect($qq))) * 100;
                            $per2 = round($per2);
                        }
                        if ($poll3 > 0) {
                            $per3 = ($poll3 / count(collect($qq))) * 100;
                            $per3 = round($per3);
                        }
                        if ($poll4 > 0) {
                            $per4 = ($poll4 / count(collect($qq))) * 100;
                            $per4 = round($per4);
                        }

                        $data .= '<div class="content-guestlisten-song-area" id="content-id_' . $c->id . '" style="background-color: #' . $c->color . ';">
                        <div class="listen-song-content">
                            <div class="hero-listen-content-header">
                                <div class="user-respons-and-question">
                                    <button class="user_poll" data-bs-toggle="collapse" data-bs-target="#collapseExample1' . $c->id . '">User Responses</button>
                                    <button class="user_poll" data-bs-toggle="collapse" data-bs-target="#collapseExample2' . $c->id . '">Question</button>';
                        if ($quiz->quiz_type == 1) {
                            $data .= '<button class="user_poll" data-bs-toggle="collapse" data-bs-target="#collapseExample3' . $c->id . '">Question Summary</button>';
                        }
                        $data .= '</div>
                        <div class="tooltip-container" id="tooltip' . $c->id . '">
                         <div class="tooltip-text" id="tooltipText' . $c->id . '">
                        <span></span>
                        </div>
                        </div>
                         <label style="color: #CCCCCC; margin-top: 2px; margin-right: 10px">#&nbsp;'.$c->indexing.'</label>
                                    <label class="switch">
                                        <input type="checkbox" ' . $status . ' class="switch_c" data-id="' . $c->id . '">
                                        <span class="slider round"></span>
                                    </label>
                                    <button class="hero-listen-content-btn2" id="btnGroupDrop' . $c->id . '" data-bs-toggle="dropdown">
                                    <img src="' . url('assets/images/content-guest/three-dot.svg') . '" alt="">
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $c->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                                    <a class="dropdown-item con_ed2" data-id="' . $c->id . '" href="#"><i class="fa-solid fa-pen-to-square"></i>
                                                    Edit</a>
                                        <a class="dropdown-item post_del" onClick="contentDel(' . $c->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                            Delete</a>
                                            <a class="dropdown-item switch_a" href="#!" data-id="' . $c->id . '"><i class="fa-solid fa-eye"></i> Answer Show/Hide</a>
                                            <a class="dropdown-item switch_h" href="#!" data-id="' . $c->id . '"><i class="fa-solid fa-lock"></i> Lock <label class="switch">
                                        <input type="checkbox" ' . $status2 . ' class="switch_hh" data-id="' . $c->id . '">
                                        <span class="slider round"></span>
                                    </label></a>
                                                    <div class="dot-layout">
                                                    <span class="color-dot dot0" onClick="changeColor2(' . $c->id . ', 1)"></span>
                                                    <span class="color-dot dot1" onClick="changeColor2(' . $c->id . ', 2)"></span>
                                                    <span class="color-dot dot2" onClick="changeColor2(' . $c->id . ', 3)"></span>
                                                    <span class="color-dot dot3" onClick="changeColor2(' . $c->id . ', 4)"></span>
                                                    <span class="color-dot dot4" onClick="changeColor2(' . $c->id . ', 5)"></span>
                                                    </div>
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
                        $img1 = 'https://cdn-icons-png.flaticon.com/512/12702/12702749.png';
                        $img2 = 'https://cdn-icons-png.flaticon.com/512/12702/12702749.png';
                        $img3 = 'https://cdn-icons-png.flaticon.com/512/12702/12702749.png';
                        $img4 = 'https://cdn-icons-png.flaticon.com/512/12702/12702749.png';
                        if ($quiz->anwser == 1) {

                            $ck11 = 'checked';
                            $img1 = 'https://cdn-icons-png.flaticon.com/512/14035/14035695.png';
                        }
                        if ($quiz->anwser == 2) {

                            $ck22 = 'checked';
                            $img2 = 'https://cdn-icons-png.flaticon.com/512/14035/14035695.png';
                        }
                        if ($quiz->anwser == 3) {

                            $ck33 = 'checked';
                            $img3 = 'https://cdn-icons-png.flaticon.com/512/14035/14035695.png';
                        }
                        if ($quiz->anwser == 4) {

                            $ck44 = 'checked';
                            $img4 = 'https://cdn-icons-png.flaticon.com/512/14035/14035695.png';
                        }

                        $data .= '<div class="question-and-answer collapse" id="collapseExample2' . $c->id . '">
                        <div class="question">
                            <span class="qus_qus" data-id="' . $c->id . '" >' . $quiz->question . '</span>
                        </div>';
                        if ($c->content) {
                            $data .= '<img class="poll_img image" data-img="' . $c->content . '" src="' . $c->content . '" alt="" >';
                        }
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
                            $data .= '<div class="row opss">
                            <div class="col-md-9"><label for="check-b" style="width: 100%;">
                            <div class="answer-b ans-hover">
                                <div class="ans-main-content">
                                    <span class="right-answer option-one">a</span>
                                    <span class="ans-content-a ops-a" data-id="' . $c->id . '">' . $quiz->option_a . '</span>
                                </div>
                                <!-- <input type="radio" name="checkboxGroup' . $c->id . '" onclick="quizOpsupdate(' . $c->id . ', 1)" value="1" class="ans-check" ' . $ck11 . '> -->
                            </div></label></div>';
                            if (isset($quiz->op_img1) && $quiz->op_img1) {
                                $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img1 . '" /></div>';
                            }
                            $data .= '</div>';
                        }
                        if ($quiz->option_b) {
                            $data .= '<div class="row opss">
                            <div class="col-md-9"><label for="check-b" style="width: 100%;">
                            <div class="answer-b ans-hover">
                                <div class="ans-main-content">
                                    <span class="right-answer option-two">b</span>
                                    <span class="ans-content-a ops-b" data-id="' . $c->id . '">' . $quiz->option_b . '</span>
                                </div>
                                <!-- <input type="radio" name="checkboxGroup' . $c->id . '" onclick="quizOpsupdate(' . $c->id . ', 2)" value="2" class="ans-check" ' . $ck22 . '> -->
                            </div></label></div>';
                            if (isset($quiz->op_img2) && $quiz->op_img2) {
                                $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img2 . '" /></div>';
                            }
                            $data .= '</div>';
                        }
                        if ($quiz->option_c) {
                            $data .= '<div class="row opss">
                            <div class="col-md-9"><label for="check-c" style="width: 100%;">
                                <div class="answer-c ans-hover">
                                    <div class="ans-main-content">
                                        <span class="right-answer option-three">c</span>
                                        <span class="ans-content-a ops-c" data-id="' . $c->id . '">' . $quiz->option_c . '</span>
                                    </div>
                                    <!-- <input type="radio" name="checkboxGroup' . $c->id . '" onclick="quizOpsupdate(' . $c->id . ', 3)" value="3" class="ans-check" ' . $ck33 . '> -->
                                </div></label></div>';
                            if (isset($quiz->op_img3) && $quiz->op_img3) {
                                $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img3 . '" /></div>';
                            }
                            $data .= '</div>';
                        }
                        if ($quiz->option_d) {
                            $data .= '<div class="row opss">
                            <div class="col-md-9"><label for="check-d" style="width: 100%;">
                                <div class="answer-d ans-hover">
                                    <div class="ans-main-content">
                                        <span class="right-answer option-four">d</span>
                                        <span class="ans-content-a ops-d" data-id="' . $c->id . '">' . $quiz->option_d . '</span>
                                    </div>
                                    <!-- <input type="radio" name="checkboxGroup' . $c->id . '" onclick="quizOpsupdate(' . $c->id . ', 4)" value="4" class="ans-check" ' . $ck44 . '> -->
                                </div></label></div>';
                            if (isset($quiz->op_img4) && $quiz->op_img4) {
                                $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img4 . '" /></div>';
                            }
                            $data .= '</div>';
                        }
                        $data .= '</div>';


                        $data .= '<div class="collapse show" id="collapseExample3' . $c->id . '">
                        <div class="question2 mt-3">
                            <span class="qus_qus" data-id="' . $c->id . '" >' . $quiz->question . '</span>
                        </div>
                        <div class="poll-summery">
                                        <div class="summary_layout mt-5">
                                        <div class="options">
                                            <div class="row"><div class="options_per" id="qa-' . $c->id . '">' . $per1 . '% (' . $poll1 . ')</div> <img class="quiz-ans-img quiz-ans-' . $c->id . '" src="' . $img1 . '" style="width: 50px"> </div>
                                            <div class="option_a" id="qha-' . $c->id . '" style="height: ' . $per1 + 150 . 'px;';
                        if (isset($quiz->op_img1) && $quiz->op_img1) {
                            $data .= 'background-image: url(' . $quiz->op_img1 . ')';
                        }
                        $data .= '">';
                        $data .= '</div>
                                            <div class="options_text">' . $quiz->option_a . '</div>
                                        </div>
                                        <div class="options">
                                            <div class="row"><div class="options_per" id="qb-' . $c->id . '">' . $per2 . '% (' . $poll2 . ')</div> <img class="quiz-ans-img quiz-ans-' . $c->id . '" src="' . $img2 . '" style="width: 50px"> </div>
                                            <div class="option_b" id="qhb-' . $c->id . '" style="height: ' . $per2 + 150 . 'px;';
                        if (isset($quiz->op_img2) && $quiz->op_img2) {
                            $data .= 'background-image: url(' . $quiz->op_img2 . ')';
                        }
                        $data .= '">';
                        $data .= '</div>
                                            <div class="options_text">' . $quiz->option_b . '</div>
                                        </div>';
                        if ($quiz->option_c) {
                            $data .= '<div class="options">
                                            <div class="row"><div class="options_per" id="qc-' . $c->id . '">' . $per3 . '% (' . $poll3 . ')</div> <img class="quiz-ans-img quiz-ans-' . $c->id . '" src="' . $img3 . '" style="width: 50px"> </div>
                                            <div class="option_c" id="qhc-' . $c->id . '" style="height: ' . $per3 + 150 . 'px;';
                            if (isset($quiz->op_img3) && $quiz->op_img3) {
                                $data .= 'background-image: url(' . $quiz->op_img3 . ')';
                            }
                            $data .= '">';
                            $data .= '</div>
                                            <div class="options_text">' . $quiz->option_c . '</div>
                                        </div>';
                        }
                        if ($quiz->option_d) {
                            $data .= '<div class="options">
                                            <div class="row"><div class="options_per" id="qd-' . $c->id . '">' . $per4 . '% (' . $poll4 . ')</div> <img class="quiz-ans-img quiz-ans-' . $c->id . '" src="' . $img4 . '" style="width: 50px"> </div>
                                            <div class="option_d" id="qhd-' . $c->id . '" style="height: ' . $per4 + 150 . 'px;';
                            if (isset($quiz->op_img4) && $quiz->op_img4) {
                                $data .= 'background-image: url(' . $quiz->op_img4 . ')';
                            }
                            $data .= '">';
                            $data .= '</div>
                                            <div class="options_text">' . $quiz->option_d . '</div>
                                        </div>';
                        }
                        $data .= ' </div>';
                        $data .= '</div>';
                        $data .= '
                        </div>
                        </div>
                        </div>';
                    } else {
                        if ($c->status == 1) {
                            $time = $this->calculateTime($quiz->quiz_time);
                            $qq = DB::table('space_quizzes')
                                ->where('uid', $uid)
                                ->where('cid', $c->id)->first();
                            $qqs = ($qq == null) ? 'Start Your Quiz' : 'Quiz Submited';
                            $has = ($qq == null) ? 0 : 1;
                            if ($c->lock_activity == 1) {
                                $qqs .= ' <i class="fa fa-lock" aria-hidden="true"></i>';
                            }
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

                            if ($qq != null) {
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

                            $data .= '<div class="content-guestlisten-song-area" style="background-color: #' . $c->color . ';">
                        <div class="listen-song-content">
                            <div class="hero-listen-content-header">
                                <div class="quiz-area">
                                    <button class="quiz-main-area" onclick="openQuiz(' . $c->id . ', ' . $quiz->quiz_time . ', ' . $has . ', ' . $c->lock_activity . ')">
                                        <div class="quiz-left-area">
                                            <span>' . $qqs . '</span>
                                        </div>
                                        <div class="quiz-right-area">
                                            <span><i class="fa-regular fa-clock"></i> ' . $time['minutes'] . ' Min ' . $time['seconds'] . ' seconds</span>
                                        </div>
                                    </button>
                                </div>
                                <button class="hero-listen-content-btn2">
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
                                </div>';
                                if ($isHas == 0) {
                                    $data .= '<button class="quiz-answer-submit option_submit" data-id="' . $c->id . '" data-type="1" data-op="0" id="qs-' . $c->id . '">
                                            Submit
                                          </button>';
                                }
                                $data .= '</div>
                            <span class="question">
                            ' . $quiz->question . '
                            </span>';
                                if ($c->content) {
                                    $data .= '<img class="poll_img image" data-img="' . $c->content . '" src="' . $c->content . '" alt="" >';
                                }
                                $data .= '
                            <ul class="answer-list">
                            <li>
                                <div class="row opss">
                                <div class="col-md-9">
                                <div class="answer op1 ' . $ans11 . ' ' . $answer_hover . '" onclick="quizOptionsel(' . $c->id . ', 1, ' . $isHas . ')">
                                    <span>
                                        <span class="right-answer option-one">a</span>' . $quiz->option_a . '</span>
                                        <span  style="visibility: ' . $ans1 . '" class="answer-checkmark ans1' . $c->id . '"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </div>
                                </div>';
                                if (isset($quiz->op_img1) && $quiz->op_img1) {
                                    $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img1 . '" /></div>';
                                }
                                $data .= '</div>
                                </li>
                                <li>
                                <div class="row opss">
                                <div class="col-md-9">
                                <div class="answer op2 ' . $ans22 . ' ' . $answer_hover . '" onclick="quizOptionsel(' . $c->id . ', 2, ' . $isHas . ')">
                                    <span>
                                        <span class="right-answer option-two">b</span>' . $quiz->option_b . '</span>
                                        <span  style="visibility: ' . $ans2 . '" class="answer-checkmark ans2' . $c->id . '"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </div>
                                </div>';
                                if (isset($quiz->op_img2) && $quiz->op_img2) {
                                    $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img2 . '" /></div>';
                                }
                                $data .= '</div>
                                </li>';
                                if ($quiz->option_c) {
                                    $data .= '<li>
                                <div class="row opss">
                                <div class="col-md-9">
                                <div class="answer op3 ' . $ans33 . ' ' . $answer_hover . '" onclick="quizOptionsel(' . $c->id . ', 3, ' . $isHas . ')">
                                    <span>
                                        <span class="right-answer option-three">c</span>' . $quiz->option_c . '</span>
                                        <span  style="visibility: ' . $ans3 . '" class="answer-checkmark ans3' . $c->id . '"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </div>
                                </div>';
                                    if (isset($quiz->op_img3) && $quiz->op_img3) {
                                        $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img3 . '" /></div>';
                                    }
                                    $data .= '</div>
                                </li>';
                                }
                                if ($quiz->option_d) {
                                    $data .= '<li>
                                <div class="row opss">
                                <div class="col-md-9">
                                <div class="answer op4 ' . $ans44 . ' ' . $answer_hover . '" onclick="quizOptionsel(' . $c->id . ', 4, ' . $isHas . ')">
                                    <span>
                                        <span class="right-answer option-four">d</span>' . $quiz->option_d . '</span>
                                        <span  style="visibility: ' . $ans4 . '" class="answer-checkmark ans4' . $c->id . '"><img src="' . url('assets/images/content-guest/round-check.svg') . '" alt="">
                                    </span>
                                </div>
                                </div>';
                                    if (isset($quiz->op_img4) && $quiz->op_img4) {
                                        $data .= '<div class="col-md-3"><img class="option_img" src="' . $quiz->op_img4 . '" /></div>';
                                    }
                                    $data .= '</div>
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
                                <textarea id="quiz_short-' . $c->id . '" data-id="' . $c->id . '" rows="3" placeholder="Write your answer" style="width: 100%" required="required" ' . $disa . '>' . $answer_text . '</textarea>
                            </span>
                        </div>
                        </div>';
                            }
                        }
                    }
                }
            }

            $main_class = 'listen-song-area';
            $img_size = 'width:330px; height:180px; ';
            if ($c->layout_size == 1) {
                $main_class = 'listen-song-area2';
                $img_size = 'width: 220px; height:180px; ';
            }

            $data .= '</div>';
        }

        if($request->newC){
            $data .= '</div>';
        }
        return $data;
    }

    public function load_content_post(Request $request)
    {

        $c = DB::table('space_content')
            ->leftJoin('hub_users', 'hub_users.id', '=', 'space_content.uid')
            ->leftJoin('hub_space', 'hub_space.id', '=', 'space_content.sid')
            ->where('space_content.id', $request->cid)
            ->select('space_content.*', 'hub_users.name', 'hub_users.profile', 'hub_space.like_btn', 'hub_space.comment', 'hub_space.rating', 'hub_space.check_btn', 'hub_space.check_value', 'hub_space.thr_id')
            ->orderBy('id', 'asc')
            ->first();

        $p = DB::table('space_post')
            ->leftJoin('hub_users', 'hub_users.id', '=', 'space_post.uid')
            ->leftJoin('hub_space', 'hub_space.id', '=', 'space_post.sid')
            ->where('space_post.id', $request->id)
            ->select('space_post.*', 'hub_users.name', 'hub_users.profile', 'hub_space.like_btn', 'hub_space.comment', 'hub_space.rating', 'hub_space.check_btn', 'hub_space.check_value', 'hub_space.thr_id')
            ->get();

        $s = Space::find($c->sid);
        $data = '';
        $main_class = 'listen-song-area';
        $img_size = 'width:330px; height:180px; ';
        if ($c->layout_size == 1) {
            $main_class = 'listen-song-area2';
            $img_size = 'width: 220px; height:180px; ';
        }
        $uid = Auth::user()->uid;
        foreach ($p as $r) {
            $cc = DB::table('post_like')->where('post_id', $r->id)->where('uid', $uid)->where('type', 1)->count();
            $like_c = ($cc) ? 'fa-solid' : 'fa-regular';
            $type = ($cc) ? '0' : '1';
            $image = ($r->image) ? '<img class="image2" data-id="' . $r->id . '" data-img="' . $r->image . '" src="' . asset($r->image) . '" alt="Image" style="border-radius:8px">' : '<img class="no_image" data-id="' . $r->id . '" data-sub="' . $r->subject . '" data-desc="' . $r->description . '" data-img="' . $r->image . '" src="/assets/space/images/placeholder.png" alt="Image" style="object-fit: none; width:100%;">';
            //$pp = ($r->profile) ? $r->profile : 'https://roznahub.com/images/profile/download.png';
            $uuname = ($s->username == 1) ? $r->name : 'Anonymous';
            $pp = ($r->profile) ? '<img class="circle-img" src="' . asset($c->profile) . '" width="30" height="30"> ' : '<span>' . $this->getFirstLatter($uuname) . '</span>';
            $l = DB::table('post_like')->where('post_id', $r->id)->where('type', 1)->count();
            $like = ($l) ? '<span id="l-' . $r->id . '">' . $l . '</span>' : '<span id="l-' . $r->id . '">0</span>';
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
                    <div class="' . $main_class . '" id="post_' . $r->id . '" style="background-color: #' . $r->color . ';">
                                <div class="listen-song-content">
                                <div class="hero-listen-content-header">
                                    <div class="lishen-song-header">
                                        ' . $pp . '
                                        <span>' . $uuname . '</span>
                                        <span>' . $this->timeAgo($r->create_at) . '</span>
                                    </div>';
            if ($uid == $c->uid || $uid == $r->uid && $uid > 0) {
                $data .= '<button class="hero-listen-content-btn2" id="btnGroupDrop' . $r->id . '" data-bs-toggle="dropdown">
                                        <img src="' . url('assets/images/content-guest/three-dot.svg') . '" alt="">
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $r->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                            <a class="dropdown-item post_ed" data-id="' . $r->id . '" data-sub="' . $r->subject . '" data-desc="' . $r->description . '" data-img="' . $r->image . '" data-video="' . $r->video . '" href="#"><i class="fa-solid fa-pen-to-square"></i>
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
                                    <div class="song-images"  style="' . $img_size . 'box-sizing:border-box">
                                    ' . $image . '
                                    </div>
                                    <span class="song-description-title">
                                    Description
                                    </span>
                                    <span class="song-description">
                                    ' . $r->description . '
                                    </span>
                                    <div class="like-and-review">
                                        <span class="like" id="like-' . $r->id . '">';
            if ($r->like_btn) {
                // $data .= '<i class="' . $like_c . ' fa-thumbs-up" data-id="' . $r->id . '" data-type="' . $type . '"></i> ' . $l;
                if ($type == 0) {
                    $data .= '<img class="fa-thumbs-up" data-id="' . $r->id . '" data-like="' . $l . '" data-type="' . $type . '" src="/assets/space/images/like.png">' . $like;
                } else {
                    $data .= '<img class="fa-thumbs-up" data-id="' . $r->id . '" data-like="' . $l . '" data-type="' . $type . '" src="/assets/space/images/unlike.png">' . $like;
                }
            }
            $data .= '</span>
                <div id="reaction-container-' . $r->id . '"></div>
                                        <span class="review" id="review-' . $r->id . '">';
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
                                            <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',2)"></i>
                                            <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',3)"></i>
                                            <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',4)"></i>
                                            <i class="fa-regular fa-star" onclick="starRating(' . $r->id . ',5)"></i>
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
                                    <div class="review-status" id="score-' . $r->id . '">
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

                $data .= '<div class="post-comments cm_' . $r->id . '" id="myDiv">';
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
                            <span class="usertwo-chat-content">';
                        if ($cm->type == 2) {
                            $data .= '<img src="' . $cm->comment . '">';
                        } else {
                            $data .= $cm->comment;
                        }
                        $data .= '</span>
                        <span class="usertwo-images">
                        <img style="cursor:pointer" class="comment_edit_delete_button" id="btnGroupDrop' . $cm->id . '" data-bs-toggle="dropdown" src="' . url('assets/images/rozna-space-page-six/three-dot.svg') . '"
                                alt="" onclick="comDelOption(' . $cm->id . ')">
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $cm->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                        <a class="dropdown-item dropdown-item2"  onclick="edit_comment(' . $cm->id . ', ' . $comment . ')" href="#"><i class="fa-solid fa-pen-to-square"></i>
                                            Edit</a>
                                        <a class="dropdown-item dropdown-item2" onclick="delete_comment(' . $cm->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                            Delete</a>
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
                        <span class="user-chat-content">';
                        if ($cm->type == 2) {
                            $data .= '<img src="' . $cm->comment . '">';
                        } else {
                            $data .= $cm->comment;
                        }
                        $data .= '</span>';
                        if ($c->uid == $uid) {
                            $data .= '<span class="usertwo-images">
                        <img style="cursor:pointer" class="comment_edit_delete_button" id="btnGroupDrop' . $cm->id . '" data-bs-toggle="dropdown" src="' . url('assets/images/rozna-space-page-six/three-dot.svg') . '"
                                alt="" onclick="comDelOption(' . $cm->id . ')">
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $cm->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                        <a class="dropdown-item dropdown-item2"  onclick="edit_comment(' . $cm->id . ', ' . $comment . ')" href="#"><i class="fa-solid fa-pen-to-square"></i>
                                            Edit</a>
                                        <a class="dropdown-item dropdown-item2" onclick="delete_comment(' . $cm->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                            Delete</a>
                                </div>
                        </span>';
                        }
                        $data .= '</div>';
                    }
                }
                $data .= '</div>';

                $data .= '<div class="write-msg-area">
                                        <input type="text" class="write-msg" id="comment_text-' . $r->id . '" placeholder="Type Your message here">
                                        <button class="attachment" onclick="commentSend2(' . $r->id . ')">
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

    public function load_post_comment(Request $request)
    {
        $data = '';
        $uid = Auth::user()->uid;
        $com = DB::table('post_comment')
            ->leftJoin('hub_users', 'hub_users.id', 'post_comment.uid')
            ->where('post_comment.post_id', $request->id)
            ->select('hub_users.name', 'hub_users.profile', 'post_comment.*')
            ->get();
        $p = SpacePost::find($request->id);
        $c = DB::table('space_content')
            ->leftJoin('hub_users', 'hub_users.id', '=', 'space_content.uid')
            ->leftJoin('hub_space', 'hub_space.id', '=', 'space_content.sid')
            ->where('space_content.id', $p->cid)
            ->select('space_content.*', 'hub_users.name', 'hub_users.profile', 'hub_space.like_btn', 'hub_space.comment', 'hub_space.rating', 'hub_space.check_btn', 'hub_space.check_value', 'hub_space.thr_id')
            ->orderBy('id', 'asc')
            ->first();
        $s = Space::find($p->sid);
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
                                <span class="usertwo-chat-content">';
                if ($cm->type == 2) {
                    $data .= '<img src="' . $cm->comment . '">';
                } else {
                    $data .= $cm->comment;
                }
                $data .= '</span>
                            <span class="usertwo-images">
                            <img style="cursor:pointer" class="comment_edit_delete_button" id="btnGroupDrop' . $cm->id . '" data-bs-toggle="dropdown" src="' . url('assets/images/rozna-space-page-six/three-dot.svg') . '"
                                    alt="" onclick="comDelOption(' . $cm->id . ')">
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $cm->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                            <a class="dropdown-item dropdown-item2"  onclick="edit_comment(' . $cm->id . ', ' . $comment . ')" href="#"><i class="fa-solid fa-pen-to-square"></i>
                                                Edit</a>
                                            <a class="dropdown-item dropdown-item2" onclick="delete_comment(' . $cm->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                                Delete</a>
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
                            <span class="user-chat-content">';
                if ($cm->type == 2) {
                    $data .= '<img src="' . $cm->comment . '">';
                } else {
                    $data .= $cm->comment;
                }
                $data .= '</span>';
                if ($c->uid == $uid) {
                    $data .= '<span class="usertwo-images">
                            <img style="cursor:pointer" class="comment_edit_delete_button" id="btnGroupDrop' . $cm->id . '" data-bs-toggle="dropdown" src="' . url('assets/images/rozna-space-page-six/three-dot.svg') . '"
                                    alt="" onclick="comDelOption(' . $cm->id . ')">
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop' . $cm->id . '" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 24px, 0px); top: 0px; left: 0px; will-change: transform;">
                                            <a class="dropdown-item dropdown-item2"  onclick="edit_comment(' . $cm->id . ', ' . $comment . ')" href="#"><i class="fa-solid fa-pen-to-square"></i>
                                                Edit</a>
                                            <a class="dropdown-item dropdown-item2" onclick="delete_comment(' . $cm->id . ')" href="#"><i class="fa-solid fa-trash"></i>
                                                Delete</a>
                                    </div>
                            </span>';
                }
                $data .= '</div>';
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

            // $ss = DB::table('users')
            // ->where('id', '!=', Auth::id())
            //     ->update([
            //         'space_data' => $c->id,
            //         'space_data_type' => 1
            //     ]);
            $this->spaceData(1, $c->id, 1);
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

            // $ss = DB::table('users')
            // ->where('id', '!=', Auth::id())
            //     ->update([
            //         'space_data' => $c->id,
            //         'space_data_type' => 2
            //     ]);
            $this->spaceData(1, $c->id, 2);
        }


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
            return redirect('/teacher/wall_space_view/' . $s->id);
        }
        if ($s->layout == 2) {
            return redirect('/teacher/content_space_view/' . $s->id);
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

    public function quizOpsupdate(Request $request)
    {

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

    public function quizShortUpdate(Request $request)
    {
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

    public function chcekSpace(Request $request)
    {
        $u = User::find(Auth::id());
        $data = $u->space_data;
        $type = $u->space_data_type;
        $space_content = $u->space_content;
        $s = DB::table('space_users')->where('uid', $u->uid)->where('sid', $request->id)
            ->update([
                'status' => 1
            ]);
        $live = DB::table('space_users')->where('status', 1)->where('sid', $request->id)->count();
        $like = DB::table('post_like')->where('post_id', $request->id)->where('type', 0)->count();
        $space = Space::find($request->id);
        return compact('data', 'type', 'live', 'like', 'space', 'space_content');
    }

    public function poll_summary(Request $request)
    {
        $per1 = 0;
        $per2 = 0;
        $per3 = 0;
        $per4 = 0;
        $data = '';
        $like = 0;
        $u = User::find(Auth::id());
        $u->space_data = 0;
        $u->space_data_type = 0;
        $u->update();
        if ($request->type == 1) {
            $qq = DB::table('space_polls')
                ->leftJoin('hub_users', 'hub_users.id', '=', 'space_polls.uid')
                ->where('space_polls.cid', $request->id)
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
            $data = ' <span class="people-participant">
                                <img src="' . url('assets/images/content-guest/people.svg') . '" alt="people">
                                ' . count(collect($qq)) . ' Participants
                            </span>
                            <div class="respons-table-head">
                                <div class="respons-table-columns">
                                    <span>Name</span>
                                </div>
                                <div class="respons-table-columns">
                                    <span>Response</span>
                                </div>

                            </div>';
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

                $pass = ($q->uid == 1) ? '<span class="like-progress"></span>
                <span class="like-icon"><svg class="svg-inline--fa fa-thumbs-up white-color" aria-hidden="true" focusable="false" data-prefix="far" data-icon="thumbs-up" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M323.8 34.8c-38.2-10.9-78.1 11.2-89 49.4l-5.7 20c-3.7 13-10.4 25-19.5 35l-51.3 56.4c-8.9 9.8-8.2 25 1.6 33.9s25 8.2 33.9-1.6l51.3-56.4c14.1-15.5 24.4-34 30.1-54.1l5.7-20c3.6-12.7 16.9-20.1 29.7-16.5s20.1 16.9 16.5 29.7l-5.7 20c-5.7 19.9-14.7 38.7-26.6 55.5c-5.2 7.3-5.8 16.9-1.7 24.9s12.3 13 21.3 13L448 224c8.8 0 16 7.2 16 16c0 6.8-4.3 12.7-10.4 15c-7.4 2.8-13 9-14.9 16.7s.1 15.8 5.3 21.7c2.5 2.8 4 6.5 4 10.6c0 7.8-5.6 14.3-13 15.7c-8.2 1.6-15.1 7.3-18 15.1s-1.6 16.7 3.6 23.3c2.1 2.7 3.4 6.1 3.4 9.9c0 6.7-4.2 12.6-10.2 14.9c-11.5 4.5-17.7 16.9-14.4 28.8c.4 1.3 .6 2.8 .6 4.3c0 8.8-7.2 16-16 16H286.5c-12.6 0-25-3.7-35.5-10.7l-61.7-41.1c-11-7.4-25.9-4.4-33.3 6.7s-4.4 25.9 6.7 33.3l61.7 41.1c18.4 12.3 40 18.8 62.1 18.8H384c34.7 0 62.9-27.6 64-62c14.6-11.7 24-29.7 24-50c0-4.5-.5-8.8-1.3-13c15.4-11.7 25.3-30.2 25.3-51c0-6.5-1-12.8-2.8-18.7C504.8 273.7 512 257.7 512 240c0-35.3-28.6-64-64-64l-92.3 0c4.7-10.4 8.7-21.2 11.8-32.2l5.7-20c10.9-38.2-11.2-78.1-49.4-89zM32 192c-17.7 0-32 14.3-32 32V448c0 17.7 14.3 32 32 32H96c17.7 0 32-14.3 32-32V224c0-17.7-14.3-32-32-32H32z"></path></svg><!-- <i class="fa-regular fa-thumbs-up white-color"></i> Font Awesome fontawesome.com --></span>' : '<span class="like-dislik-progress"></span>
                <span class="dislik-icon"><svg class="svg-inline--fa fa-thumbs-down white-color" aria-hidden="true" focusable="false" data-prefix="far" data-icon="thumbs-down" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M323.8 477.2c-38.2 10.9-78.1-11.2-89-49.4l-5.7-20c-3.7-13-10.4-25-19.5-35l-51.3-56.4c-8.9-9.8-8.2-25 1.6-33.9s25-8.2 33.9 1.6l51.3 56.4c14.1 15.5 24.4 34 30.1 54.1l5.7 20c3.6 12.7 16.9 20.1 29.7 16.5s20.1-16.9 16.5-29.7l-5.7-20c-5.7-19.9-14.7-38.7-26.6-55.5c-5.2-7.3-5.8-16.9-1.7-24.9s12.3-13 21.3-13L448 288c8.8 0 16-7.2 16-16c0-6.8-4.3-12.7-10.4-15c-7.4-2.8-13-9-14.9-16.7s.1-15.8 5.3-21.7c2.5-2.8 4-6.5 4-10.6c0-7.8-5.6-14.3-13-15.7c-8.2-1.6-15.1-7.3-18-15.2s-1.6-16.7 3.6-23.3c2.1-2.7 3.4-6.1 3.4-9.9c0-6.7-4.2-12.6-10.2-14.9c-11.5-4.5-17.7-16.9-14.4-28.8c.4-1.3 .6-2.8 .6-4.3c0-8.8-7.2-16-16-16H286.5c-12.6 0-25 3.7-35.5 10.7l-61.7 41.1c-11 7.4-25.9 4.4-33.3-6.7s-4.4-25.9 6.7-33.3l61.7-41.1c18.4-12.3 40-18.8 62.1-18.8H384c34.7 0 62.9 27.6 64 62c14.6 11.7 24 29.7 24 50c0 4.5-.5 8.8-1.3 13c15.4 11.7 25.3 30.2 25.3 51c0 6.5-1 12.8-2.8 18.7C504.8 238.3 512 254.3 512 272c0 35.3-28.6 64-64 64l-92.3 0c4.7 10.4 8.7 21.2 11.8 32.2l5.7 20c10.9 38.2-11.2 78.1-49.4 89zM32 384c-17.7 0-32-14.3-32-32V128c0-17.7 14.3-32 32-32H96c17.7 0 32 14.3 32 32V352c0 17.7-14.3 32-32 32H32z"></path></svg><!-- <i class="fa-regular fa-thumbs-down white-color"></i> Font Awesome fontawesome.com --></span>';

                $res = '';
                if ($q->answer == 1) {
                    $res = 'A';
                }
                if ($q->answer == 2) {
                    $res = 'B';
                }
                if ($q->answer == 3) {
                    $res = 'C';
                }
                if ($q->answer == 4) {
                    $res = 'D';
                }

                $data .= '<div class="respons-table-data">
                            <div class="respons-table-data-columns">
                                <span>' . $q->name . '</span>
                            </div>
                            <div class="respons-table-data-columns like-dislike-progress-section">
                <span class="like-progress"></span>
                <span class="like-icon"><svg class="svg-inline--fa fa-thumbs-up white-color" aria-hidden="true" focusable="false" data-prefix="far" data-icon="thumbs-up" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M323.8 34.8c-38.2-10.9-78.1 11.2-89 49.4l-5.7 20c-3.7 13-10.4 25-19.5 35l-51.3 56.4c-8.9 9.8-8.2 25 1.6 33.9s25 8.2 33.9-1.6l51.3-56.4c14.1-15.5 24.4-34 30.1-54.1l5.7-20c3.6-12.7 16.9-20.1 29.7-16.5s20.1 16.9 16.5 29.7l-5.7 20c-5.7 19.9-14.7 38.7-26.6 55.5c-5.2 7.3-5.8 16.9-1.7 24.9s12.3 13 21.3 13L448 224c8.8 0 16 7.2 16 16c0 6.8-4.3 12.7-10.4 15c-7.4 2.8-13 9-14.9 16.7s.1 15.8 5.3 21.7c2.5 2.8 4 6.5 4 10.6c0 7.8-5.6 14.3-13 15.7c-8.2 1.6-15.1 7.3-18 15.1s-1.6 16.7 3.6 23.3c2.1 2.7 3.4 6.1 3.4 9.9c0 6.7-4.2 12.6-10.2 14.9c-11.5 4.5-17.7 16.9-14.4 28.8c.4 1.3 .6 2.8 .6 4.3c0 8.8-7.2 16-16 16H286.5c-12.6 0-25-3.7-35.5-10.7l-61.7-41.1c-11-7.4-25.9-4.4-33.3 6.7s-4.4 25.9 6.7 33.3l61.7 41.1c18.4 12.3 40 18.8 62.1 18.8H384c34.7 0 62.9-27.6 64-62c14.6-11.7 24-29.7 24-50c0-4.5-.5-8.8-1.3-13c15.4-11.7 25.3-30.2 25.3-51c0-6.5-1-12.8-2.8-18.7C504.8 273.7 512 257.7 512 240c0-35.3-28.6-64-64-64l-92.3 0c4.7-10.4 8.7-21.2 11.8-32.2l5.7-20c10.9-38.2-11.2-78.1-49.4-89zM32 192c-17.7 0-32 14.3-32 32V448c0 17.7 14.3 32 32 32H96c17.7 0 32-14.3 32-32V224c0-17.7-14.3-32-32-32H32z"></path></svg><!-- <i class="fa-regular fa-thumbs-up white-color"></i> Font Awesome fontawesome.com --></span>
            </div>

                        </div>';
            }

            if ($poll1 > 0) {
                $per1 = ($poll1 / count(collect($qq))) * 100;
                $per1 = round($per1);;
            }
            if ($poll2 > 0) {
                $per2 = ($poll2 / count(collect($qq))) * 100;
                $per2 = round($per2);
            }
            if ($poll3 > 0) {
                $per3 = ($poll3 / count(collect($qq))) * 100;
                $per3 = round($per3);
            }
            if ($poll4 > 0) {
                $per4 = ($poll4 / count(collect($qq))) * 100;
                $per4 = round($per4);
            }
        } else if ($request->type == 2) {
            $qq = DB::table('space_quizzes')
                ->leftJoin('hub_users', 'hub_users.id', '=', 'space_quizzes.uid')
                ->where('space_quizzes.cid', $request->id)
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

            $data = ' <span class="people-participant">
                                <img src="' . url('assets/images/content-guest/people.svg') . '" alt="people">
                                ' . count(collect($qq)) . ' Participants
                            </span>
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


                $pass = ($q->pass == 1) ? '<div class="respons-table-data-columns like-dislike-progress-section">
                            <span class="like-progress"></span>
                            <span class="like-icon"><svg class="svg-inline--fa fa-thumbs-up white-color" aria-hidden="true" focusable="false" data-prefix="far" data-icon="thumbs-up" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M323.8 34.8c-38.2-10.9-78.1 11.2-89 49.4l-5.7 20c-3.7 13-10.4 25-19.5 35l-51.3 56.4c-8.9 9.8-8.2 25 1.6 33.9s25 8.2 33.9-1.6l51.3-56.4c14.1-15.5 24.4-34 30.1-54.1l5.7-20c3.6-12.7 16.9-20.1 29.7-16.5s20.1 16.9 16.5 29.7l-5.7 20c-5.7 19.9-14.7 38.7-26.6 55.5c-5.2 7.3-5.8 16.9-1.7 24.9s12.3 13 21.3 13L448 224c8.8 0 16 7.2 16 16c0 6.8-4.3 12.7-10.4 15c-7.4 2.8-13 9-14.9 16.7s.1 15.8 5.3 21.7c2.5 2.8 4 6.5 4 10.6c0 7.8-5.6 14.3-13 15.7c-8.2 1.6-15.1 7.3-18 15.1s-1.6 16.7 3.6 23.3c2.1 2.7 3.4 6.1 3.4 9.9c0 6.7-4.2 12.6-10.2 14.9c-11.5 4.5-17.7 16.9-14.4 28.8c.4 1.3 .6 2.8 .6 4.3c0 8.8-7.2 16-16 16H286.5c-12.6 0-25-3.7-35.5-10.7l-61.7-41.1c-11-7.4-25.9-4.4-33.3 6.7s-4.4 25.9 6.7 33.3l61.7 41.1c18.4 12.3 40 18.8 62.1 18.8H384c34.7 0 62.9-27.6 64-62c14.6-11.7 24-29.7 24-50c0-4.5-.5-8.8-1.3-13c15.4-11.7 25.3-30.2 25.3-51c0-6.5-1-12.8-2.8-18.7C504.8 273.7 512 257.7 512 240c0-35.3-28.6-64-64-64l-92.3 0c4.7-10.4 8.7-21.2 11.8-32.2l5.7-20c10.9-38.2-11.2-78.1-49.4-89zM32 192c-17.7 0-32 14.3-32 32V448c0 17.7 14.3 32 32 32H96c17.7 0 32-14.3 32-32V224c0-17.7-14.3-32-32-32H32z"></path></svg><!-- <i class="fa-regular fa-thumbs-up white-color"></i> Font Awesome fontawesome.com --></span>
                                        </div>' : '<div class="respons-table-data-columns like-dislike-progress-section">
                                        <span class="like-dislik-progress"></span>
                                        <span class="dislik-icon"><svg class="svg-inline--fa fa-thumbs-down white-color" aria-hidden="true" focusable="false" data-prefix="far" data-icon="thumbs-down" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M323.8 477.2c-38.2 10.9-78.1-11.2-89-49.4l-5.7-20c-3.7-13-10.4-25-19.5-35l-51.3-56.4c-8.9-9.8-8.2-25 1.6-33.9s25-8.2 33.9 1.6l51.3 56.4c14.1 15.5 24.4 34 30.1 54.1l5.7 20c3.6 12.7 16.9 20.1 29.7 16.5s20.1-16.9 16.5-29.7l-5.7-20c-5.7-19.9-14.7-38.7-26.6-55.5c-5.2-7.3-5.8-16.9-1.7-24.9s12.3-13 21.3-13L448 288c8.8 0 16-7.2 16-16c0-6.8-4.3-12.7-10.4-15c-7.4-2.8-13-9-14.9-16.7s.1-15.8 5.3-21.7c2.5-2.8 4-6.5 4-10.6c0-7.8-5.6-14.3-13-15.7c-8.2-1.6-15.1-7.3-18-15.2s-1.6-16.7 3.6-23.3c2.1-2.7 3.4-6.1 3.4-9.9c0-6.7-4.2-12.6-10.2-14.9c-11.5-4.5-17.7-16.9-14.4-28.8c.4-1.3 .6-2.8 .6-4.3c0-8.8-7.2-16-16-16H286.5c-12.6 0-25 3.7-35.5 10.7l-61.7 41.1c-11 7.4-25.9 4.4-33.3-6.7s-4.4-25.9 6.7-33.3l61.7-41.1c18.4-12.3 40-18.8 62.1-18.8H384c34.7 0 62.9 27.6 64 62c14.6 11.7 24 29.7 24 50c0 4.5-.5 8.8-1.3 13c15.4 11.7 25.3 30.2 25.3 51c0 6.5-1 12.8-2.8 18.7C504.8 238.3 512 254.3 512 272c0 35.3-28.6 64-64 64l-92.3 0c4.7 10.4 8.7 21.2 11.8 32.2l5.7 20c10.9 38.2-11.2 78.1-49.4 89zM32 384c-17.7 0-32-14.3-32-32V128c0-17.7 14.3-32 32-32H96c17.7 0 32 14.3 32 32V352c0 17.7-14.3 32-32 32H32z"></path></svg><!-- <i class="fa-regular fa-thumbs-down white-color"></i> Font Awesome fontawesome.com --></span>
                                    </div>';
                $res = '';
                if ($q->answer == 1) {
                    $res = 'A';
                }
                if ($q->answer == 2) {
                    $res = 'B';
                }
                if ($q->answer == 3) {
                    $res = 'C';
                }
                if ($q->answer == 4) {
                    $res = 'D';
                }

                $data .= '<div class="respons-table-data">
                                        <div class="respons-table-data-columns">
                                            <span>' . $q->name . '</span>
                                        </div>
                                        <div class="respons-table-data-columns like-dislike-progress-section">
                                            ' . $pass . '
                                        </div>
                                        <div class="respons-table-data-columns">
                                            <span>' . $q->pass . '</span>
                                        </div>
                                    </div>';
            }

            if ($poll1 > 0) {
                $per1 = ($poll1 / count(collect($qq))) * 100;
                $per1 = round($per1);
            }
            if ($poll2 > 0) {
                $per2 = ($poll2 / count(collect($qq))) * 100;
                $per2 = round($per2);
            }
            if ($poll3 > 0) {
                $per3 = ($poll3 / count(collect($qq))) * 100;
                $per3 = round($per3);
            }
            if ($poll4 > 0) {
                $per4 = ($poll4 / count(collect($qq))) * 100;
                $per4 = round($per4);
            }
        } else if ($request->type == 3) {
            $data = DB::table('post_like')->where('post_id', $request->id)->where('type', 1)->count();
            if ($data > 0) {
                $like = DB::table('post_like')->where('post_id', $request->id)->where('type', 1)->where('created_at', '>=', Carbon::now()->subSeconds(3))->count();
            }
        }

        return compact('poll1', 'poll2', 'poll3', 'poll4', 'per1', 'per2', 'per3', 'per4', 'data', 'like');
    }

    public function load_post_details(Request $request)
    {
        $uid = Auth::user()->uid;
        if ($request->type == 2) {
            $d = SpaceContent::find($request->id);
            return $d;
        } else {
            $sp = Space::find($request->sid);
            $d =  DB::table('space_post')
                ->join('hub_users', 'hub_users.id', '=', 'space_post.uid')
                ->leftJoin('hub_space', 'hub_space.id', '=', 'space_post.sid')
                ->where('space_post.id', $request->id)
                ->select('space_post.*', 'hub_users.name', 'hub_users.profile', 'hub_space.like_btn', 'hub_space.comment', 'hub_space.rating', 'hub_space.check_btn', 'hub_space.check_value', 'hub_space.thr_id', 'hub_space.username')
                ->first();
            $comment = '';
            $rate = '';
            $score = '';
            $next = '';
            $previous = '';
            $likes = '';
            $c = DB::table('post_comment')
                ->join('hub_users', 'hub_users.id', 'post_comment.uid')
                ->where('post_id', $request->id)
                ->select('post_comment.comment', 'post_comment.type', 'post_comment.created_at', 'hub_users.name', 'hub_users.profile', 'hub_users.gender')
                ->get();
            foreach ($c as $r) {
                $comment .= '<div class="post_comments">
                            <div class="comments_profile">';
                                if($d->username==1){
                                $comment .= '<img class="profile" src="' . \App\Helpers\MyHelper::getProfile($r->profile, $r->gender) . '" alt="">
                                <span>
                                ' . $r->name . '
                                </span>';
                                }else{
                                    $comment .= '<img class="profile" src="/profile.png" alt="">
                                <span>
                                    Anonymous
                                </span>';
                                }
                            $comment .= '</div>
                            <div class="comments">';
                if ($r->type == 2) {
                    $comment .= '<img src="' . $r->comment . '">';
                } else {
                    $comment .= $r->comment;
                }
                $comment .= '</div>
                            <div class="timestamp">
                                ' . $this->timeAgo($r->created_at) . '
                            </div>
                        </div>';
            }
            $like = DB::table('post_like')->where('post_id', $request->id)->where('type', 1)->count();
            $c = DB::table('post_like')->where('post_id', $request->id)->where('uid', $uid)->where('type', 1)->count();
            $type = ($c) ? '0' : '1';
            $rating_c = DB::table('post_like')->where('post_id', $request->id)->where('uid', $uid)->where('type', 2)->count();
            $rating = DB::table('post_like')->where('post_id', $request->id)->where('type', 2)->count();
            $res = DB::table('post_like')->where('post_id', $request->id)->where('type', 2)->sum('rating');
            if ($rating > 0 && $rating_c > 0) {
                $res = round($res / $rating, 0);
                $ratings = ($rating_c) ? '(' . $rating . ')' : '';
            } else {
                $ratings = '';
            }
            $check_c = DB::table('post_like')->where('post_id', $request->id)->where('uid', $uid)->where('type', 3)->first();
            $check = DB::table('post_like')->where('post_id', $request->id)->where('type', 3)->count();
            $ch = DB::table('post_like')->where('post_id', $request->id)->where('type', 3)->sum('rating');
            if ($check > 0 && $check_c != null) {
                $ress = round($ch / $check, 0);
                $checks_all = ($check_c->rating) ? $ress . '/10' : '';
                $checks = ($check_c->rating) ? $check_c->rating : 0;
            } else {
                $checks_all = '';
                $checks = '0';
            }

            if ($sp->like_btn) {
                // $data .= '<i class="' . $like_c . ' fa-thumbs-up" data-id="' . $r->id . '" data-type="' . $type . '"></i> ' . $l;
                if ($type == 0) {
                    $likes .= '<img class="fa-thumbs-up" data-id="' . $request->id . '" data-like="' . $like . '" data-type="' . $type . '" src="/assets/space/images/like.png">' . $like;
                } else {
                    $likes .= '<img class="fa-thumbs-up" data-id="' . $request->id . '" data-like="' . $like . '" data-type="' . $type . '" src="/assets/space/images/unlike.png">' . $like;
                }
            }

            if ($sp->rating) {
                if ($rating_c > 0) {
                    $cc = 0;
                    $bal = 5 - $res;
                    for ($i = 0; $i < $res; $i++) {
                        ++$cc;
                        $rate .= '<i class="fa-solid fa-star" onclick="starRating(' . $d->id . ',' . $cc . ')"></i>';
                    }
                    for ($i = 0; $i < $bal; $i++) {
                        ++$cc;
                        $rate .= '<i class="fa-regular fa-star" onclick="starRating(' . $d->id . ',' . $cc . ')"></i>';
                    }
                    $rate .= '<span>' . $ratings . '</span>';
                } else {
                    $rate .= '
                                        <i class="fa-regular fa-star" onclick="starRating(' . $d->id . ',1)"></i>
                                        <i class="fa-regular fa-star" onclick="starRating(' . $d->id . ',2)"></i>
                                        <i class="fa-regular fa-star" onclick="starRating(' . $d->id . ',3)"></i>
                                        <i class="fa-regular fa-star" onclick="starRating(' . $d->id . ',4)"></i>
                                        <i class="fa-regular fa-star" onclick="starRating(' . $d->id . ',5)"></i>
                                        <span>' . $ratings . '</span>
                                        ';
                }
            }

            if ($sp->check_btn) {
                $score .= '<span class="review-awart"><img
                                            src="' . url('assets/images/rozna-space-page-six/start.svg') . '"
                                            alt=""></span>
                                    <i class="fa-solid fa-plus squer-shap" onclick="checkNumber(' . $d->id . ', 1)"></i>
                                    <span id="review_number-' . $d->id . '">' . $checks . '</span>
                                    <i class="fa-solid fa-minus squer-shap" onclick="checkNumber(' . $d->id . ', 0)"></i>
                                    <span>' . $checks_all . '</span>
                                ';
            }

            $ne =  DB::table('space_post')
                ->where('space_post.cid', $d->cid)
                ->where('space_post.id', '>', $request->id)
                ->first();

            if ($ne != null) {
                $next = $ne->id;
            }

            $per =  DB::table('space_post')
                ->where('space_post.cid', $d->cid)
                ->where('space_post.id', '<', $request->id)
                ->orderBy('id', 'desc')
                ->first();

            if ($per != null) {
                $previous = $per->id;
            }

            return compact('d', 'like', 'likes', 'rate', 'score', 'comment', 'next', 'previous');
        }
    }

    public function loadWord(Request $request)
    {
        $s = SpaceContent::where('sid', $request->id)->where('type', 7)->get();
        $data = array();
        foreach ($s as $r) {
            // $list = [
            //     ['Oman1', 12],
            //     ['India2', 18],
            //     ['Nepal3', 18],
            //     ['USA4', 18],
            //     ['Dubai5', 18]
            // ];
            $list = array();
            $l = WordCloud::where('cid', $r->id)->get();
            foreach ($l as $w) {
                $list[] = [$w->name, rand(28, 100)];
            }
            $data[] = array(
                'id' => $r->id,
                'list' => $list
            );
        }

        return $data;
    }

    public function remove_space_guest(Request $request)
    {
        if($request->id){
        $s = SpaceUsers::find($request->id);
        $u = DB::table('users')->where('uid', $s->uid)->delete();
        $s->delete();
        }

        $ss = DB::table('space_users')
            ->join('hub_users', 'hub_users.id', 'space_users.uid')
            ->where('space_users.sid', $request->sid)
            ->select('hub_users.*', 'space_users.id as gid')
            ->get();
        $data = '';
        foreach ($ss as $r) {
            $name = "'$r->name'";
            $gid = "'$r->gid'";
            $data .= '<div class="respons-table-data">
                                                <div class="respons-table-data-columns" style="color: red">';
                                                if($r->id == Auth::user()->uid){
                                                    $data .= '(Creator)';
                                                }else{
                                                     $data .= '<i class="fas fa-trash" onclick="guestRemove(' . $gid . ', ' . $name . ')"></i>';
                                                }
                                                 $data .= '</div>
                                                <div class="respons-table-data-columns">
                                                    <span>' . $r->name . '</span>
                                                </div>
                                                <div class="respons-table-data-columns">
                                                    <img src="' . \App\Helpers\MyHelper::getProfile($r->profile, $r->gender) . '"
                                                        style="width: 40px">
                                                </div>
                                            </div>';
        }

        return $data;
    }

    public function space_wheel_add(Request $request)
    {
        $s = SpaceWheel::where('sid', $request->sid)->orderBy('id', 'DESC')->first();
        $co = $this->getColor();
        if ($s != null && $s->color == $co) {
            $co = $this->getColor();
        }
        $s = new SpaceWheel();
        $s->sid = $request->sid;
        $s->name = $request->name;
        $s->color = $co;
        $s->save();
    }

    public function load_space_wheel(Request $request)
    {
        if ($request->id) {
            if ($request->id == 'all') {
                $c = SpaceWheel::where('sid', $request->sid)->delete();
            } else {
                $c = SpaceWheel::find($request->id)->delete();
            }
        }
        if ($request->wheel_shuffle == 1) {
            $s = SpaceWheel::where('sid', $request->sid)->inRandomOrder()->get();
        } else if ($request->wheel_shuffle == 2) {
            $s = SpaceWheel::where('sid', $request->sid)->orderBy('name', 'ASC')->get();
        } else {
            $s = SpaceWheel::where('sid', $request->sid)->get();
        }
        return $s;
    }

    public function space_wheel_import(Request $request)
    {
        $u = DB::table('space_users')
            ->join('hub_users', 'hub_users.id', 'space_users.uid')
            ->where('space_users.sid', $request->sid)
            ->select('hub_users.*')
            ->get();
        foreach ($u as $r) {
            $c = SpaceWheel::where('sid', $request->sid)->where('name', $r->name)->count();
            if ($c == 0) {
                $co1 = '';
                $co =  $this->getColor();
                if ($co == $co1) {
                    $co =  $this->getColor();
                }
                $co1 = $co;
                $s = new SpaceWheel();
                $s->sid = $request->sid;
                $s->name = $r->name;
                $s->color = $co;
                $s->save();
            }
        }
    }

    public function getColor()
    {
        $colors = array("#FFEEE4", "#DCBAFE", "#C5D8FC", "#FFC5BF");
        $randomKey = array_rand($colors);
        $randomColor = $colors[$randomKey];
        return $randomColor;
    }

    public function add_scale_statement(Request $request)
    {

        if ($request->type == 1) {
            $s = SpaceScale::where('cid', $request->id)->get();
            $data = '';
            foreach ($s as  $r) {
                $data .= '<div class="color-layout mt-2">
                        <div class="color-group">
                            <input type="color" class="color-input" data-id="' . $r->id . '" value="' . $r->color . '">
                            <div class="input-container">
                                <input type="text" data-id="' . $r->id . '" value="' . $r->name . '" id="textInput-' . $r->id . '" class="text-input" placeholder="Write Statement" maxlength="150" oninput="updateCounter(' . $r->id . ')">
                                <span class="counter" id="counter-' . $r->id . '">0/150</span>
                            </div>
                        </div>
                        <span class="close ml-2" onclick="removeStatement(' . $r->id . ')">
                            <i class="fa-solid fa-xmark"></i>
                        </span>
                    </div>';
            }
            $data .= ' <div class="statement-btn" onclick="addStatement()">
                        + Add statement
                    </div>';
            return $data;
        } else if ($request->type == 2) {
            $s = new SpaceScale();
            $s->sid = $request->sid;
            $s->cid = $request->id;
            $s->name = "";
            $s->color = sprintf('#%06X', mt_rand(0, 0xFFFFFF));
            $s->save();
        } else if ($request->type == 3) {
            $s = DB::table('space_scales')
                ->where('id', $request->id)
                ->update([
                    $request->col => $request->data
                ]);
        } else if ($request->type == 4) {
            $s = SpaceScale::find($request->id);
            $s->delete();
        }
    }

    public function add_scale_data(Request $request)
    {
        $error = 0;
        $msg = '';
        if ($request->type == 2) {
            $w = DB::table('space_scales')->where('cid', $request->cid)->get();
            $total = count(collect($w));
            $sa = DB::table('space_scale_data')->where('cid', $request->cid)->where('uid', Auth::user()->uid)->count();
            if ($total == $sa) {
                $s = DB::table('space_scale_data')->where('cid', $request->cid)->where('uid', Auth::user()->uid)
                    ->update([
                        'status' => 1
                    ]);
                foreach ($w as $wr) {
                    $wd = DB::table('space_scale_data')->where('scale_id', $wr->id)->sum('scale');
                    $wc = DB::table('space_scale_data')->where('scale_id', $wr->id)->count();
                    $ss = SpaceScale::find($wr->id);
                    if ($wc > 0) {
                        $sc = round($wd / $wc);
                        $ss->scale = $sc;
                        $ss->update();
                    }
                }
                $this->spaceData(1);
            } else {
                $error = 1;
                $msg = "All statements are mandatory";
            }
        } else {
            $s = SpaceScale::find($request->id);
            $c = SpaceScaleData::where('scale_id', $s->id)->where('uid', Auth::user()->uid)->first();
            $cc = SpaceScaleData::where('cid', $s->cid)->where('uid', Auth::user()->uid)->where('status', 1)->count();
            if ($cc == 0) {
                if ($c == null) {
                    $d = new SpaceScaleData();
                    $d->cid = $s->cid;
                    $d->uid = Auth::user()->uid;
                    $d->scale_id = $s->id;
                    $d->scale = $request->data;
                    $d->save();
                } else {
                    $d = SpaceScaleData::find($c->id);
                    $d->scale = $request->data;
                    $d->update();
                }
            }
        }

        return compact('error', 'msg');
    }

    public function space_content_view(Request $request){

        $data = Space::where('skey', $request->id)->first();
        $sid = $data->id;
        return view('teacher.space_present', compact('data'));
        if (Auth::check()) {
            $s = Space::where('skey', $request->id)->first();
            if ($s->layout == 2) {
                return redirect('/teacher/content_space_view/' . $request->id.'?cid='.$request->cid);
            } else {
                return redirect('/teacher/wall_space_view/' . $request->id.'?cid='.$request->cid);
            }
        }

        $output = shell_exec('getmac');
        preg_match('/([0-9A-Fa-f-]{17})/', $output, $matches);
        $ip = $_SERVER['REMOTE_ADDR'];
        $mac = isset($matches[1]) ? $matches[1] : $ip;

        if ($mac != 0) {
            $s = Space::where('skey', $request->id)->first();
            $j = SpaceUsers::where('mac_address', $mac)->where('sid', $s->id)->first();
            if ($j != null) {
                $jj = User::where('uid', $j->uid)->first();
                Auth::login($jj);

                if ($s->layout == 2) {
                    return redirect('/teacher/content_space_view/' . $request->id.'?cid='.$request->cid);
                } else {
                    return redirect('/teacher/wall_space_view/' . $request->id.'?cid='.$request->cid);
                }
            }
        }

        $c = DB::table('hub_space')
            ->join('hub_users', 'hub_space.thr_id', 'hub_users.id')
            ->where('hub_space.skey', $request->id)
            ->select('hub_space.*', 'hub_users.name as user', 'hub_users.profile')
            ->first();
        //return view('join_space', compact('c'));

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
            return redirect('/teacher/content_space_view/' . $request->id.'?cid='.$request->cid);
        } else {
            return redirect('/teacher/wall_space_view/' . $request->id.'?cid='.$request->cid);
        }
    }

    public function space_present(Request $request){

    }
}
