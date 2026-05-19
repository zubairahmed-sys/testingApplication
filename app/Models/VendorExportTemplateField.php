<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorExportTemplateField extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_export_template_id',
        'source_key',
        'target_column',
        'sort_order',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(VendorExportTemplate::class, 'vendor_export_template_id');
    }
}
