<?php

namespace App\Models;

use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'slug', 'description', 'is_system'])]
class Role extends Model
{
    use HasSlug;

    protected function casts(): array
    {
        return [
            'is_system' => 'boolean',
        ];
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function displayName(): string
    {
        return (string) translate_seeded_value('admin/staff/index.role_'.$this->slug, $this->name);
    }

    public function displayDescription(): ?string
    {
        return translate_seeded_value('admin/staff/index.role_desc_'.$this->slug, $this->description);
    }
}
