<?php

declare(strict_types=1);

namespace Vanadi\L10nKe\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Vanadi\Account\Models\Company;

class Branch extends Model
{
    protected $fillable = [
        'company_id',
        'name',
        'etims_bhf_id',
        'is_headquarters',
    ];

    protected function casts(): array
    {
        return [
            'is_headquarters' => 'boolean',
        ];
    }

    public function getTable(): string
    {
        return config('vanadi-account.table_prefix', 'vanadi_').'branches';
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
