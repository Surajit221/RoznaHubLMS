<?php
// app/Helpers/MyHelper.php
namespace App\Helpers;

class MyHelper {
    public static function getProfile($profile, $gender) {
        $p = env('PROFILE');
        if($profile == ''){
            if($gender == 'M'){
                $p = '/male.png';
            }elseif($gender == 'F'){
                $p = '/female.png';
            }
        }else{
            $p = $profile;
        }
        return $p;
    }
}


?>
