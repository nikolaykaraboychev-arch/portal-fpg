<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PasswordEntry extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'password_entries';

    protected $fillable = [
        'company',
        'service',
        'username',
        'password',
        'link',
        'certificate_password',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'encrypted',
            'certificate_password' => 'encrypted',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Get decrypted password.
     */
    public function getDecryptedPassword(): ?string
    {
        return $this->password;
    }

    /**
     * Get decrypted certificate password.
     */
    public function getDecryptedCertificatePassword(): ?string
    {
        return $this->certificate_password;
    }

    /**
     * Scope by company.
     */
    public function scopeByCompany($query, string $company)
    {
        return $query->where('company', $company);
    }

    /**
     * Scope active (not soft deleted).
     */
    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }
}