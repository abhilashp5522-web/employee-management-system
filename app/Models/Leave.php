<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;

class Leave extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'start_date', 'end_date', 'total_days', 'leave_type', 'reason', 'status', 'approved_by'];


    public function user(){
        return $this-> belongsTo(User::class);
    }

    public function approver(){
        return $this-> belongsTo(User::class, 'approved_by');
    }

    public function setReasonAttribute($value){
        $this->attributes['reason']=ucfirst(trim($value));
    }
}
