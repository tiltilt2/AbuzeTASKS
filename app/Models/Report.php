<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use \Illuminate\Database\Eloquent\SoftDeletes;
    use \Illuminate\Database\Eloquent\Factories\HasFactory;


    protected $fillable = [
        'number',
        'description',
        'path_img',
        'user_id',
        'status_id',
    ];

    public function status() :BelongsTo
    {
        return $this->belongsTo(Status::class);
    }

    public function user() :BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
