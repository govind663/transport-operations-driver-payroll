<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Allowance extends Model
{
    use HasFactory, SoftDeletes;

    /*
    |--------------------------------------------------------------------------
    | Table
    |--------------------------------------------------------------------------
    */

    protected $table = 'allowances';


    /*
    |--------------------------------------------------------------------------
    | Fillable
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        /*
        |--------------------------------------------------------------------------
        | Allowance Information
        |--------------------------------------------------------------------------
        */

        'allowance_code',
        'name',
        'description',

        /*
        |--------------------------------------------------------------------------
        | Amount / Calculation
        |--------------------------------------------------------------------------
        */

        'amount',
        'calculation_type',

        /*
        |--------------------------------------------------------------------------
        | Status
        |--------------------------------------------------------------------------
        */

        'status',

        /*
        |--------------------------------------------------------------------------
        | Audit
        |--------------------------------------------------------------------------
        */

        'created_by',
        'updated_by',
        'deleted_by',
    ];


    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        'id' => 'integer',

        'amount' => 'decimal:2',

        'status' => 'boolean',

        'created_by' => 'integer',

        'updated_by' => 'integer',

        'deleted_by' => 'integer',

        'created_at' => 'datetime',

        'updated_at' => 'datetime',

        'deleted_at' => 'datetime',
    ];


    /*
    |--------------------------------------------------------------------------
    | Calculation Type Constants
    |--------------------------------------------------------------------------
    */

    public const CALCULATION_FIXED = 'fixed';

    public const CALCULATION_PER_DAY = 'per_day';

    public const CALCULATION_PER_KM = 'per_km';

    public const CALCULATION_PER_HOUR = 'per_hour';


    /*
    |--------------------------------------------------------------------------
    | Calculation Types
    |--------------------------------------------------------------------------
    */

    public const CALCULATION_TYPES = [

        self::CALCULATION_FIXED,

        self::CALCULATION_PER_DAY,

        self::CALCULATION_PER_KM,

        self::CALCULATION_PER_HOUR,
    ];


    /*
    |--------------------------------------------------------------------------
    | Status Constants
    |--------------------------------------------------------------------------
    */

    public const STATUS_ACTIVE = true;

    public const STATUS_INACTIVE = false;


    /*
    |--------------------------------------------------------------------------
    | Created By Relationship
    |--------------------------------------------------------------------------
    */

    public function createdBy()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Updated By Relationship
    |--------------------------------------------------------------------------
    */

    public function updatedBy()
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Deleted By Relationship
    |--------------------------------------------------------------------------
    */

    public function deletedBy()
    {
        return $this->belongsTo(
            User::class,
            'deleted_by'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Scope - Active
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where(
            'status',
            self::STATUS_ACTIVE
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Scope - Inactive
    |--------------------------------------------------------------------------
    */

    public function scopeInactive($query)
    {
        return $query->where(
            'status',
            self::STATUS_INACTIVE
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Scope - Fixed
    |--------------------------------------------------------------------------
    */

    public function scopeFixed($query)
    {
        return $query->where(
            'calculation_type',
            self::CALCULATION_FIXED
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Scope - Per Day
    |--------------------------------------------------------------------------
    */

    public function scopePerDay($query)
    {
        return $query->where(
            'calculation_type',
            self::CALCULATION_PER_DAY
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Scope - Per KM
    |--------------------------------------------------------------------------
    */

    public function scopePerKm($query)
    {
        return $query->where(
            'calculation_type',
            self::CALCULATION_PER_KM
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Scope - Per Hour
    |--------------------------------------------------------------------------
    */

    public function scopePerHour($query)
    {
        return $query->where(
            'calculation_type',
            self::CALCULATION_PER_HOUR
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Helper - Is Fixed
    |--------------------------------------------------------------------------
    */

    public function isFixed(): bool
    {
        return $this->calculation_type ===
            self::CALCULATION_FIXED;
    }


    /*
    |--------------------------------------------------------------------------
    | Helper - Is Per Day
    |--------------------------------------------------------------------------
    */

    public function isPerDay(): bool
    {
        return $this->calculation_type ===
            self::CALCULATION_PER_DAY;
    }


    /*
    |--------------------------------------------------------------------------
    | Helper - Is Per KM
    |--------------------------------------------------------------------------
    */

    public function isPerKm(): bool
    {
        return $this->calculation_type ===
            self::CALCULATION_PER_KM;
    }


    /*
    |--------------------------------------------------------------------------
    | Helper - Is Per Hour
    |--------------------------------------------------------------------------
    */

    public function isPerHour(): bool
    {
        return $this->calculation_type ===
            self::CALCULATION_PER_HOUR;
    }


    /*
    |--------------------------------------------------------------------------
    | Helper - Is Active
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool
    {
        return $this->status ===
            self::STATUS_ACTIVE;
    }


    /*
    |--------------------------------------------------------------------------
    | Helper - Is Inactive
    |--------------------------------------------------------------------------
    */

    public function isInactive(): bool
    {
        return $this->status ===
            self::STATUS_INACTIVE;
    }


    /*
    |--------------------------------------------------------------------------
    | Helper - Calculation Type Label
    |--------------------------------------------------------------------------
    */

    public function getCalculationTypeLabelAttribute(): string
    {
        return match ($this->calculation_type) {

            self::CALCULATION_FIXED =>
                'Fixed Amount',

            self::CALCULATION_PER_DAY =>
                'Per Day',

            self::CALCULATION_PER_KM =>
                'Per KM',

            self::CALCULATION_PER_HOUR =>
                'Per Hour',

            default =>
                'Unknown',
        };
    }


    /*
    |--------------------------------------------------------------------------
    | Helper - Status Label
    |--------------------------------------------------------------------------
    */

    public function getStatusLabelAttribute(): string
    {
        return $this->status
            ? 'Active'
            : 'Inactive';
    }
}