<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** State-level dignitaries ("राज्य"), kept by the super admin and shown on every site of this project. */
class StateLeader extends Model
{
    protected $fillable = ['name', 'designation', 'photo', 'sequence', 'is_active', 'is_deleted'];

    /** Active entries for the public site; empty when the table is not there yet, so the page still opens. */
    public static function forSite()
    {
        return rescue(fn () => static::where('is_deleted', 0)->where('is_active', 1)
            ->orderBy('sequence')->orderBy('id')->get(), collect(), false);
    }
}
