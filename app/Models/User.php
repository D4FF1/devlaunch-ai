<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'username',
    'bio',
    'avatar',
    'banner',
    'github_url',
    'linkedin_url',
    'twitter_url',
    'website_url',
    'location',
    'company',
    'occupation',
    'availability_status',
    'skills',
    'tech_stack',
    'theme_preference',
    'accent_color',
    'language',
    'timezone',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'skills' => 'array',
            'tech_stack' => 'array',
        ];
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function publishedProjects()
    {
        return $this->projects()->published();
    }

    public function likes()
    {
        return $this->hasMany(ProjectLike::class);
    }

    public function bookmarks()
    {
        return $this->hasMany(ProjectBookmark::class);
    }

    public function getPortfolioUrlAttribute(): string
    {
        return url('@' . $this->username ?? $this->id);
    }
}
