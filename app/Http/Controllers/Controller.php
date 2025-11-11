<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected $user_id;

    public function __construct()
    {
        //$this->user_id = '12';
    }

    public function timeAgo($time)
    {
        $now_timestamp = strtotime(date('Y-m-d H:i:s'));
        $diff_timestamp = $now_timestamp - strtotime($time);

        if ($diff_timestamp < 60) {
            $agos = 'few seconds ago';
        } else if ($diff_timestamp >= 60 && $diff_timestamp < 3600) {
            $agos = round($diff_timestamp / 60) . ' mins ago';
        } else if ($diff_timestamp >= 3600 && $diff_timestamp < 86400) {
            $agos = round($diff_timestamp / 3600) . ' hours ago';
        } else if ($diff_timestamp >= 86400 && $diff_timestamp < (86400 * 30)) {
            $agos = round($diff_timestamp / (86400)) . ' days ago';
        } else if ($diff_timestamp >= (86400 * 30) && $diff_timestamp < (86400 * 365)) {
            $agos = round($diff_timestamp / (86400 * 30)) . ' months ago';
        } else {
            $agos = round($diff_timestamp / (86400 * 365)) . ' years ago';
        }

        return $agos;
    }
}
