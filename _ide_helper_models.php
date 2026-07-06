<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $tanggal
 * @property string $nama_bahan
 * @property int $jumlah
 * @property string $satuan
 * @property string $kategori
 * @property int $total
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BarangKeluar newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BarangKeluar newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BarangKeluar query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BarangKeluar whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BarangKeluar whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BarangKeluar whereJumlah($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BarangKeluar whereKategori($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BarangKeluar whereNamaBahan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BarangKeluar whereSatuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BarangKeluar whereTanggal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BarangKeluar whereTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BarangKeluar whereUpdatedAt($value)
 */
	class BarangKeluar extends \Eloquent {}
}

namespace App\Models{
/**
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pemasukan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pemasukan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pemasukan query()
 */
	class Pemasukan extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $tanggal
 * @property string $nama_bahan
 * @property string $kategori
 * @property int $jumlah
 * @property string $satuan
 * @property int $harga_satuan
 * @property int $total
 * @property string|null $supplier
 * @property string $metode_pembayaran
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengeluaran newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengeluaran newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengeluaran query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengeluaran whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengeluaran whereHargaSatuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengeluaran whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengeluaran whereJumlah($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengeluaran whereKategori($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengeluaran whereMetodePembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengeluaran whereNamaBahan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengeluaran whereSatuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengeluaran whereSupplier($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengeluaran whereTanggal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengeluaran whereTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengeluaran whereUpdatedAt($value)
 */
	class Pengeluaran extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nama_barang
 * @property string $kategori
 * @property int $stok_tersedia
 * @property string $satuan
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Stok newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Stok newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Stok query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Stok whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Stok whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Stok whereKategori($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Stok whereNamaBarang($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Stok whereSatuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Stok whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Stok whereStokTersedia($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Stok whereUpdatedAt($value)
 */
	class Stok extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id_user
 * @property string $username
 * @property string $password
 * @property string|null $foto_profil
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string $role
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereFotoProfil($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereIdUser($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUsername($value)
 */
	class User extends \Eloquent {}
}

