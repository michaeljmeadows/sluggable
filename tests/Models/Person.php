<?php

declare(strict_types=1);

namespace michaeljmeadows\Traits\Tests\Models;

use Illuminate\Database\Eloquent\Model;
use michaeljmeadows\Traits\Sluggable;

class Person extends Model
{
    use Sluggable;

    public $incrementing = false;

    public $timestamps = false;

    protected $guarded = [];

    protected $keyType = 'string';

    protected $primaryKey = 'code';

    protected $table = 'people';

    protected string $slugField = 'url_identifier';

    /**
     * @var array<int, string>
     */
    protected array $slugFields = ['given_name', 'family_name'];
}
