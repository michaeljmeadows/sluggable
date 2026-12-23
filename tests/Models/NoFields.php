<?php

declare(strict_types=1);

namespace michaeljmeadows\Traits\Tests\Models;

use Illuminate\Database\Eloquent\Model;
use michaeljmeadows\Traits\Sluggable;

class NoFields extends Model
{
    use Sluggable;

    protected $guarded = [];

    protected $table = 'posts';
}
