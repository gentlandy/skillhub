<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participant extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
    ];

    /**
     * Get the registrations for the participant.
     *
     * @return HasMany
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /**
     * Get the classes that the participant is enrolled in.
     */
    public function classes(): BelongsToMany
    {
        return $this->belongsToMany(Classes::class, 'registrations', 'participant_id', 'class_id')
            ->withPivot('registration_date')
            ->withTimestamps();
    }

    /**
     * Check if participant has any registrations.
     *
     * @return bool
     */
    public function hasRegistrations(): bool
    {
        return $this->registrations()->exists();
    }

    /**
     * Get all classes that the participant is enrolled in.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getClasses()
    {
        return $this->classes;
    }

    /**
     * Get full information of the participant.
     *
     * @return array<string, mixed>
     */
    public function getFullInfo(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Get formatted phone number.
     *
     * @return string
     */
    public function getFormattedPhone(): string
    {
        return $this->phone;
    }

    /**
     * Get display name with email.
     *
     * @return string
     */
    public function getDisplayNameWithEmail(): string
    {
        return "{$this->name} ({$this->email})";
    }
}
