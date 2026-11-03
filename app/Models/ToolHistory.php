<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'tool_key',
    'input_files',
    'options',
    'output_name',
    'output_mime_type',
    'output_size',
    'result_token',
    'status',
    'finished_at',
])]
class ToolHistory extends Model
{
    protected function casts(): array
    {
        return [
            'input_files' => 'array',
            'options' => 'array',
            'finished_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
