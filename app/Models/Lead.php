<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Someone who asked for a guide or signed up to the newsletter. Admin → Downloads & Newsletter. */
class Lead extends Model
{
    public const TYPES = ['download' => 'Guide download', 'newsletter' => 'Newsletter'];

    public const MARKETING_TEXT = 'I would like to receive occasional updates from Irish Laundry Systems by email. I can unsubscribe at any time.';

    protected $fillable = [
        'type', 'email', 'name', 'company', 'resource_title', 'resource_slug', 'gdpr_consent', 'marketing_consent', 'consent_text',
        'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'page_source',
    ];

    protected $casts = ['gdpr_consent' => 'boolean', 'marketing_consent' => 'boolean'];
}
