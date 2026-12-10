<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\teacher\GroupController;
use App\Http\Controllers\student\LRController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ReaderController;
use App\Http\Controllers\SpaceController;
use App\Http\Controllers\StdSpaceController;
use App\Http\Controllers\student\StudentController;
use App\Http\Controllers\teacher\TeacherController;
use App\Models\Reader;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::group(['middleware' => ['disableBackBtn']], function () {
    // Route::group(['middleware'=>['isLoggedIn']], function(){
    Route::get('/', [IndexController::class, 'index']);
    Route::match(['get', 'post'], '/signin', [AuthController::class, 'signin']);
    Route::match(['get', 'post'], '/forget', [AuthController::class, 'forget']);
    Route::match(['get', 'post'], '/signup', [AuthController::class, 'signup']);
    Route::get('/get_institute', [AuthController::class, 'get_institute']);
    // });

    Route::group(['middleware' => ['userNotLoggedIn']], function () {
        Route::get('/signout', [AuthController::class, 'signout']);
        Route::post('/elevate_Key_check', [MainController::class, 'elevate_Key_check']);

        Route::post('/new_post', [SpaceController::class, 'new_post']);
        Route::post('/load_post', [SpaceController::class, 'load_post']);
        Route::post('/add_like', [SpaceController::class, 'add_like']);
        Route::post('/add_comment', [SpaceController::class, 'add_comment']);
        Route::post('/add_word_cloud', [SpaceController::class, 'add_word_cloud']);
        Route::post('/del_comment', [SpaceController::class, 'del_comment']);
        Route::post('/update_comment', [SpaceController::class, 'update_comment']);
        Route::post('/space_clear', [SpaceController::class, 'space_clear']);
        Route::post('/space_score_add', [SpaceController::class, 'space_score_add']);
        Route::post('/post_update', [SpaceController::class, 'post_update']);
        Route::post('/remove_space_guest', [SpaceController::class, 'remove_space_guest']);
        Route::get('/space_report/{id}', [SpaceController::class, 'space_report']);
        Route::get('/post_del', [SpaceController::class, 'post_del']);
        Route::post('/space_post_color', [SpaceController::class, 'space_post_color']);
        Route::post('/chcekSpace', [SpaceController::class, 'chcekSpace']);
        Route::post('/poll_summary', [SpaceController::class, 'poll_summary']);
        Route::post('/load_post_details', [SpaceController::class, 'load_post_details']);
        Route::post('/space_wheel_add', [SpaceController::class, 'space_wheel_add']);
        Route::post('/load_space_wheel', [SpaceController::class, 'load_space_wheel']);
        Route::post('/space_wheel_import', [SpaceController::class, 'space_wheel_import']);
        Route::post('/add_scale_statement', [SpaceController::class, 'add_scale_statement']);
        Route::post('/add_scale_data', [SpaceController::class, 'add_scale_data']);
        Route::post('/load_full_content', [SpaceController::class, 'load_full_content']);
        Route::post('/load_content_post', [SpaceController::class, 'load_content_post']);
        Route::post('/load_post_comment', [SpaceController::class, 'load_post_comment']);

        Route::get('content_space_view/{id}', [SpaceController::class, 'content_space_view']);
        Route::get('content_del', [SpaceController::class, 'content_del']);
        Route::post('content_update', [SpaceController::class, 'content_update']);
        Route::post('contentUpdate', [SpaceController::class, 'contentUpdate']);
        Route::post('spaceUserUpdate', [SpaceController::class, 'spaceUserUpdate']);
        Route::post('space_content', [SpaceController::class, 'space_content']);
        Route::post('load_post_content', [SpaceController::class, 'load_post_content']);
        Route::post('loadWord', [SpaceController::class, 'loadWord']);
        Route::post('space_quiz_ans', [SpaceController::class, 'space_quiz_ans']);
        Route::post('pollQusUpdate', [SpaceController::class, 'pollQusUpdate']);
        Route::post('pollOptionUpdate', [SpaceController::class, 'pollOptionUpdate']);
        Route::post('quizOpsupdate', [SpaceController::class, 'quizOpsupdate']);
        Route::post('quizShortUpdate', [SpaceController::class, 'quizShortUpdate']);
    });
});


Route::prefix('/student')->namespace('App\Http\Controllers\student')->group(function () {

    Route::group(['middleware' => ['disableBackBtn']], function () {

        Route::group(['middleware' => ['userNotLoggedIn']], function () {
            Route::get('dashboard', 'StudentController@index');
            Route::get('my_courses', [StudentController::class, 'my_courses']);
            Route::get('course_view/{id}', [StudentController::class, 'course_view']);
            Route::get('rozna_lr', [LRController::class, 'rozna_lr']);
            Route::get('rozna_lr_assignment/{id}', [LRController::class, 'rozna_lr_assignment']);
            Route::get('lr_assinment_view/{id}', [LRController::class, 'lr_assinment_view']);
            Route::get('lr_view', [LRController::class, 'lr_view']);
            Route::get('lr_quiz', [LRController::class, 'lr_quiz']);
            Route::post('quiz_ans_submit', [LRController::class, 'quiz_ans_submit']);
            Route::get('/quiz_submit/{unique}/{total}', [LRController::class, 'quiz_submit']);
            Route::get('/lr_reports', [LRController::class, 'lr_reports']);
            Route::get('/lr_report_view/{id}', [LRController::class, 'lr_report_view']);
            Route::post('/lr_target_set', [LRController::class, 'lr_target_set']);
            Route::get('/self_paces', [LRController::class, 'self_paces']);
            Route::get('/self_paces_view/{id}', [LRController::class, 'self_paces_view']);
            Route::get('profile', [StudentController::class, 'profile']);
            Route::get('edit_profile', [StudentController::class, 'edit_profile']);
            Route::get('rozna_space/{course_id?}', [StudentController::class, 'rozna_space']);
            Route::get('/elevate', [StudentController::class, 'elevate']);
            Route::get('/product', [StudentController::class, 'product']);
            Route::get('rozna_shelf', 'StudentController@rozna_shelf');
            Route::get('rozna_shelf_view/{id}', 'StudentController@rozna_shelf_view');


            Route::get('/wall_space_view/{id}', [StdSpaceController::class, 'edit']);
            Route::post('/space_update', [StdSpaceController::class, 'space_update']);
            Route::post('/new_post', [StdSpaceController::class, 'new_post']);
            Route::post('/load_post', [StdSpaceController::class, 'load_post']);
            Route::post('/add_like', [StdSpaceController::class, 'add_like']);
            Route::post('/add_comment', [StdSpaceController::class, 'add_comment']);
            Route::post('/del_comment', [StdSpaceController::class, 'del_comment']);
            Route::post('/update_comment', [StdSpaceController::class, 'update_comment']);
            Route::post('/space_clear', [StdSpaceController::class, 'space_clear']);
            Route::post('/space_score_add', [StdSpaceController::class, 'space_score_add']);
            Route::post('/post_update', [StdSpaceController::class, 'post_update']);
            Route::get('/space_report/{id}', [StdSpaceController::class, 'space_report']);
            Route::get('/post_del', [StdSpaceController::class, 'post_del']);
            Route::post('/space_post_color', [StdSpaceController::class, 'space_post_color']);

            Route::get('content_space_view/{id}', [StdSpaceController::class, 'content_space_view']);
            Route::get('content_del', [StdSpaceController::class, 'content_del']);
            Route::post('content_update', [StdSpaceController::class, 'content_update']);
            Route::post('space_content', [StdSpaceController::class, 'space_content']);
            Route::post('load_post_content', [StdSpaceController::class, 'load_post_content']);
            Route::post('space_quiz_ans', [StdSpaceController::class, 'space_quiz_ans']);
            Route::post('pollQusUpdate', [StdSpaceController::class, 'pollQusUpdate']);
            Route::post('pollOptionUpdate', [StdSpaceController::class, 'pollOptionUpdate']);
            Route::post('quizOpsupdate', [StdSpaceController::class, 'quizOpsupdate']);
            Route::post('quizShortUpdate', [StdSpaceController::class, 'quizShortUpdate']);
        });
    });
});

Route::prefix('/teacher')->namespace('App\Http\Controllers\teacher')->group(function () {

    Route::group(['middleware' => ['disableBackBtn']], function () {

        Route::group(['middleware' => ['userNotLoggedIn']], function () {

            Route::resources([
                'group' => GroupController::class,
            ]);

            Route::get('dashboard', 'TeacherController@index');
            Route::get('my_courses', 'TeacherController@my_courses');
            Route::get('courseDel', 'TeacherController@courseDel');
            Route::post('coursefind', 'TeacherController@coursefind');
            Route::match(['get', 'post'], '/add_new_course', 'TeacherController@add_new_course');
            Route::get('edit_course/{id}', 'TeacherController@edit_course');
            Route::get('bulkStdDownload/', 'TeacherController@bulkStdDownload');
            Route::post('assignBulkStd/', 'TeacherController@assignBulkStd');
            Route::post('saved_course', 'TeacherController@saved_course');
            Route::post('update_course', 'TeacherController@update_course');
            Route::get('students', 'TeacherController@students');
            Route::post('saved_student', 'TeacherController@saved_student');
            Route::get('getStudent/{id}', 'TeacherController@getStudent');
            Route::post('update_student', 'TeacherController@update_student');
            Route::get('delete_student/{id}', 'TeacherController@delete_student');
            Route::post('upload_student', 'TeacherController@upload_student');
            Route::get('std_sample_download', 'TeacherController@std_sample_download');
            Route::get('rozna_space/{course_id?}', 'TeacherController@rozna_space');
            Route::post('saved_space', 'TeacherController@saved_space');
            Route::post('space_copy', 'TeacherController@space_copy');
            Route::post('spaceMakeDefault', 'TeacherController@spaceMakeDefault');
            Route::get('wall_space_view_old/{id}', 'TeacherController@wall_space_view');
            Route::get('wall_space_view_setting', 'TeacherController@wall_space_view_setting');
            Route::get('like', 'TeacherController@like');
            Route::get('rating', 'TeacherController@rating');
            Route::get('score_update', 'TeacherController@score_update');
            Route::get('add_post_comment', 'TeacherController@add_post_comment');
            Route::post('add_space_post', 'TeacherController@add_space_post');
            Route::post('update_post_comment', 'TeacherController@update_post_comment');
            Route::get('comment_delete/{id}', 'TeacherController@comment_delete');
            //Route::get('content_space_view/{id}', 'TeacherController@content_space_view');
            Route::get('content_space_view_setting', 'TeacherController@content_space_view_setting');
            //Route::post('space_content', 'TeacherController@space_content');
            Route::get('content_delete/{id}', 'TeacherController@content_delete');
            Route::get('clear_space/{id}', 'TeacherController@clear_space');
            Route::get('clear_wall_space/{id}', 'TeacherController@clear_wall_space');
            Route::get('space_publish_notpublish', 'TeacherController@space_publish_notpublish');
            Route::post('add_space_content_post', 'TeacherController@add_space_content_post');
            Route::get('delete_space', 'TeacherController@delete_space');
            Route::get('guest_invitation', 'TeacherController@guest_invitation');
            Route::get('rozna_shelf', 'TeacherController@rozna_shelf');
            Route::get('rozna_shelf_view/{id}', 'TeacherController@rozna_shelf_view');
            Route::get('product', 'TeacherController@product');
            Route::get('my_notes/{search_type?}', 'TeacherController@my_notes');
            Route::get('create_note', 'TeacherController@create_note');
            Route::post('saved_note', 'TeacherController@saved_note');
            Route::get('rozna_l_r', 'TeacherController@rozna_l_r');
            Route::get('my_l_r', 'TeacherController@my_l_r');
            Route::get('my_fev_l_r', 'TeacherController@my_fev_l_r');
            Route::get('rozna_l_r_assignment', 'TeacherController@rozna_l_r_assignment');
            Route::get('create_assignment', 'TeacherController@create_assignment');
            Route::get('create_assignments', 'TeacherController@create_assignments');
            Route::post('new_assignments', 'TeacherController@new_assignments');
            Route::get('get_rozna_resourse', 'TeacherController@get_rozna_resourse');
            Route::get('create_resource/{step}', 'TeacherController@create_resource');
            Route::get('resource_view', 'TeacherController@resource_view');
            Route::get('new_resources', 'TeacherController@new_resources');
            Route::get('load_resources', 'TeacherController@load_resources');
            Route::post('update_resource', 'TeacherController@update_resource');
            Route::get('subtitle', 'TeacherController@subtitle');
            Route::post('generate_question', 'TeacherController@generate_question');
            Route::get('/lr_report_view/{id}', [LRController::class, 'lr_report_view']);
            Route::post('/generateReader', [TeacherController::class, 'generateReader']);


            Route::post('resource_published', 'TeacherController@resource_published');
            Route::get('resource_question', 'TeacherController@resource_question');
            Route::get('resource_qus_del', 'TeacherController@resource_qus_del');
            Route::post('resource_qus_update', 'TeacherController@resource_qus_update');
            Route::post('add_question', 'TeacherController@add_question');
            Route::get('profile', 'TeacherController@profile');
            Route::get('edit_profile', 'TeacherController@edit_profile');
            Route::post('edit_profile_save', 'TeacherController@edit_profile_save');
            Route::post('/teacher_profile_update', [TeacherController::class, 'teacher_profile_update']);
            Route::post('/password_update', [TeacherController::class, 'password_update']);
            Route::get('/elevate', [TeacherController::class, 'elevate']);
            Route::get('/resource_delete', [TeacherController::class, 'resource_delete']);
            Route::post('/assignment_video', [TeacherController::class, 'assignment_video']);
            Route::post('/video_load', [TeacherController::class, 'video_load']);
            Route::post('/video_list_load', [TeacherController::class, 'video_list_load']);
            Route::post('/search_student', [TeacherController::class, 'search_student']);
            Route::get('/rozna_l_r_assignment_report', [TeacherController::class, 'rozna_l_r_assignment_report']);
            Route::get('/rozna_l_r_assignment_report_view', [TeacherController::class, 'rozna_l_r_assignment_report_view']);
            Route::get('/rozna_l_r_reader_report', [TeacherController::class, 'rozna_l_r_reader_report']);
            Route::get('/lr_student_assign', [TeacherController::class, 'lr_student_assign']);
            Route::get('/lr_assign_delete', [TeacherController::class, 'lr_assign_delete']);
            Route::post('/assign_student_list', [TeacherController::class, 'assign_student_list']);
            Route::post('/image_replace', [TeacherController::class, 'image_replace']);
            Route::get('/download_question', [TeacherController::class, 'download_question']);
            Route::get('/download_question2', [TeacherController::class, 'download_question2']);

            Route::get('/wall_space_view/{id}', [SpaceController::class, 'edit']);
            Route::get('/wall_space_new/{id}', [SpaceController::class, 'newWall']);
            Route::post('/space_update', [SpaceController::class, 'space_update']);
            Route::post('/new_post', [SpaceController::class, 'new_post']);
            Route::post('/load_post', [SpaceController::class, 'load_post']);
            Route::post('/add_like', [SpaceController::class, 'add_like']);
            Route::post('/add_comment', [SpaceController::class, 'add_comment']);
            Route::post('/add_word_cloud', [SpaceController::class, 'add_word_cloud']);
            Route::post('/del_comment', [SpaceController::class, 'del_comment']);
            Route::post('/update_comment', [SpaceController::class, 'update_comment']);
            Route::post('/space_clear', [SpaceController::class, 'space_clear']);
            Route::post('/space_score_add', [SpaceController::class, 'space_score_add']);
            Route::post('/post_update', [SpaceController::class, 'post_update']);
            Route::post('/remove_space_guest', [SpaceController::class, 'remove_space_guest']);
            Route::get('/space_report/{id}', [SpaceController::class, 'space_report']);
            Route::get('/post_del', [SpaceController::class, 'post_del']);
            Route::post('/space_post_color', [SpaceController::class, 'space_post_color']);
            Route::post('/chcekSpace', [SpaceController::class, 'chcekSpace']);
            Route::post('/poll_summary', [SpaceController::class, 'poll_summary']);
            Route::post('/load_post_details', [SpaceController::class, 'load_post_details']);
            Route::post('/space_wheel_add', [SpaceController::class, 'space_wheel_add']);
            Route::post('/load_space_wheel', [SpaceController::class, 'load_space_wheel']);
            Route::post('/space_wheel_import', [SpaceController::class, 'space_wheel_import']);
            Route::post('/add_scale_statement', [SpaceController::class, 'add_scale_statement']);
            Route::post('/add_scale_data', [SpaceController::class, 'add_scale_data']);
            Route::post('/load_full_content', [SpaceController::class, 'load_full_content']);
            Route::post('/load_content_post', [SpaceController::class, 'load_content_post']);
            Route::post('/load_post_comment', [SpaceController::class, 'load_post_comment']);

            Route::get('content_space_view/{id}', [SpaceController::class, 'content_space_view']);
            Route::get('content_del', [SpaceController::class, 'content_del']);
            Route::post('content_update', [SpaceController::class, 'content_update']);
            Route::post('contentUpdate', [SpaceController::class, 'contentUpdate']);
            Route::post('spaceUserUpdate', [SpaceController::class, 'spaceUserUpdate']);
            Route::post('space_content', [SpaceController::class, 'space_content']);
            Route::post('load_post_content', [SpaceController::class, 'load_post_content']);
            Route::post('loadWord', [SpaceController::class, 'loadWord']);
            Route::post('space_quiz_ans', [SpaceController::class, 'space_quiz_ans']);
            Route::post('pollQusUpdate', [SpaceController::class, 'pollQusUpdate']);
            Route::post('pollOptionUpdate', [SpaceController::class, 'pollOptionUpdate']);
            Route::post('quizOpsupdate', [SpaceController::class, 'quizOpsupdate']);
            Route::post('quizShortUpdate', [SpaceController::class, 'quizShortUpdate']);

            Route::get('assignStudent', [GroupController::class, 'assignStudent']);
            Route::get('assignTeacher', [GroupController::class, 'assignTeacher']);
            Route::get('assignStd', [GroupController::class, 'assignStd']);
            Route::get('assignThr', [GroupController::class, 'assignThr']);
            Route::post('new_course', [GroupController::class, 'new_course']);

            Route::get('space_join', [SpaceController::class, 'space_join']);
        });
    });
});

Route::get('/resources_like', [MainController::class, 'resources_like']);
Route::get('/load_media', [MainController::class, 'load_media']);
Route::post('/file_upload', [MainController::class, 'file_upload']);
Route::get('/space_view', [MainController::class, 'space_view']);
Route::get('space_content_view', [SpaceController::class, 'space_content_view']);
Route::post('/space_join', [MainController::class, 'space_join']);
Route::get('/rozna_space_check', [MainController::class, 'rozna_space_check']);
Route::get('/send_cursor', [MainController::class, 'send_cursor']);
Route::get('/received_cursor', [MainController::class, 'received_cursor']);
Route::get('/send_data', [MainController::class, 'send_data']);
Route::get('/rec_data', [MainController::class, 'rec_data']);
Route::get('/email', [MainController::class, 'course_invitation']);
Route::get('/test', [MainController::class, 'test']);

Route::get('/std_join/{id}', [MainController::class, 'std_join']);
Route::get('/std_course_join/{id}', [MainController::class, 'std_course_join']);
Route::get('/live_activity/{id}', [MainController::class, 'live_activity']);
Route::post('/live_activity_save', [MainController::class, 'live_activity_save']);
Route::post('/live_activity_join', [MainController::class, 'live_activity_join']);
Route::get('/guest', [MainController::class, 'guest']);
Route::post('/guest_login', [MainController::class, 'guest_login']);

Route::post('/space/space_present', [MainController::class, 'space_present']);

Route::get('generate_question2', [TeacherController::class, 'generate_question2']);

Route::get('/admin/reader', function () {
    return view('teacher.reader');
});

Route::get('/reader/{id}', [ReaderController::class, 'reader_view']);

Route::get('/config', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    //Artisan::call('migrate:refresh');
    //Artisan::call('storage:link');
    echo 'Clear cache';
});
