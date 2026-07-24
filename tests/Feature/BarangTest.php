<?php

use App\Models\Barang;
use App\Models\User;

// ─── Helper ───────────────────────────────────────────────────────────────────
function loginUser(): User
{
    $user = User::factory()->create();
    test()->actingAs($user);
    return $user;
}

// ══════════════════════════════════════════════════════════════════════════════
// MODEL UNIT TESTS
// ══════════════════════════════════════════════════════════════════════════════

describe('Barang Model', function () {

    test('dapat dibuat dengan atribut yang valid', function () {
        $barang = Barang::factory()->create([
            'item_code' => 'BRG-001',
            'item_name' => 'Laptop Asus',
            'category'  => 'Elektronik',
            'stock'     => 10,
            'price'     => 8500000,
        ]);

        expect($barang)->toBeInstanceOf(Barang::class)
            ->and($barang->item_code)->toBe('BRG-001')
            ->and($barang->item_name)->toBe('Laptop Asus')
            ->and($barang->category)->toBe('Elektronik')
            ->and($barang->stock)->toBe(10)
            ->and((float) $barang->price)->toBe(8500000.0);
    });

    test('tersimpan di tabel items', function () {
        $barang = Barang::factory()->create();

        $this->assertDatabaseHas('items', [
            'id' => $barang->id,
        ]);
    });

    test('fillable mencakup semua kolom yang diperlukan', function () {
        $barang = new Barang();
        $fillable = $barang->getFillable();

        expect($fillable)->toContain('item_code')
            ->toContain('item_name')
            ->toContain('category')
            ->toContain('stock')
            ->toContain('price');
    });

    test('dapat dihapus dari database', function () {
        $barang = Barang::factory()->create();
        $id     = $barang->id;

        $barang->delete();

        $this->assertDatabaseMissing('items', ['id' => $id]);
    });

    test('dapat diperbarui', function () {
        $barang = Barang::factory()->create(['item_name' => 'Nama Lama']);
        $barang->update(['item_name' => 'Nama Baru']);

        $this->assertDatabaseHas('items', ['id' => $barang->id, 'item_name' => 'Nama Baru']);
    });
});

// ══════════════════════════════════════════════════════════════════════════════
// FEATURE TESTS — DAFTAR BARANG (INDEX)
// ══════════════════════════════════════════════════════════════════════════════

describe('Halaman Daftar Barang', function () {

    test('guest tidak bisa mengakses halaman barang', function () {
        $response = $this->get(route('barangs.index'));
        $response->assertRedirect(route('login'));
    });

    test('user yang login bisa melihat daftar barang', function () {
        loginUser();
        Barang::factory(3)->create();

        $response = $this->get(route('barangs.index'));

        $response->assertOk()
                 ->assertViewIs('barangs.index')
                 ->assertViewHas('barangs');
    });

    test('pencarian LIKE berdasarkan item_name berhasil', function () {
        loginUser();
        Barang::factory()->create(['item_name' => 'Laptop Gaming']);
        Barang::factory()->create(['item_name' => 'Mouse Wireless']);

        $response = $this->get(route('barangs.index', ['search' => 'Laptop']));

        $response->assertOk()
                 ->assertSee('Laptop Gaming')
                 ->assertDontSee('Mouse Wireless');
    });

    test('pencarian LIKE berdasarkan item_code berhasil', function () {
        loginUser();
        Barang::factory()->create(['item_code' => 'BRG-99999', 'item_name' => 'Produk X']);
        Barang::factory()->create(['item_code' => 'BRG-00001', 'item_name' => 'Produk Y']);

        $response = $this->get(route('barangs.index', ['search' => 'BRG-99999']));

        $response->assertOk()
                 ->assertSee('Produk X')
                 ->assertDontSee('Produk Y');
    });

    test('pencarian LIKE berdasarkan category berhasil', function () {
        loginUser();
        Barang::factory()->create(['item_name' => 'Baju Polo', 'category' => 'Pakaian']);
        Barang::factory()->create(['item_name' => 'Headset Pro', 'category' => 'Elektronik']);

        $response = $this->get(route('barangs.index', ['search' => 'Pakaian']));

        $response->assertOk()
                 ->assertSee('Baju Polo')
                 ->assertDontSee('Headset Pro');
    });

    test('halaman menampilkan pesan jika tidak ada data', function () {
        loginUser();

        $response = $this->get(route('barangs.index'));

        $response->assertOk()
                 ->assertSee('Tidak ada data barang.');
    });
});

// ══════════════════════════════════════════════════════════════════════════════
// FEATURE TESTS — TAMBAH BARANG (CREATE & STORE)
// ══════════════════════════════════════════════════════════════════════════════

describe('Tambah Barang', function () {

    test('user yang login dapat mengakses form tambah barang', function () {
        loginUser();

        $response = $this->get(route('barangs.create'));

        $response->assertOk()
                 ->assertViewIs('barangs.create');
    });

    test('berhasil menyimpan barang baru dengan data valid', function () {
        loginUser();

        $response = $this->post(route('barangs.store'), [
            'item_code' => 'TST-001',
            'item_name' => 'Barang Test',
            'category'  => 'Test Kategori',
            'stock'     => 5,
            'price'     => 150000,
        ]);

        $response->assertRedirect(route('barangs.index'))
                 ->assertSessionHas('success');

        $this->assertDatabaseHas('items', [
            'item_code' => 'TST-001',
            'item_name' => 'Barang Test',
        ]);
    });

    test('gagal menyimpan jika item_code duplikat', function () {
        loginUser();
        Barang::factory()->create(['item_code' => 'DUP-001']);

        $response = $this->post(route('barangs.store'), [
            'item_code' => 'DUP-001',
            'item_name' => 'Barang Duplikat',
            'category'  => 'Elektronik',
            'stock'     => 1,
            'price'     => 100000,
        ]);

        $response->assertSessionHasErrors('item_code');
    });

    test('gagal menyimpan jika field wajib kosong', function () {
        loginUser();

        $response = $this->post(route('barangs.store'), []);

        $response->assertSessionHasErrors(['item_code', 'item_name', 'category', 'stock', 'price']);
    });

    test('gagal menyimpan jika stok bernilai negatif', function () {
        loginUser();

        $response = $this->post(route('barangs.store'), [
            'item_code' => 'TST-002',
            'item_name' => 'Barang Test',
            'category'  => 'Tes',
            'stock'     => -1,
            'price'     => 1000,
        ]);

        $response->assertSessionHasErrors('stock');
    });
});

// ══════════════════════════════════════════════════════════════════════════════
// FEATURE TESTS — EDIT & UPDATE BARANG
// ══════════════════════════════════════════════════════════════════════════════

describe('Edit Barang', function () {

    test('user yang login dapat mengakses form edit barang', function () {
        loginUser();
        $barang = Barang::factory()->create();

        $response = $this->get(route('barangs.edit', $barang));

        $response->assertOk()
                 ->assertViewIs('barangs.edit')
                 ->assertViewHas('barang', $barang);
    });

    test('berhasil memperbarui data barang dengan data valid', function () {
        loginUser();
        $barang = Barang::factory()->create(['item_name' => 'Nama Lama']);

        $response = $this->put(route('barangs.update', $barang), [
            'item_code' => $barang->item_code,
            'item_name' => 'Nama Baru',
            'category'  => $barang->category,
            'stock'     => $barang->stock,
            'price'     => $barang->price,
        ]);

        $response->assertRedirect(route('barangs.index'))
                 ->assertSessionHas('success');

        $this->assertDatabaseHas('items', [
            'id'        => $barang->id,
            'item_name' => 'Nama Baru',
        ]);
    });

    test('tidak bisa update dengan item_code milik barang lain', function () {
        loginUser();
        $barang1 = Barang::factory()->create(['item_code' => 'KODE-A']);
        $barang2 = Barang::factory()->create(['item_code' => 'KODE-B']);

        $response = $this->put(route('barangs.update', $barang2), [
            'item_code' => 'KODE-A',  // sudah dipakai barang1
            'item_name' => 'Coba Duplikat',
            'category'  => 'Tes',
            'stock'     => 1,
            'price'     => 1000,
        ]);

        $response->assertSessionHasErrors('item_code');
    });
});

// ══════════════════════════════════════════════════════════════════════════════
// FEATURE TESTS — DETAIL & HAPUS BARANG
// ══════════════════════════════════════════════════════════════════════════════

describe('Detail Barang', function () {

    test('user yang login dapat melihat detail barang', function () {
        loginUser();
        $barang = Barang::factory()->create(['item_name' => 'Produk Detail']);

        $response = $this->get(route('barangs.show', $barang));

        $response->assertOk()
                 ->assertViewIs('barangs.show')
                 ->assertSee('Produk Detail');
    });
});

describe('Hapus Barang', function () {

    test('berhasil menghapus barang dari database', function () {
        loginUser();
        $barang = Barang::factory()->create();

        $response = $this->delete(route('barangs.destroy', $barang));

        $response->assertRedirect(route('barangs.index'))
                 ->assertSessionHas('success');

        $this->assertDatabaseMissing('items', ['id' => $barang->id]);
    });
});

// ══════════════════════════════════════════════════════════════════════════════
// FEATURE TESTS — DASHBOARD
// ══════════════════════════════════════════════════════════════════════════════

describe('Dashboard', function () {

    test('guest tidak bisa mengakses dashboard', function () {
        $this->get(route('dashboard'))
             ->assertRedirect(route('login'));
    });

    test('user yang login bisa mengakses dashboard', function () {
        loginUser();

        $this->get(route('dashboard'))
             ->assertOk()
             ->assertViewIs('dashboard');
    });

    test('dashboard menampilkan statistik barang yang benar', function () {
        loginUser();
        Barang::factory()->create(['stock' => 10, 'price' => 5000]);
        Barang::factory()->create(['stock' => 20, 'price' => 10000]);

        $response = $this->get(route('dashboard'));

        $response->assertOk()
                 ->assertViewHas('totalBarang', 2)
                 ->assertViewHas('totalStok', 30);
    });
});
