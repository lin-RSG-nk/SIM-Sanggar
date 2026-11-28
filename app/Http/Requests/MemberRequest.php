<?php

namespace App\Http\Requests;

use App\Models\Member;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Member|null $member */
        $member = $this->route('member');

        $emailUniqueRule = Rule::unique('members', 'email');
        if ($member !== null) {
            $emailUniqueRule->ignore($member->id);
        }

        return [
            'name' => ['required', 'string', 'max:100'],
            'gender' => ['nullable', 'string', Rule::in(['male', 'female'])],
            'birth_date' => ['nullable', 'date_format:Y-m-d'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'string', 'email', 'max:100', $emailUniqueRule],
            'address' => ['nullable', 'string', 'max:5000'],
            'registered_at' => ['nullable', 'date_format:Y-m-d'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama member wajib diisi.',
            'name.max' => 'Nama member maksimal 100 karakter.',
            'gender.in' => 'Jenis kelamin harus Laki-laki atau Perempuan.',
            'birth_date.date_format' => 'Format tanggal lahir harus YYYY-MM-DD.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 100 karakter.',
            'email.unique' => 'Email sudah digunakan member lain.',
            'address.max' => 'Alamat maksimal 5000 karakter.',
            'registered_at.date_format' => 'Format tanggal daftar harus YYYY-MM-DD.',
            'notes.max' => 'Catatan maksimal 5000 karakter.',
        ];
    }
}
