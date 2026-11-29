<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Course extends Model
{
    protected $fillable = ['code', 'title', 'description', 'instructor_id'];

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }
}
