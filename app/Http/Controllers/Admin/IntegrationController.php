<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\HubSpotForm;
use Closure;
use Illuminate\Http\Request;

/** Admin → Integrations: HubSpot and Google Tag Manager. Only identifiers are saved, never code. */
class IntegrationController extends Controller
{
    public function edit()
    {
        return view('admin.integrations.edit');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'hubspot_portal_id' => ['nullable', 'required_if:hubspot_tracking,1', 'regex:/^\d{3,12}$/'],
            'hubspot_region' => ['nullable', 'regex:/^[a-z]{2}\d$/'],
            'hubspot_tracking' => 'nullable|boolean',
            'gtm_container_id' => ['nullable', 'regex:/^GTM-[A-Z0-9]{4,12}$/'],
            'hubspot_newsletter_form' => ['nullable', 'string', 'max:5000', self::hubspotRule()],
            'hubspot_download_form' => ['nullable', 'string', 'max:5000', self::hubspotRule()],
            'hubspot_resource_field' => ['nullable', 'regex:/^[a-z][a-z0-9_]{0,99}$/'],
        ], [
            'hubspot_portal_id.required_if' => 'The tracking code needs the portal ID.',
            'hubspot_portal_id.regex' => 'The portal ID (Hub ID) has only numbers.',
            'gtm_container_id.regex' => 'The container ID looks like GTM-ABC1234.',
            'hubspot_resource_field.regex' => 'Use the internal name of the HubSpot property: lowercase letters, numbers and underscores.',
        ]);

        $data += array_fill_keys(['hubspot_portal_id', 'hubspot_region', 'gtm_container_id', 'hubspot_resource_field'], null);
        foreach (['hubspot_newsletter_form', 'hubspot_download_form'] as $form) {
            $data[$form] = (string) HubSpotForm::parse($data[$form] ?? null);
        }
        $data['hubspot_tracking'] = $request->boolean('hubspot_tracking') ? '1' : '';
        Setting::store($data);

        return redirect()->route('admin.integrations.edit')->with('success', 'Integrations saved.');
    }

    public static function hubspotRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) {
            if (! HubSpotForm::parse($value)) {
                $fail('This is not a HubSpot form embed code. In HubSpot, open the form, choose Share → Embed code, and paste it here complete.');
            }
        };
    }
}
