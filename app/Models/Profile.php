<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    //
    // protected $fillable = [
    //     'phone' ,
    //         'address',
    //         'date_of_birth' ,
    //         'bio',
    //         'user_id'
    // ];
    protected $guarded = ['id','updated_at','created_at'];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
