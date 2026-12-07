<?php

namespace Tests\Feature;

use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogSeeder::class);
    }

    public function test_it_lists_categories(): void
    {
        $this->getJson('/api/v1/categories?lang=en')
            ->assertOk()
            ->assertJsonCount(11, 'data')
            ->assertJsonFragment(['slug' => 'dauphins', 'label' => 'Swimming with dolphins']);
    }

    public function test_it_lists_activities_in_the_requested_language(): void
    {
        $fr = $this->getJson('/api/v1/activities?lang=fr&view=card')->assertOk();
        $en = $this->getJson('/api/v1/activities?lang=en&view=card')->assertOk();

        $this->assertNotSame($fr->json('data.0.name'), $en->json('data.0.name'));
        $this->assertArrayNotHasKey('stops', $fr->json('data.0'));
    }

    public function test_lang_all_returns_both_languages(): void
    {
        $this->getJson('/api/v1/activities/dauphins-volcans?lang=all')
            ->assertOk()
            ->assertJsonStructure(['data' => ['name' => ['fr', 'en'], 'facts' => [['label' => ['fr', 'en'], 'value' => ['fr', 'en']]]]]);

        $this->getJson('/api/v1/categories?lang=all')
            ->assertOk()
            ->assertJsonPath('data.0.label.en', 'Land excursions');
    }

    public function test_it_filters_by_type_and_category(): void
    {
        $this->getJson('/api/v1/activities?type=circuit')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson('/api/v1/activities?category=dauphins')
            ->assertOk()
            ->assertJsonFragment(['slug' => 'dauphins-volcans']);
    }

    public function test_exclusive_category_groups_activities_with_a_private_option(): void
    {
        $response = $this->getJson('/api/v1/activities?category=exclusives&per_page=100')->assertOk();

        foreach ($response->json('data') as $activity) {
            $this->assertNotNull($activity['private_price']);
        }
    }

    public function test_it_shows_one_activity_with_its_details(): void
    {
        $this->getJson('/api/v1/activities/dauphins-volcans')
            ->assertOk()
            ->assertJsonPath('data.price', 204)
            ->assertJsonPath('data.private_price', 549)
            ->assertJsonPath('data.slots', ['07:30'])
            ->assertJsonStructure(['data' => ['stops', 'included', 'excluded', 'notes', 'bring', 'facts']]);
    }

    public function test_unknown_activity_returns_404_json(): void
    {
        $this->getJson('/api/v1/activities/inconnue')->assertNotFound();
    }

    public function test_it_returns_related_activities(): void
    {
        $this->getJson('/api/v1/activities/dauphins-volcans/related')
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_it_exposes_contact_settings(): void
    {
        $this->getJson('/api/v1/settings/contact')
            ->assertOk()
            ->assertJsonPath('data.phone_display', '+230 5919 1420');
    }
}
