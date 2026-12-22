<?php

namespace Tests\Feature;

use App\Mail\ContactRequest;
use App\Models\ContactSubmission;
use Database\Seeders\EquipmentSeeder;
use DOMElement;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

/** Every enquiry form on the site is filled in as a visitor would, sent, and must be saved and emailed. */
class EnquiryFormsTest extends TestCase
{
    use RefreshDatabase;

    private const RVIVE = '/equipment/remanufactured-laundry-equipment';

    /** Fields saved in a column of their own (or only used to route the request). */
    private const COLUMNS = [
        'name', 'company', 'email', 'phone', 'location', 'sector', 'equipment', 'equipment_brand', 'machine_type',
        'model_number', 'serial_number', 'part_required', 'request_type', 'urgency', 'message', 'gdpr_consent',
        'marketing_consent', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'page_source',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EquipmentSeeder::class);
    }

    /** Reads the form on a page and fills in every field it offers. */
    private function filledForm(DOMXPath $dom, DOMElement $form): array
    {
        $data = [];
        foreach ($dom->query('.//input|.//select|.//textarea', $form) as $field) {
            $name = $field->getAttribute('name');
            if ($name === '' || $name === '_token' || $field->getAttribute('type') === 'file') {
                continue;
            }
            if ($field->nodeName === 'select') {
                foreach ($dom->query('.//option', $field) as $option) {
                    $value = $option->hasAttribute('value') ? $option->getAttribute('value') : trim($option->textContent);
                    if ($value !== '') {
                        $data[$name] = $value;
                        break;
                    }
                }
                continue;
            }
            $data[$name] = match ($field->getAttribute('type')) {
                'hidden', 'checkbox', 'radio' => $field->getAttribute('value') ?: ($field->getAttribute('type') === 'hidden' ? '' : 'on'),
                'email' => 'visitor@example.com',
                default => "Test $name",
            };
        }

        return $data;
    }

    private function errors(): array
    {
        $errors = session('errors');

        return $errors instanceof \Illuminate\Support\ViewErrorBag ? $errors->all() : array_filter([json_encode($errors)], fn ($e) => $e !== 'null');
    }

    private function formsOn(string $path): array
    {
        $dom = $this->dom($this->get($path)->assertOk()->getContent());

        return [$dom, iterator_to_array($dom->query('//form[contains(@action, "/contact")]'))];
    }

    public function test_every_form_saves_and_emails_the_enquiry(): void
    {
        Mail::fake();
        $sent = 0;
        $paths = array_filter($this->sitemapPaths(), fn ($p) => substr_count($p, '/') < 3);
        $paths = array_unique([...$paths, self::RVIVE]); // not in the sitemap until ILS approves it

        foreach ($paths as $path) {
            [$dom, $forms] = $this->formsOn($path);

            foreach ($forms as $form) {
                RateLimiter::clear('contact-submit:127.0.0.1');
                $this->flushSession();
                $data = $this->filledForm($dom, $form);

                // The "throttle" middleware limits POSTs per minute; it is not what this test checks.
                $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class)
                    ->from($path)->post('/contact', $data);
                $this->assertSame([], $this->errors(), "$path: ".json_encode($data));
                $this->assertNotNull(session('success'), $path);

                $row = ContactSubmission::latest('id')->firstOrFail();
                $this->assertSame(++$sent, ContactSubmission::count(), $path);
                $this->assertSame('visitor@example.com', $row->email, $path);
                $this->assertSame('Test name', $row->name, $path);
                $this->assertSame($data['page_source'], $row->page_source, $path);
                foreach (['equipment_brand', 'machine_type', 'model_number', 'part_required'] as $field) {
                    $this->assertSame($data[$field] ?? null, $row->$field, "$path $field");
                }

                // An answer with no column of its own must reach the message, or ILS never sees it.
                foreach (array_diff_key($data, array_flip(self::COLUMNS)) as $field => $value) {
                    if (trim($value) === '' || in_array($field, ['equipment_type', 'equipment_model'], true)) {
                        continue;
                    }
                    $readable = preg_match('/^[a-z0-9_]+$/', $value) ? ucfirst(str_replace('_', ' ', $value)) : $value;
                    $this->assertStringContainsString($readable, (string) $row->message, "$path $field");
                }
            }
        }

        $this->assertGreaterThan(25, $sent);
        Mail::assertSent(ContactRequest::class, $sent);
    }

    public function test_rvive_form_needs_only_name_email_and_message(): void
    {
        Mail::fake();
        $this->get(self::RVIVE)->assertOk()->assertSee('content="noindex, nofollow"', false)
            ->assertSee('data-keep-source', false); // or the layout script changes the page_source the server looks for
        $this->assertNotContains(self::RVIVE, $this->sitemapPaths());

        $data = ['name' => 'Test', 'company' => '', 'email' => 'visitor@example.com', 'message' => 'A question', 'gdpr_consent' => '1', 'page_source' => 'R+vive information'];
        $this->from(self::RVIVE)->post('/contact', ['message' => ''] + $data)->assertSessionHasErrors('message');
        $this->assertEmpty(session()->getOldInput('company')); // nothing filled in on the visitor's behalf
        $this->from(self::RVIVE)->post('/contact', ['email' => 'nope'] + $data)->assertSessionHasErrors('email');
        $this->from(self::RVIVE)->post('/contact', $data)->assertSessionHasNoErrors();

        Mail::assertSentCount(1);
        Mail::assertSent(ContactRequest::class, fn ($mail) => $mail->envelope()->subject === 'New ILS Enquiry — R+vive information from Test');
    }

    public function test_product_page_form_names_the_product(): void
    {
        Mail::fake();
        \App\Models\Equipment::updateOrCreate(['slug' => 'ws6'], ['name' => 'WS6 Washer', 'category' => 'commercial-washers', 'is_active' => true]);
        [$dom, $forms] = $this->formsOn($path = '/equipment/commercial-washers/ws6');
        $this->assertCount(1, $forms);

        $this->from($path)->post('/contact', ['email' => ''] + $data = $this->filledForm($dom, $forms[0]))->assertSessionHasErrors('email');
        $this->from($path)->post('/contact', $data)->assertSessionHasNoErrors();
        $row = ContactSubmission::firstOrFail();
        $this->assertSame(['WS6 Washer', 'Not requested'], [$row->equipment, $row->phone]);
        Mail::assertSent(ContactRequest::class);
    }

    public function test_a_mail_problem_does_not_lose_the_enquiry(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('smtp down'));
        $this->post('/contact', $this->validEnquiry())->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->assertSame(1, ContactSubmission::count());
    }

    public function test_repairs_form_arrives_as_a_breakdown(): void
    {
        $form = $this->dom($this->get(route('repairs'))->getContent());
        $this->assertSame('breakdown', $form->evaluate('string(//div[@id="repairs-form"]//input[@name="request_type"]/@value)'));
    }

    public function test_every_sector_option_is_accepted(): void
    {
        Mail::fake();
        foreach (['/', '/services', '/contact', '/preventive-maintenance', '/equipment-rental', '/support-aftercare', '/electrolux-partnership', '/resources'] as $path) {
            $this->flushSession(); // the contact page hides its form right after a send
            [$dom, $forms] = $this->formsOn($path);
            foreach ($dom->query('.//select[@name="sector"]/option', $forms[0]) as $option) {
                $value = $option->hasAttribute('value') ? $option->getAttribute('value') : trim($option->textContent);
                if ($value === '') {
                    continue;
                }
                RateLimiter::clear('contact-submit:127.0.0.1');
                $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class)
                    ->post('/contact', ['sector' => $value] + $this->filledForm($dom, $forms[0]))->assertSessionHasNoErrors();
                if ($value !== 'other') {
                    $this->assertNotSame('other', ContactSubmission::latest('id')->value('sector'), "$path: $value");
                }
            }
        }
    }

    public function test_these_pages_have_a_form(): void
    {
        foreach ([
            '/', '/services', '/preventive-maintenance', '/equipment-rental', '/repairs-call-outs', '/support-aftercare',
            '/sectors/healthcare', '/sectors/hospitality', '/sectors/care-facilities', '/sectors/commercial-industrial',
            '/equipment', '/electrolux-partnership', '/about', '/contact', '/resources', '/request-assessment',
            ...array_map(fn ($c) => "/equipment/$c", ['compact-washers-dryers', 'commercial-washers', 'remanufactured-laundry-equipment', 'tumble-dryers', 'ironers', 'finishing-equipment', 'drying-cabinets', 'barrier-washers', 'semi-professional', 'wet-cleaning', 'accessories', 'one-connected']),
        ] as $path) {
            $this->assertCount(1, $this->formsOn($path)[1], $path);
        }
    }

    private function validEnquiry(array $override = []): array
    {
        return array_merge([
            'name' => 'Ann', 'company' => 'Hotel', 'email' => 'ann@example.com', 'phone' => '01', 'location' => 'Dublin',
            'sector' => 'hospitality', 'request_type' => 'parts', 'urgency' => 'planning', 'gdpr_consent' => '1',
        ], $override);
    }

    public function test_consent_and_contact_details_are_required(): void
    {
        Mail::fake();
        foreach (['name', 'email', 'phone', 'gdpr_consent'] as $field) {
            $this->from('/contact')->post('/contact', $this->validEnquiry([$field => '']))->assertSessionHasErrors($field);
        }
        $this->assertSame(0, ContactSubmission::count());
        Mail::assertNothingSent();
    }

    public function test_photos_are_attached_and_other_files_refused(): void
    {
        Mail::fake();
        $this->post('/contact', $this->validEnquiry(['photos' => [UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')]]))->assertSessionHasErrors('photos.0');
        $this->post('/contact', $this->validEnquiry(['photos' => [UploadedFile::fake()->create('a.jpg', 10, 'image/jpeg')]]))->assertSessionHasNoErrors();
        Mail::assertSent(ContactRequest::class, fn ($mail) => count($mail->attachments()) === 1);
    }

    public function test_repeated_enquiries_from_one_visitor_are_limited(): void
    {
        Mail::fake();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/contact', $this->validEnquiry())->assertSessionHasNoErrors();
        }
        $this->post('/contact', $this->validEnquiry())->assertSessionHasErrors('rate_limit');
        $this->assertSame(5, ContactSubmission::count());
    }
}
