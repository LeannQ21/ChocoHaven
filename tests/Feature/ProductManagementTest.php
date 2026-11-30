<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    private function staff(): User
    {
        return User::create([
            'username' => 'producttester',
            'full_name' => 'Product Test Staff',
            'password' => 'TestPassword123!',
        ]);
    }

    private function product(array $attributes = []): Product
    {
        return Product::create(array_merge([
            'name' => 'Milk Chocolate',
            'price' => '125.50',
            'stock_quantity' => 20,
        ], $attributes));
    }

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Dark Chocolate',
            'price' => '150.25',
            'stock_quantity' => 30,
        ], $overrides);
    }

    public function test_guests_cannot_access_product_routes(): void
    {
        $product = $this->product();

        $this->getJson(route('products.index'))
            ->assertUnauthorized();

        $this->getJson(route('products.create'))
            ->assertUnauthorized();

        $this->postJson(
            route('products.store'),
            $this->validData()
        )->assertUnauthorized();

        $this->getJson(route('products.edit', $product))
            ->assertUnauthorized();

        $this->putJson(
            route('products.update', $product),
            $this->validData()
        )->assertUnauthorized();

        $this->deleteJson(route('products.destroy', $product))
            ->assertUnauthorized();

        $this->assertDatabaseCount('products', 1);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Milk Chocolate',
            'deleted_at' => null,
        ]);
    }

    public function test_staff_can_view_product_pages(): void
    {
        $staff = $this->staff();
        $product = $this->product();

        $this->actingAs($staff)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Milk Chocolate')
            ->assertSee('125.50');

        $this->get(route('products.create'))
            ->assertOk()
            ->assertSee('Add Product');

        $this->get(route('products.edit', $product))
            ->assertOk()
            ->assertSee('Milk Chocolate');
    }

    public function test_empty_list_shows_an_empty_state(): void
    {
        $this->actingAs($this->staff())
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('No products yet.');
    }

    public function test_staff_can_create_a_product_with_an_image(): void
    {
        $data = $this->validData([
            'image' => UploadedFile::fake()
                ->image('chocolate.jpg', 300, 300)
                ->size(200),
        ]);

        $this->actingAs($this->staff())
            ->post(route('products.store'), $data)
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('products.index'));

        $product = Product::where('name', 'Dark Chocolate')
            ->firstOrFail();

        $this->assertSame('150.25', $product->price);
        $this->assertSame(30, $product->stock_quantity);
        $this->assertNotNull($product->image);

        Storage::disk('public')->assertExists($product->image);
    }

    public function test_staff_can_create_a_product_without_an_image(): void
    {
        $this->actingAs($this->staff())
            ->post(route('products.store'), $this->validData())
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'Dark Chocolate',
            'stock_quantity' => 30,
            'image' => null,
        ]);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('No image');
    }

    public function test_invalid_product_fields_are_rejected(): void
    {
        $this->actingAs($this->staff());

        $cases = [
            ['name', ''],
            ['name', str_repeat('a', 101)],
            ['price', ''],
            ['price', '0'],
            ['price', '-1'],
            ['price', '12.345'],
            ['price', '100000000.00'],
            ['stock_quantity', '-1'],
            ['stock_quantity', '1.5'],
        ];

        foreach ($cases as [$field, $value]) {
            $this->post(
                route('products.store'),
                $this->validData([$field => $value])
            )->assertSessionHasErrors($field);
        }

        $this->assertDatabaseCount('products', 0);
    }

    public function test_invalid_image_uploads_are_rejected(): void
    {
        $this->actingAs($this->staff());

        $files = [
            UploadedFile::fake()->create(
                'document.pdf',
                100,
                'application/pdf'
            ),
            UploadedFile::fake()
                ->image('oversized.jpg', 100, 100)
                ->size(2049),
            UploadedFile::fake()
                ->image('too-wide.jpg', 4097, 10),
        ];

        foreach ($files as $file) {
            $this->post(
                route('products.store'),
                $this->validData(['image' => $file])
            )->assertSessionHasErrors('image');
        }

        $this->assertDatabaseCount('products', 0);

        $this->assertCount(
            0,
            Storage::disk('public')->allFiles()
        );
    }

    public function test_update_without_an_image_preserves_the_existing_image(): void
    {
        Storage::disk('public')->put(
            'products/original.jpg',
            'existing image contents'
        );

        $product = $this->product([
            'image' => 'products/original.jpg',
        ]);

        $this->actingAs($this->staff())
            ->put(
                route('products.update', $product),
                $this->validData([
                    'name' => 'Updated Chocolate',
                    'price' => '175.00',
                    'stock_quantity' => 8,
                ])
            )
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('products.index'));

        $product->refresh();

        $this->assertSame('Updated Chocolate', $product->name);
        $this->assertSame('175.00', $product->price);
        $this->assertSame(8, $product->stock_quantity);
        $this->assertSame(
            'products/original.jpg',
            $product->image
        );

        Storage::disk('public')
            ->assertExists('products/original.jpg');
    }

    public function test_replacing_an_image_removes_the_old_file(): void
    {
        Storage::disk('public')->put(
            'products/old.jpg',
            'old image contents'
        );

        $product = $this->product([
            'image' => 'products/old.jpg',
        ]);

        $this->actingAs($this->staff())
            ->put(
                route('products.update', $product),
                $this->validData([
                    'image' => UploadedFile::fake()
                        ->image('replacement.png', 200, 200),
                ])
            )
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('products.index'));

        $product->refresh();

        $this->assertNotSame('products/old.jpg', $product->image);

        Storage::disk('public')->assertExists($product->image);
        Storage::disk('public')->assertMissing('products/old.jpg');
    }

    public function test_invalid_update_preserves_existing_product_data(): void
    {
        $product = $this->product();

        $this->actingAs($this->staff())
            ->put(
                route('products.update', $product),
                $this->validData([
                    'price' => '-10',
                ])
            )
            ->assertSessionHasErrors('price');

        $product->refresh();

        $this->assertSame('Milk Chocolate', $product->name);
        $this->assertSame('125.50', $product->price);
        $this->assertSame(20, $product->stock_quantity);
    }

    public function test_archiving_preserves_the_product_and_its_image(): void
    {
        Storage::disk('public')->put(
            'products/keep.jpg',
            'image contents'
        );

        $product = $this->product([
            'image' => 'products/keep.jpg',
        ]);

        $this->actingAs($this->staff())
            ->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        $this->assertSoftDeleted('products', [
            'id' => $product->id,
        ]);

        $this->assertNotNull(
            Product::withTrashed()->find($product->id)
        );

        Storage::disk('public')->assertExists('products/keep.jpg');

        $this->get(route('products.index'))
            ->assertOk()
            ->assertDontSee('Milk Chocolate');
    }

    public function test_archived_products_cannot_be_edited_or_updated(): void
    {
        $product = $this->product();

        $product->delete();

        $this->actingAs($this->staff())
            ->get(route('products.edit', $product))
            ->assertNotFound();

        $this->put(
            route('products.update', $product),
            $this->validData()
        )->assertNotFound();

        $this->assertSoftDeleted('products', [
            'id' => $product->id,
            'name' => 'Milk Chocolate',
        ]);
    }
}