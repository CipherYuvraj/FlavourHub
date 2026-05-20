<?php

namespace App\Models;

use App\Notifications\ResetPasswordNotification;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * User Model
 * Implements MustVerifyEmail so Laravel enforces email verification.
 * role: 'admin' or 'user'
 * Uses custom branded email notifications.
 */
class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_photo',
        'bio',
        'role',
        'is_banned',
        'email_otp',
        'email_otp_expires_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'     => 'datetime',
            'password'              => 'hashed',
            'is_banned'             => 'boolean',
            'email_otp_expires_at'  => 'datetime',
        ];
    }

    // ─── OTP Helpers ───────────────────────────────────────────────

    /**
     * Generate a 6-digit OTP, save it to the database with a 10-minute expiry.
     * Returns the plain OTP so it can be sent in the email.
     */
    public function generateOtp(): string
    {
        // Cryptographically random 6-digit code (zero-padded)
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $this->update([
            'email_otp'            => $otp,
            'email_otp_expires_at' => now()->addMinutes(10),
        ]);

        return $otp;
    }

    /**
     * Check if the given OTP is valid (matches + not expired).
     */
    public function isValidOtp(string $otp): bool
    {
        return $this->email_otp === $otp
            && $this->email_otp_expires_at
            && now()->lessThanOrEqualTo($this->email_otp_expires_at);
    }

    /**
     * Clear OTP after successful verification (one-time use).
     */
    public function clearOtp(): void
    {
        $this->update([
            'email_otp'            => null,
            'email_otp_expires_at' => null,
        ]);
    }

    // ─── Role Helpers ─────────────────────────────────────────────

    /** Check if this user is an admin */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Check if this user is a regular user */
    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    // ─── Relationships ─────────────────────────────────────────────

    public function recipes()
    {
        return $this->hasMany(Recipe::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function favorites()
    {
        return $this->belongsToMany(Recipe::class, 'favorites')->withTimestamps();
    }

    // ─── Accessors ─────────────────────────────────────────────────

    /** Return profile photo URL or a generated avatar */
    public function getProfilePhotoUrlAttribute(): string
    {
        if ($this->profile_photo) {
            return asset('storage/' . $this->profile_photo);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=994700&background=ffdbc8';
    }

    // ─── Custom Notifications ──────────────────────────────────────

    /**
     * Send our custom branded email verification notification.
     * Called automatically by Laravel when event(new Registered($user)) fires.
     */
    public function sendEmailVerificationNotification(): void
    {
        // Generate fresh OTP and pass it to the notification
        $otp = $this->generateOtp();
        $this->notify(new VerifyEmailNotification($otp));
    }

    /**
     * Send our custom branded password reset notification.
     * Called automatically by Laravel's forgot-password flow.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}
