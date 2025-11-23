<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classes extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'classes';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'instructor',
    ];

    /**
     * Get the registrations for the class.
     *
     * @return HasMany
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'class_id');
    }

    /**
     * Get the participants enrolled in this class.
     */
    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(Participant::class, 'registrations', 'class_id', 'participant_id')
            ->withPivot('registration_date')
            ->withTimestamps();
    }

    /**
     * Check if class has any registrations.
     *
     * @return bool
     */
    public function hasRegistrations(): bool
    {
        return $this->registrations()->exists();
    }

    /**
     * Get total participants registered in this class.
     *
     * @return int
     */
    public function getTotalParticipants(): int
    {
        return $this->registrations()->count();
    }

    /**
     * Get all participants enrolled in this class.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getParticipants()
    {
        return $this->participants;
    }

    /**
     * Get full information of the class.
     *
     * @return array<string, mixed>
     */
    public function getClassInfo(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'instructor' => $this->instructor,
            'total_participants' => $this->getTotalParticipants(),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Get truncated description.
     *
     * @param int $length
     * @return string
     */
    public function getTruncatedDescription(int $length = 100): string
    {
        if (strlen($this->description) <= $length) {
            return $this->description;
        }

        return substr($this->description, 0, $length) . '...';
    }
}
