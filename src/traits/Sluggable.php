<?php

declare(strict_types=1);

namespace michaeljmeadows\Traits;

use ErrorException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

trait Sluggable
{
    public static function bootSluggable(): void
    {
        static::creating(function (Model $model) {
            $model->setSlug();
        });

        static::updating(function (Model $model) {
            $model->setSlug();
        });
    }

    public function getInvalidSlugs(): array
    {
        return $this->invalidSlugs ?? [
            'create',
        ];
    }

    public function getSlugField(): string
    {
        return $this->slugField ?? 'slug';
    }

    public function getSlugFields(): array
    {
        if (empty($this->slugFields)) {
            throw new ErrorException('Sluggable model has no slug fields. Check $slugFields is set in '.static::class);
        }

        if (in_array($this->getSlugField(), $this->slugFields)) {
            throw new ErrorException('Sluggable model cannot generate slug from its own slug field.');
        }

        return $this->slugFields;
    }

    public function setSlug(): void
    {
        if (filled($this->{$this->getSlugField()}) && $this->isClean($this->getSlugFields())) {
            return;
        }

        $originalSlug = str(implode(' ', array_map(fn (string $field) => $this->$field, $this->getSlugFields())))
            ->slug()
            ->toString();

        $slug = $originalSlug;
        $appendNumber = 1;
        while (in_array($slug, $this->getInvalidSlugs(), true) || $this->slugExists($slug)) {
            $slug = $originalSlug.'-'.$appendNumber++;
        }

        $this->{$this->getSlugField()} = $slug;
    }

    private function slugExists(string $slug): bool
    {
        // Soft-deleted models still hold their slugs. Unlike withTrashed(), this also works without SoftDeletes.
        return static::withoutGlobalScope(SoftDeletingScope::class)
            ->where($this->getSlugField(), $slug)
            ->when($this->exists, fn (Builder $query) => $query->whereKeyNot($this->getKey()))
            ->exists();
    }
}
