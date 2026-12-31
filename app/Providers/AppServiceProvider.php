<?php

namespace App\Providers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Validator::replacer('min', fn ($message, $attribute, $rule, $parameters) => $message);

        // Atau set pesan custom global per rule/attribute
        app()->resolving('validator', function ($validator) {
            $validator->setCustomMessages([
                'required'          => ':attribute wajib diisi.',
                'string'            => ':attribute harus berupa teks.',
                'date'              => ':attribute harus berupa tanggal yang valid.',
                'date_format'       => 'Format :attribute harus :format.',
                'after_or_equal'    => ':attribute harus sama dengan atau setelah :date.',
                'exists'            => ':attribute yang dipilih tidak valid.',
                'unique'            => ':attribute sudah terdaftar.',
                'integer'           => ':attribute harus berupa angka bulat.',
                'in'                => 'Pilihan :attribute tidak valid.',
                'image'             => ':attribute harus berupa file gambar.',
                'mimes'             => ':attribute harus berformat :values.',
                'max.file'          => 'Ukuran :attribute maksimal :max KB.',
                'max.string'        => ':attribute maksimal :max karakter.',
                'min.string'        => ':attribute minimal :min karakter.',
                'min.numeric'       => ':attribute minimal :min.',
            ]);

            $validator->addCustomAttributes([
                'item_id'          => 'item alat / ruangan',
                'start_date'       => 'tanggal mulai',
                'end_date'         => 'tanggal selesai',
                'purpose'          => 'tujuan peminjaman',
                'photo_before'     => 'foto kondisi awal',
                'photo_after'      => 'foto kondisi kembali',
                'pickup_location'  => 'lokasi pengambilan',
                'pickup_time'      => 'jam pengambilan',
                'rejection_reason' => 'alasan penolakan',
                'condition_status' => 'kondisi item',
                'return_notes'     => 'catatan pengembalian',
                'name'             => 'nama',
                'category'         => 'kategori',
                'stock'            => 'stok',
                'photo'            => 'foto barang',
            ]);
        });
    }
}
