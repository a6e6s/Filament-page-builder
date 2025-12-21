<?php

declare(strict_types=1);

namespace A6e6s\FilamentPageBuilder\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class SectionTemplate extends Model
{
    protected $table = 'page_builder_templates';

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'group',
        'icon',
        'fields',
        'default_data',
        'is_global',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'fields' => 'array',
        'default_data' => 'array',
        'is_global' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name) . '-' . Str::random(6);
            }
        });
    }

    /**
     * Get the user who created this template.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(config('auth.providers.users.model', 'App\\Models\\User'));
    }

    /**
     * Scope to get active templates.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get global templates.
     */
    public function scopeGlobal($query)
    {
        return $query->where('is_global', true);
    }

    /**
     * Scope to get templates for a specific user.
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where(function ($q) use ($userId) {
            $q->where('user_id', $userId)
              ->orWhere('is_global', true);
        });
    }

    /**
     * Scope to filter by group.
     */
    public function scopeInGroup($query, string $group)
    {
        return $query->where('group', $group);
    }

    /**
     * Scope to filter by multiple groups.
     */
    public function scopeInGroups($query, array $groups)
    {
        return $query->whereIn('group', $groups);
    }

    /**
     * Convert to the format expected by the frontend.
     */
    public function toTemplateArray(): array
    {
        return [
            'id' => $this->slug,
            'name' => $this->name,
            'description' => $this->description ?? '',
            'icon' => $this->icon ?? 'heroicon-o-document',
            'fields' => $this->fields ?? [],
            'is_custom' => !$this->is_global,
            'user_id' => $this->user_id,
        ];
    }

    /**
     * Get the default data for this template.
     */
    public function getDefaultTemplateData(): array
    {
        $data = [];
        
        if ($this->default_data) {
            return $this->default_data;
        }

        // Generate defaults from field definitions
        foreach ($this->fields ?? [] as $field) {
            $data[$field['name']] = $field['default'] ?? $this->getDefaultForFieldType($field['type'] ?? 'text');
        }

        return $data;
    }

    /**
     * Get default value based on field type.
     */
    protected function getDefaultForFieldType(string $type): mixed
    {
        return match ($type) {
            'toggle' => false,
            'repeater' => [],
            'number' => 0,
            default => '',
        };
    }
}
