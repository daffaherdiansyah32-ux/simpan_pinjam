<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Pinjaman;
use App\Models\Simpanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SimpanPinjamTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_create_an_associated_member(): void
    {
        $this->get(route('register'))->assertOk();

        $this->post(route('register'), [
            'name' => 'Admin Koperasi',
            'email' => 'admin@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $user = User::where('email', 'admin@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($user);

        $this->post(route('anggota.store'), [
            'nomor_anggota' => 'AG-001',
            'nama' => 'Siti Aminah',
            'alamat' => 'Bandung',
            'telepon' => '08123456789',
        ])->assertRedirect(route('anggota.index'));

        $this->assertDatabaseHas('anggotas', [
            'user_id' => $user->id,
            'nomor_anggota' => 'AG-001',
            'nama' => 'Siti Aminah',
        ]);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->post(route('login'), [
            'email' => 'admin@example.test',
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_can_manage_transactions_for_their_members(): void
    {
        $user = User::factory()->create();
        $anggota = Anggota::create([
            'user_id' => $user->id,
            'nomor_anggota' => 'AG-002',
            'nama' => 'Budi Santoso',
            'alamat' => 'Jakarta',
            'telepon' => '08123456780',
        ]);

        $this->actingAs($user)->get(route('anggota.index'))->assertOk()->assertSee('Budi Santoso');
        $this->get(route('dashboard'))->assertOk()->assertSee('Ringkasan koperasi');
        $this->get(route('anggota.create'))->assertOk();
        $this->get(route('anggota.edit', $anggota))->assertOk()->assertSee('Budi Santoso');
        $this->get(route('simpanan.index'))->assertOk();
        $this->get(route('simpanan.create'))->assertOk();
        $this->get(route('pinjaman.index'))->assertOk();
        $this->get(route('pinjaman.create'))->assertOk();

        $this->post(route('simpanan.store'), [
            'anggota_id' => $anggota->id,
            'tanggal' => '2026-11-14',
            'jumlah' => 100000,
            'keterangan' => 'Simpanan awal',
        ])->assertRedirect(route('simpanan.index'));

        $simpanan = Simpanan::firstOrFail();
        $this->get(route('simpanan.index'))->assertOk()->assertSee('Simpanan awal');
        $this->get(route('simpanan.edit', $simpanan))->assertOk();
        $this->assertDatabaseHas('simpanans', ['anggota_id' => $anggota->id, 'jumlah' => 100000]);
        $this->put(route('anggota.update', $anggota), [
            'nomor_anggota' => 'AG-002',
            'nama' => 'Budi Santoso Updated',
            'alamat' => 'Jakarta',
            'telepon' => '08123456780',
        ])->assertRedirect(route('anggota.index'));
        $this->assertDatabaseHas('anggotas', ['id' => $anggota->id, 'nama' => 'Budi Santoso Updated']);

        $this->put(route('simpanan.update', $simpanan), [
            'anggota_id' => $anggota->id,
            'tanggal' => '2026-11-15',
            'jumlah' => 150000,
            'keterangan' => 'Setoran diperbarui',
        ])->assertRedirect(route('simpanan.index'));

        $this->assertDatabaseHas('simpanans', ['id' => $simpanan->id, 'jumlah' => 150000]);

        $this->post(route('pinjaman.store'), [
            'anggota_id' => $anggota->id,
            'tanggal' => '2026-11-14',
            'jumlah' => 500000,
            'status' => 'Belum Lunas',
            'keterangan' => 'Modal usaha',
        ])->assertRedirect(route('pinjaman.index'));

        $pinjaman = Pinjaman::firstOrFail();
        $this->get(route('pinjaman.index'))->assertOk()->assertSee('Modal usaha');
        $this->get(route('pinjaman.edit', $pinjaman))->assertOk();
        $this->assertDatabaseHas('pinjamen', ['anggota_id' => $anggota->id, 'jumlah' => 500000]);
        $this->put(route('pinjaman.update', $pinjaman), [
            'anggota_id' => $anggota->id,
            'tanggal' => '2026-11-15',
            'jumlah' => 450000,
            'status' => 'Lunas',
            'keterangan' => 'Diperbarui',
        ])->assertRedirect(route('pinjaman.index'));
        $this->assertDatabaseHas('pinjamen', ['id' => $pinjaman->id, 'status' => 'Lunas', 'jumlah' => 450000]);

        foreach (['laporan.anggota', 'laporan.simpanan', 'laporan.pinjaman'] as $report) {
            $this->get(route($report))
                ->assertOk()
                ->assertHeader('content-type', 'application/pdf')
                ->assertSee('%PDF');
        }

        $this->delete(route('simpanan.destroy', $simpanan))->assertRedirect(route('simpanan.index'));
        $this->delete(route('pinjaman.destroy', $pinjaman))->assertRedirect(route('pinjaman.index'));
        $this->assertDatabaseMissing('simpanans', ['id' => $simpanan->id]);
        $this->assertDatabaseMissing('pinjamen', ['id' => $pinjaman->id]);
        $this->delete(route('anggota.destroy', $anggota))->assertRedirect(route('anggota.index'));
        $this->assertDatabaseMissing('anggotas', ['id' => $anggota->id]);
    }

    public function test_user_cannot_create_or_view_transactions_for_another_users_member(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $anggota = Anggota::create([
            'user_id' => $owner->id,
            'nomor_anggota' => 'AG-003',
            'nama' => 'Anggota Privat',
            'alamat' => 'Surabaya',
            'telepon' => '08123456781',
        ]);
        $pinjaman = Pinjaman::create([
            'anggota_id' => $anggota->id,
            'tanggal' => '2026-11-14',
            'jumlah' => 300000,
            'status' => 'Belum Lunas',
        ]);

        $this->actingAs($otherUser)->post(route('simpanan.store'), [
            'anggota_id' => $anggota->id,
            'tanggal' => '2026-11-14',
            'jumlah' => 100000,
        ])->assertSessionHasErrors('anggota_id');

        $this->get(route('anggota.edit', $anggota))->assertNotFound();
        $this->get(route('pinjaman.edit', $pinjaman))->assertNotFound();
        $this->get(route('laporan.pinjaman'))->assertOk()->assertDontSee('Anggota Privat');
    }
}
