<?php

declare(strict_types=1);

namespace michaeljmeadows\Traits\Tests\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use michaeljmeadows\Traits\Sluggable;

class Post extends Model
{
    use Sluggable;
    use SoftDeletes;

    protected $guarded = [];

    /**
     * @var array<int, string>
     */
    protected array $slugFields = ['title'];
}
