<?php

namespace App\Model;

use Image;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class userModel extends Model
{
//    use SoftDeletes;
    protected $table = "users";

    // public $fillable = [
    //     'name',
    //     'name_slug',
    //     'email',
    //     'password'
    // ];
    protected $guarded=[];


     /**
     * Upload user image.
     *
     * @param string $img_location, $slug, $img_ext
     * @return user profile image.
     */
    public static function UserImageUpload($img_location, $email, $img_ext)
    {
        $filename  = $email.'-'.time().'-'.rand(1111111,9999999).'.'.$img_ext;
        if (!file_exists('images/user/admin/small/')) {
            mkdir('images/user/admin/small/', 0777, true);
        }
        $path2 = 'images/user/admin/small/' . $filename;
        Image::make($img_location)->save($path2);
        return Request()->root().'/'.$path2;
    }
}
