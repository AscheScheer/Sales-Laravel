<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class SalesTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_cannot_read_or_modify_sales_data(): void
    {
        foreach (['dashboard', 'sales', 'brands', 'graphs'] as $url) {
            $this->get('/'.$url)->assertRedirectToRoute('login');
        }
        $this->post('/sales')->assertRedirectToRoute('login');
        $this->delete('/brands/1')->assertRedirectToRoute('login');
    }

    public function test_sign_in_resumes_requested_page_and_logout_ends_access(): void
    {
        $user = User::factory()->create(['password' => 'test-password']);
        $this->get('/brands')->assertRedirectToRoute('login');
        $this->post('/login', ['email' => $user->email, 'password' => 'test-password'])->assertRedirectToRoute('brands.index');
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirectToRoute('login');
        $this->assertGuest();
    }

    public function test_bad_password_does_not_create_a_session(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'wrong-password'])->assertSessionHasErrors(['email' => __('auth.failed')]);
        $this->assertGuest();
    }

    public function test_brands_can_be_created_renamed_and_removed(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/brands', ['name' => 'Sole', 'color' => '#1066ff'])->assertRedirectToRoute('brands.index');
        $brand = Brand::sole();
        $this->assertSame('Sole', $brand->name);
        $this->put('/brands/'.$brand->id, ['name' => 'Sole Shoes', 'color' => '#ffff00'])->assertRedirectToRoute('brands.index');
        $this->get('/brands')->assertOk()->assertSee('Sole Shoes')->assertSee('#ffff00');
        $this->delete('/brands/'.$brand->id)->assertRedirectToRoute('brands.index');
        $this->assertModelMissing($brand);
    }

    public function test_duplicate_brand_and_invalid_color_are_rejected(): void
    {
        Brand::factory()->create(['name' => 'Sole']);
        $this->actingAs(User::factory()->create())->post('/brands', ['name' => 'sole', 'color' => 'red'])
            ->assertSessionHasErrors(['name', 'color']);
        $this->assertDatabaseCount('brands', 1);
    }

    public function test_brand_deletion_preserves_sales_history(): void
    {
        $sale = Sale::factory()->create();
        $this->actingAs(User::factory()->create())->delete('/brands/'.$sale->brand_id)
            ->assertSessionHasErrors(['brand' => 'Reassign or remove this brand’s sales before deleting it.']);
        $this->assertModelExists($sale->brand);
        $this->assertModelExists($sale);
    }

    public function test_sales_use_precise_unit_prices_and_recalculate_totals_on_edit(): void
    {
        $this->freezeTime();
        $this->actingAs(User::factory()->create());
        $brand = Brand::factory()->create();
        $input = ['brand_id' => $brand->id, 'product' => 'Court shoes', 'quantity' => 3, 'unit_price' => '19.99',
            'sold_on' => today()->toDateString(), 'total_cents' => 1];
        $this->post('/sales', $input)->assertRedirectToRoute('sales.index');
        $sale = Sale::sole();
        $this->get('/dashboard')->assertOk()->assertSee('$59.97');
        $this->get('/graphs')->assertOk()->assertViewHas('total', 5997);
        $this->assertSame(5997, $sale->total_cents);
        $this->get('/sales')->assertOk()->assertSee('Court shoes')->assertSee('$59.97');
        $this->get('/sales/'.$sale->id.'/edit')->assertOk()->assertSee('19.99');
        $this->put('/sales/'.$sale->id, ['quantity' => 2, 'unit_price' => '0.29'] + $input)->assertRedirectToRoute('sales.index');
        $this->assertSame(58, $sale->refresh()->total_cents);
        $this->delete('/sales/'.$sale->id)->assertRedirectToRoute('sales.index');
        $this->assertModelMissing($sale);
    }

    public function test_invalid_sale_fields_cannot_change_an_existing_sale(): void
    {
        $this->freezeTime();
        $sale = Sale::factory()->create(['quantity' => 4]);
        $this->actingAs(User::factory()->create())->put('/sales/'.$sale->id, [
            'brand_id' => -1, 'product' => '', 'quantity' => 0, 'unit_price' => '0.023', 'sold_on' => today()->addDay()->toDateString(),
        ])->assertSessionHasErrors(['brand_id', 'product', 'unit_price', 'quantity', 'sold_on']);
        $this->assertSame(4, $sale->refresh()->quantity);
    }

    public function test_search_and_brand_filters_combine_and_product_names_are_escaped(): void
    {
        $brand = Brand::factory()->create(['name' => 'A & B']);
        Sale::factory()->for($brand)->create(['product' => 'Hat <script>']);
        Sale::factory()->for($brand)->create(['product' => 'Shoes']);
        Sale::factory()->create(['product' => 'Other hat']);
        $this->actingAs(User::factory()->create())->get('/sales?search=hat&brand='.$brand->id)
            ->assertOk()->assertSee('A & B')->assertSee('Hat <script>')->assertDontSee('Hat <script>', false)
            ->assertDontSee('Shoes')->assertDontSee('Other hat');
    }

    public function test_dashboard_uses_adjacent_non_overlapping_periods_and_weighted_average(): void
    {
        $this->travelTo(now()->setDate(2026, 4, 18));
        $brand = Brand::factory()->create();
        Sale::factory()->for($brand)->count(4)->sequence(
            ['sold_on' => '2026-04-11', 'quantity' => 8],
            ['sold_on' => '2026-04-12', 'quantity' => 2],
            ['sold_on' => '2026-04-18', 'quantity' => 1],
            ['sold_on' => '2026-04-18', 'quantity' => 3],
        )->create(['unit_price_cents' => 150]);
        $this->actingAs(User::factory()->create())->get('/dashboard?days=7')->assertOk()
            ->assertSee('$9.00')->assertSee('$3.00')
            ->assertViewHas('prior', fn (array $prior) => $prior['revenue'] === 1200)
            ->assertViewHas('chart', fn (array $chart) => $chart['values']->all() === [300, 0, 0, 0, 0, 0, 600]);
    }

    #[TestWith(['month', 'revenue', [300, 600]])]
    #[TestWith(['week', 'units', [3, 0]])]
    #[TestWith(['day', 'sales', [1, 1, 0]])]
    public function test_graph_filters_dates_and_brands_and_groups_calendar_periods(string $interval, string $metric, array $expected): void
    {
        $this->travelTo(now()->setDate(2026, 4, 18));
        $brand = Brand::factory()->create();
        Sale::factory()->for($brand)->count(3)->sequence(
            ['sold_on' => '2026-01-31', 'quantity' => 5],
            ['sold_on' => '2026-02-28', 'quantity' => 1],
            ['sold_on' => '2026-03-01', 'quantity' => 2],
        )->create(['unit_price_cents' => 300]);
        Sale::factory()->create(['sold_on' => '2026-03-01']);
        $this->actingAs(User::factory()->create())->get(route('graphs', [
            'interval' => $interval, 'metric' => $metric, 'type' => 'bar', 'brand' => $brand->id, 'from' => '2026-02-28', 'to' => '2026-03-02',
        ]))->assertOk()->assertSee($brand->name)
            ->assertViewHas('chart', fn (array $chart) => $chart['type'] === 'bar' && $chart['values']->all() === $expected);
    }

    public function test_empty_workspace_renders_dashboard_and_zero_graph(): void
    {
        $this->freezeTime();
        $this->actingAs(User::factory()->create());
        $this->get('/dashboard')->assertOk()->assertSee('No sales in this period.');
        $this->get('/graphs')->assertOk()->assertSee('No sales in this range.');
        $this->get('/sales/create')->assertOk()->assertSee('Create a brand');
    }

    public function test_invalid_graph_options_and_excessive_date_ranges_are_rejected(): void
    {
        $this->travelTo(now()->setDate(2026, 4, 18));
        $this->actingAs(User::factory()->create());
        $this->get('/graphs?type=bad&metric=bad&interval=bad&brand=-1&from=2026-04-18&to=2026-04-01')
            ->assertRedirect()
            ->assertSessionHasErrors(['type', 'metric', 'interval', 'brand', 'to']);
        $this->get('/graphs?from=2022-01-01&to=2025-01-01')
            ->assertRedirectToRoute('graphs')
            ->assertSessionHasErrors(['to' => 'Choose a range of 366 days or fewer.']);
    }
}
