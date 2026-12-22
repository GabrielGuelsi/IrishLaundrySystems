<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactSubmission extends Model
{
    /** Saved value => how the admin and the email show it. */
    public const REQUEST_TYPES = [
        'contract' => 'Contract', 'rental' => 'Rental', 'breakdown' => 'Breakdown',
        'parts' => 'Parts', 'equipment_quote' => 'Equipment Quote', 'other' => 'Other',
    ];

    public const URGENCIES = ['today' => 'Today', '24_48h' => '24–48 hours', 'this_week' => 'This week', 'planning' => 'Planning ahead'];

    public const SECTORS = [
        'healthcare' => 'Healthcare', 'hospitality' => 'Hospitality', 'care' => 'Care Facilities',
        'commercial' => 'Commercial & Industrial', 'other' => 'Other',
    ];

    protected $casts = ['gdpr_consent' => 'boolean', 'marketing_consent' => 'boolean'];

    protected $fillable = [
        'name',
        'company',
        'email',
        'phone',
        'location',
        'sector',
        'request_type',
        'urgency',
        'equipment',
        'equipment_brand',
        'machine_type',
        'model_number',
        'serial_number',
        'part_required',
        'message',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_content',
        'utm_term',
        'page_source',
        'gdpr_consent',
        'marketing_consent',
    ];
}
