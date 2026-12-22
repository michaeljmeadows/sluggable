<?php

declare(strict_types=1);

namespace michaeljmeadows\Traits\Tests;

use ErrorException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use michaeljmeadows\Traits\Sluggable;
use Orchestra\Testbench\TestCase;

class SluggableTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->integer('views')->default(0);
            $table->string('slug')->unique();
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::create('people', function (Blueprint $table) {
            $table->string('code')->primary();
            $table->string('given_name');
            $table->string('family_name')->nullable();
            $table->string('url_identifier')->unique();
        });
    }

    public function test_it_generates_a_slug(): void
    {
        $this->assertSame('hello-world', Post::create(['title' => 'Hello, World!'])->fresh()->slug);
    }

    public function test_duplicates_are_numbered(): void
    {
        $slugs = collect(range(1, 3))->map(fn () => Post::create(['title' => 'My slug'])->slug);

        $this->assertSame(['my-slug', 'my-slug-1', 'my-slug-2'], $slugs->all());
    }

    public function test_soft_deleted_slugs_are_not_reused(): void
    {
        Post::create(['title' => 'My slug'])->delete();

        $this->assertSame('my-slug-1', Post::create(['title' => 'My slug'])->slug);
    }

    public function test_invalid_slugs_are_numbered(): void
    {
        $this->assertSame('create-1', Post::create(['title' => 'Create'])->slug);
    }

    public function test_the_slug_only_changes_with_its_fields(): void
    {
        $post = Post::create(['title' => 'One']);

        $post->update(['views' => 5]);
        $this->assertSame('one', $post->fresh()->slug);

        $post->update(['title' => 'Two']);
        $this->assertSame('two', $post->fresh()->slug);
    }

    public function test_an_empty_slug_is_regenerated(): void
    {
        $post = Post::create(['title' => 'One']);

        $post->update(['slug' => '']);

        $this->assertSame('one', $post->fresh()->slug);
    }

    public function test_a_model_does_not_conflict_with_itself(): void
    {
        $post = Post::create(['title' => 'One']);

        $post->update(['title' => 'ONE']);

        $this->assertSame('one', $post->fresh()->slug);
    }

    public function test_it_works_with_a_custom_slug_field_and_key_and_without_soft_deletes(): void
    {
        $person = Person::create(['code' => 'a', 'given_name' => 'Ada', 'family_name' => 'Lovelace']);
        $other = Person::create(['code' => 'b', 'given_name' => 'Ada', 'family_name' => 'Lovelace']);
        $single = Person::create(['code' => 'c', 'given_name' => 'Plato']);

        $this->assertSame('ada-lovelace', $person->fresh()->url_identifier);
        $this->assertSame('ada-lovelace-1', $other->fresh()->url_identifier);
        $this->assertSame('plato', $single->fresh()->url_identifier);
    }

    public function test_missing_slug_fields_throw(): void
    {
        $this->expectException(ErrorException::class);
        $this->expectExceptionMessage('Sluggable model has no slug fields.');

        NoFields::create(['title' => 'One']);
    }
}

class Post extends Model
{
    use Sluggable;
    use SoftDeletes;

    protected $guarded = [];

    protected array $slugFields = ['title'];
}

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

    protected array $slugFields = ['given_name', 'family_name'];
}

class NoFields extends Model
{
    use Sluggable;

    protected $guarded = [];

    protected $table = 'posts';
}
