<?php

return [
    'required'  => ':attribute wajib diisi.',
    'string'    => ':attribute harus berupa teks.',
    'email'     => 'Format :attribute tidak valid.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'unique'    => ':attribute sudah terdaftar.',
    'exists'    => ':attribute yang dipilih tidak valid.',
    'in'        => ':attribute yang dipilih tidak valid.',
    'integer'   => ':attribute harus berupa angka bulat.',
    'regex'     => 'Format :attribute tidak valid.',
    'image'     => ':attribute harus berupa gambar.',
    'mimes'     => ':attribute harus berformat: :values.',
    'between'   => [
        'numeric' => ':attribute harus di antara :min dan :max.',
        'string'  => ':attribute harus di antara :min dan :max karakter.',
    ],
    'min' => [
        'numeric' => ':attribute minimal :min.',
        'string'  => ':attribute minimal :min karakter.',
        'file'    => 'Ukuran :attribute minimal :min KB.',
    ],
    'max' => [
        'numeric' => ':attribute maksimal :max.',
        'string'  => ':attribute maksimal :max karakter.',
        'file'    => 'Ukuran :attribute maksimal :max KB.',
    ],
    'attributes' => [
        'name' => 'Nama', 'email' => 'Email', 'phone' => 'Nomor HP', 'password' => 'Kata sandi',
        'address' => 'Alamat', 'city' => 'Kota', 'postal_code' => 'Kode pos', 'notes' => 'Catatan',
        'rating' => 'Rating', 'body' => 'Testimoni', 'size' => 'Ukuran', 'qty' => 'Jumlah',
        'code' => 'Kode kupon', 'price' => 'Harga', 'stock' => 'Stok', 'category_id' => 'Kategori',
        'type' => 'Jenis', 'badge' => 'Label', 'description' => 'Deskripsi', 'image' => 'Gambar',
        'status' => 'Status', 'sizes' => 'Ukuran', 'details' => 'Detail',
    ],
];
