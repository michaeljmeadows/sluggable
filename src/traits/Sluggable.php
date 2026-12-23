<?php

declare(strict_types=1);

namespace michaeljmeadows\Traits;

use ErrorException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

/**
 * @property array<int, string>|null $invalidSlugs
 * @property string|null $slugField
 * @property array<int, string>|null $slugFields
 */
trait Sluggable
{
    public static function bootSluggable(): void
    {
        static::creating(static function (self $model): void {
            $model->setSlug();
        });

        static::updating(static function (self $model): void {
            $model->setSlug();
        });
    }

    /**
     * @return array<int, string>
     */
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

    /**
     * @return array<int, string>
     *
     * @throws ErrorException
     */
    public function getSlugFields(): array
    {
        $slugFields = $this->slugFields ?? [];

        if ($slugFields === []) {
            throw new ErrorException('Sluggable model has no slug fields. Check $slugFields is set in '.static::class);
        }

        if (in_array($this->getSlugField(), $slugFields)) {
            throw new ErrorException('Sluggable model cannot generate slug from its own slug field.');
        }

        return $slugFields;
    }

    /**
     * @throws ErrorException
     */
    public function setSlug(): void
    {
        if (filled($this->{$this->getSlugField()}) && $this->isClean($this->getSlugFields())) {
            return;
        }

        $originalSlug = str(implode(' ', array_map(fn (string $field): mixed => $this->$field, $this->getSlugFields())))
            ->slug()
            ->toString();

        $slug = $originalSlug;
        $appendNumber = 1;
        while (in_array($slug, $this->getInvalidSlugs(), true) || $this->slugExists($slug)) {
            $slug = $originalSlug.'-'.$appendNumber++;
        }

        $this->{$this->getSlugField()} = $slug;
    }

    /**
     * Soft-deleted models still hold their slugs. Unlike withTrashed(), this also works without SoftDeletes.
     */
    protected function slugExists(string $slug): bool
    {
        return static::withoutGlobalScope(SoftDeletingScope::class)
            ->where($this->getSlugField(), $slug)
            ->when($this->exists, fn (Builder $query): Builder => $query->whereKeyNot($this->getKey()))
            ->exists();
    }
}
