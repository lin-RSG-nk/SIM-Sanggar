<?php

namespace App\Support;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberDuplicateChecker
{
    private const SESSION_KEY = 'member_duplicate_signature';

    /**
     * Menormalisasi nama member (trim, lowercase, gabung spasi ganda).
     */
    public static function normalizeName(?string $name): string
    {
        $trimmed = trim((string) $name);
        if ($trimmed === '') {
            return '';
        }

        $collapsed = preg_replace('/\s+/u', ' ', $trimmed);

        return mb_strtolower((string) $collapsed, 'UTF-8');
    }

    /**
     * Menormalisasi nomor telepon (hapus karakter non-digit, samakan awalan 62 -> 0).
     */
    public static function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if ($digits === null || $digits === '') {
            return '';
        }

        if (str_starts_with($digits, '620')) {
            $digits = '0' . substr($digits, 3);
        } elseif (str_starts_with($digits, '62')) {
            $digits = '0' . substr($digits, 2);
        }

        return strlen($digits) >= 5 ? $digits : '';
    }

    /**
     * Mencari kandidat member yang berpotensi duplikat berdasarkan nama & telepon ternormalisasi.
     *
     * Aturan:
     * - Nama sama & telepon sama -> kandidat duplikat kuat (exact_name_and_phone).
     * - Telepon sama & nama berbeda -> kandidat pemeriksaan keluarga/nomor bersama (same_phone).
     * - Nama sama & telepon berbeda -> tidak diblokir.
     * - Nama saja tanpa telepon -> tidak diblokir.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function findCandidates(?string $name, ?string $phone): array
    {
        $inputName = self::normalizeName($name);
        $inputPhone = self::normalizePhone($phone);

        if ($inputPhone === '') {
            return [];
        }

        $candidates = [];

        $members = Member::query()
            ->orderBy('name')
            ->get(['id', 'member_code', 'name', 'phone', 'email', 'status']);

        foreach ($members as $member) {
            $existingPhone = self::normalizePhone($member->phone);
            if ($existingPhone === '' || $existingPhone !== $inputPhone) {
                continue;
            }

            $existingName = self::normalizeName($member->name);
            $matchType = ($inputName !== '' && $existingName === $inputName)
                ? 'exact_name_and_phone'
                : 'same_phone';

            $candidates[] = [
                'id' => $member->id,
                'member_code' => $member->member_code,
                'name' => $member->name,
                'phone' => $member->phone,
                'email' => $member->email,
                'status' => $member->status,
                'match_type' => $matchType,
            ];
        }

        return $candidates;
    }

    /**
     * Membuat signature terikat pada pasangan nama+telepon ternormalisasi dan konteks alur.
     */
    public static function makeSignature(?string $name, ?string $phone, string $context): string
    {
        $payload = json_encode([
            'context' => $context,
            'name' => self::normalizeName($name),
            'phone' => self::normalizePhone($phone),
        ]);

        return hash_hmac('sha256', (string) $payload, (string) config('app.key'));
    }

    /**
     * Memeriksa apakah pembuatan member baru membutuhkan konfirmasi duplikasi dua tahap.
     * Mengembalikan daftar kandidat jika perlu konfirmasi, atau array kosong jika lolos.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function checkConfirmationRequired(
        Request $request,
        ?string $name,
        ?string $phone,
        string $context
    ): array {
        $candidates = self::findCandidates($name, $phone);

        if ($candidates === []) {
            $request->session()->forget(self::SESSION_KEY);
            return [];
        }

        $expectedSignature = self::makeSignature($name, $phone, $context);
        $sessionSignature = $request->session()->get(self::SESSION_KEY);
        $submittedToken = (string) $request->input('duplicate_check_token', '');
        $confirmed = $request->boolean('confirm_new_member');

        if (
            $confirmed
            && is_string($sessionSignature)
            && hash_equals($expectedSignature, $sessionSignature)
            && hash_equals($expectedSignature, $submittedToken)
        ) {
            $request->session()->forget(self::SESSION_KEY);
            return [];
        }

        // Tahap 1: Simpan signature di session untuk validasi tahap 2 (anti-bypass).
        $request->session()->put(self::SESSION_KEY, $expectedSignature);

        return $candidates;
    }
}
