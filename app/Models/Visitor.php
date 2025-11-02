<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Visitor extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'email',
        'country',
        'city',
        'visitor_type',
        'position',
        'company_name',
        'website',
        'company_size',
        'sector',
        'visit_reason',
        'products_services',
        'how_heard',
        'qr_code',
        'checked_in',
        'checked_in_at',
    ];

    protected $casts = [
        'visit_reason' => 'array',
        'products_services' => 'array',
        'checked_in' => 'boolean',
        'checked_in_at' => 'datetime',
    ];

    /**
     * Boot method pour générer automatiquement le QR code
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($visitor) {
            if (empty($visitor->qr_code)) {
                $visitor->qr_code = Str::uuid()->toString();
            }
        });
    }

    /**
     * Obtenir le nom complet
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Scope pour filtrer par type de visiteur
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('visitor_type', $type);
    }

    /**
     * Scope pour les visiteurs enregistrés
     */
    public function scopeCheckedIn($query)
    {
        return $query->where('checked_in', true);
    }

    /**
     * Scope pour les visiteurs non enregistrés
     */
    public function scopeNotCheckedIn($query)
    {
        return $query->where('checked_in', false);
    }
}