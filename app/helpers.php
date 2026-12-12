<?php

if (! function_exists('rupiah')) {
    /** Format angka menjadi "Rp 500.000". */
    function rupiah(int|float|null $angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('wa_number')) {
    /** Normalisasi nomor WhatsApp: hanya angka, awalan 0 diganti 62. */
    function wa_number(?string $nomor): string
    {
        $digits = preg_replace('/\D+/', '', (string) $nomor);
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }
        return $digits;
    }
}
