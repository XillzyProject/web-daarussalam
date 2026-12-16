<?php

namespace App\Services;

class MaskingService
{
    /**
     * Mask NIK: keep first 4 and last 4 digits, mask middle 8 digits with X
     * Example: 3201234567890123 -> 3201XXXXXX0123
     */
    public function maskNik(string $nik): string
    {
        $nik = preg_replace('/\D/', '', $nik); // Remove non-digits

        if (strlen($nik) !== 16) {
            return $nik; // Return as-is if not 16 digits
        }

        return substr($nik, 0, 4) . 'XXXXXX' . substr($nik, -4);
    }

    /**
     * Mask phone number: keep first 4 and last 4 digits, mask middle
     * Example: 081234567890 -> 0812XXXX7890
     */
    public function maskPhone(string $phone): string
    {
        $phone = preg_replace('/\D/', '', $phone); // Remove non-digits

        if (strlen($phone) < 8) {
            return $phone; // Return as-is if too short
        }

        $firstFour = substr($phone, 0, 4);
        $lastFour = substr($phone, -4);
        $middleLength = strlen($phone) - 8;
        $maskedMiddle = str_repeat('X', max(0, $middleLength));

        return $firstFour . $maskedMiddle . $lastFour;
    }

    /**
     * Mask address: truncate to kelurahan/kecamatan level
     * Example: "Jl. Merdeka No. 1, Kel. Sukamaju, Kec. Cimahi" -> "Kel. Sukamaju, Kec. Cimahi"
     * If no "Kel." or "Kec." found, return first part before comma or full address if no comma
     */
    public function maskAddress(string $address): string
    {
        $address = trim($address);

        // Try to find "Kel." or "Kec." patterns
        if (preg_match('/(Kel\.\s*[^,]+),\s*(Kec\.\s*[^,]+)/i', $address, $matches)) {
            return trim($matches[1] . ', ' . $matches[2]);
        }

        // Try to find just "Kel."
        if (preg_match('/(Kel\.\s*[^,]+)/i', $address, $matches)) {
            return trim($matches[1]);
        }

        // Try to find just "Kec."
        if (preg_match('/(Kec\.\s*[^,]+)/i', $address, $matches)) {
            return trim($matches[1]);
        }

        // Fallback: return first part before comma (street info removed)
        $parts = explode(',', $address);
        if (count($parts) > 1) {
            // Return from the second part onward (kelurahan/kecamatan area)
            return trim(implode(',', array_slice($parts, 1)));
        }

        return $address; // Return as-is if no clear pattern
    }
}