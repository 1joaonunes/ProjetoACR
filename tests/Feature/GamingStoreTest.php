<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;

test('homepage renders products and categories', function () {
    $category = Category::create(['Name' => 'Consolas']);
    $user = User::create([
        'name' => 'Admin User',
        'email' => 'admin_test@test.com',
        'password' => bcrypt('password'),
        'isAdmin' => true,
    ]);

    $product = Product::create([
        'Name' => 'PlayStation 5 Pro',
        'Description' => 'Consola de última geração',
        'img' => 'https://example.com/ps5.jpg',
        'Cost' => 799.99,
        'owner_id' => $user->id,
        'category_id' => $category->id,
    ]);

    $response = $this->get(route('products.index'));

    $response->assertStatus(200);
    $response->assertSee('PlayStation 5 Pro');
    $response->assertSee('Consolas');
});

test('products can be filtered by category', function () {
    $cat1 = Category::create(['Name' => 'PC Gaming']);
    $cat2 = Category::create(['Name' => 'Acessórios']);

    $user = User::create([
        'name' => 'Admin User',
        'email' => 'admin_filter@test.com',
        'password' => bcrypt('password'),
        'isAdmin' => true,
    ]);

    Product::create([
        'Name' => 'Razer Mouse',
        'Description' => 'Rato gaming',
        'img' => 'https://example.com/mouse.jpg',
        'Cost' => 89.99,
        'owner_id' => $user->id,
        'category_id' => $cat2->id,
    ]);

    $response = $this->get(route('categories.products', $cat2->id));

    $response->assertStatus(200);
    $response->assertSee('Razer Mouse');
});

test('product details page shows correct information', function () {
    $cat = Category::create(['Name' => 'Placas Gráficas']);
    $user = User::create([
        'name' => 'Admin User',
        'email' => 'admin_show@test.com',
        'password' => bcrypt('password'),
        'isAdmin' => true,
    ]);

    $product = Product::create([
        'Name' => 'RTX 5090',
        'Description' => 'GPU topo de gama',
        'img' => 'https://example.com/rtx5090.jpg',
        'Cost' => 2499.00,
        'owner_id' => $user->id,
        'category_id' => $cat->id,
    ]);

    $response = $this->get(route('products.show', $product->id));

    $response->assertStatus(200);
    $response->assertSee('RTX 5090');
    $response->assertSee('GPU topo de gama');
    $response->assertSee('Placas Gráficas');
});

test('only admin can create, update, and delete products', function () {
    $cat = Category::create(['Name' => 'Monitores']);
    $admin = User::create([
        'name' => 'Admin',
        'email' => 'admin_crud@test.com',
        'password' => bcrypt('password'),
        'isAdmin' => true,
    ]);
    $client = User::create([
        'name' => 'Client',
        'email' => 'client_crud@test.com',
        'password' => bcrypt('password'),
        'isAdmin' => false,
    ]);

    // Client forbidden
    $this->actingAs($client)
        ->get(route('products.create'))
        ->assertStatus(302);

    // Admin allowed to create
    $this->actingAs($admin)
        ->get(route('products.create'))
        ->assertStatus(200);

    $createResponse = $this->actingAs($admin)
        ->post(route('products.store'), [
            'name' => 'Monitor OLED 240Hz',
            'desc' => 'Monitor ultra-rápido para eSports',
            'cat' => $cat->id,
            'cost' => 899.00,
            'img' => 'https://example.com/oled.jpg',
        ]);

    $createResponse->assertStatus(302);
    $product = Product::where('Name', 'Monitor OLED 240Hz')->first();
    expect($product)->not->toBeNull();

    // Admin updates product
    $updateResponse = $this->actingAs($admin)
        ->put(route('products.update', $product->id), [
            'name' => 'Monitor OLED 360Hz',
            'desc' => 'Monitor atualizado',
            'cat' => $cat->id,
            'cost' => 999.00,
            'img' => 'https://example.com/oled.jpg',
        ]);

    $updateResponse->assertStatus(302);
    expect($product->fresh()->Name)->toBe('Monitor OLED 360Hz');

    // Admin deletes product
    $deleteResponse = $this->actingAs($admin)
        ->delete(route('products.destroy', $product->id));

    $deleteResponse->assertRedirect(route('products.index'));
    expect(Product::find($product->id))->toBeNull();
});

test('only admin can manage categories', function () {
    $admin = User::create([
        'name' => 'Admin',
        'email' => 'admin_cat@test.com',
        'password' => bcrypt('password'),
        'isAdmin' => true,
    ]);
    $client = User::create([
        'name' => 'Client',
        'email' => 'client_cat@test.com',
        'password' => bcrypt('password'),
        'isAdmin' => false,
    ]);

    $this->actingAs($client)
        ->get(route('categories.index'))
        ->assertStatus(302);

    $this->actingAs($admin)
        ->get(route('categories.index'))
        ->assertStatus(200);

    $this->actingAs($admin)
        ->post(route('categories.store'), ['name' => 'Cadeiras Gaming'])
        ->assertRedirect(route('categories.index'));

    $cat = Category::where('Name', 'Cadeiras Gaming')->first();
    expect($cat)->not->toBeNull();

    $this->actingAs($admin)
        ->put(route('categories.update', $cat->id), ['name' => 'Cadeiras Ergonómicas'])
        ->assertRedirect(route('categories.index'));

    expect($cat->fresh()->Name)->toBe('Cadeiras Ergonómicas');

    $this->actingAs($admin)
        ->delete(route('categories.destroy', $cat->id))
        ->assertRedirect(route('categories.index'));

    expect(Category::find($cat->id))->toBeNull();
});

test('client can purchase a product and view my purchases', function () {
    $cat = Category::create(['Name' => 'Jogos']);
    $admin = User::create([
        'name' => 'Admin',
        'email' => 'admin_sale@test.com',
        'password' => bcrypt('password'),
        'isAdmin' => true,
    ]);
    $client = User::create([
        'name' => 'Client Gamer',
        'email' => 'gamer@test.com',
        'password' => bcrypt('password'),
        'isAdmin' => false,
    ]);

    $product = Product::create([
        'Name' => 'Elden Ring',
        'Description' => 'RPG de Ação',
        'img' => 'https://example.com/elden.jpg',
        'Cost' => 59.99,
        'owner_id' => $admin->id,
        'category_id' => $cat->id,
    ]);

    $buyResponse = $this->actingAs($client)
        ->post(route('sales.store', $product->id));

    $buyResponse->assertRedirect(route('sales.index'));

    $sale = Sale::where('client_id', $client->id)->where('product_id', $product->id)->first();
    expect($sale)->not->toBeNull();

    $salesPageResponse = $this->actingAs($client)
        ->get(route('sales.index'));

    $salesPageResponse->assertStatus(200);
    $salesPageResponse->assertSee('Elden Ring');
    $salesPageResponse->assertSee('59.99');
});

test('dashboard displays appropriate links for admin and client', function () {
    $admin = User::create([
        'name' => 'Admin',
        'email' => 'admin_dash@test.com',
        'password' => bcrypt('password'),
        'isAdmin' => true,
    ]);
    $client = User::create([
        'name' => 'Client',
        'email' => 'client_dash@test.com',
        'password' => bcrypt('password'),
        'isAdmin' => false,
    ]);

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertSee('Criar produtos')
        ->assertSee('Ver categorias')
        ->assertSee('Criar categorias')
        ->assertDontSee('As minhas compras');

    $this->actingAs($client)
        ->get(route('dashboard'))
        ->assertSee('Ver produtos')
        ->assertSee('As minhas compras')
        ->assertDontSee('Criar produtos')
        ->assertDontSee('Criar categorias');
});
