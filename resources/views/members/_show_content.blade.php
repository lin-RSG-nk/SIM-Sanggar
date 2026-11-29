@push('styles')
<style>
    .detail-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .toolbar-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .detail-stack {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .section-panel {
        min-width: 0;
        padding: 20px;
    }

    .section-flat {
        min-width: 0;
        padding: 20px;
        border: 1px solid #E2E5EA;
        border-radius: 14px;
        background: #FFFFFF;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1px solid #E2E5EA;
    }

    .section-title {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
        color: #241A1D;
    }

    .section-subtitle {
        margin: 5px 0 0;
        color: #6B6670;
        font-size: 12px;
    }

    .status-pill {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-active {
        background: #d9f3e8;
        color: #18734f;
    }

    .status-inactive {
        background: #fce5e5;
        color: #a04444;
    }

    .status-pending {
        background: #fff3d9;
        color: #806329;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .profile-item {
        padding: 12px 14px;
        border-radius: 10px;
        background: #F8FAFC;
        border: 1px solid #E2E5EA;
    }

    .profile-item.full-span {
        grid-column: 1 / -1;
    }

    .profile-label {
        margin-bottom: 6px;
        color: #6B6670;
        font-size: 11px;
        font-weight: 700;
    }

    .profile-value {
        color: #241A1D;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.5;
        word-break: break-word;
    }

    .table-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        text-align: left;
    }

    .data-table th {
        padding: 12px 10px;
        background: #FCE8EB;
        color: #8A0014;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .data-table th:first-child {
        border-radius: 9px 0 0 9px;
    }

    .data-table th:last-child {
        border-radius: 0 9px 9px 0;
    }

    .data-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #E2E5EA;
        vertical-align: middle;
        background: #FFFFFF;
    }

    .data-table tbody tr:nth-child(even) td {
        background: #F8FAFC;
    }

    .item-title {
        font-weight: 700;
        color: #241A1D;
    }

    .item-meta {
        display: block;
        margin-top: 4px;
        color: #6B6670;
        font-size: 10px;
    }

    .edit-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-group.full-span {
        grid-column: 1 / -1;
    }

    .form-label {
        display: block;
        margin-bottom: 7px;
        color: #241A1D;
        font-size: 12px;
        font-weight: 700;
    }

    .required-mark {
        color: #E62434;
    }

    .form-control {
        display: block;
        width: 100%;
        min-height: 40px;
        padding: 9px 12px;
        border: 1px solid #C0C5CD;
        border-radius: 9px;
        outline: none;
        background: #FFFFFF;
        color: #241A1D;
        font-family: inherit;
        font-size: 12px;
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(138, 0, 20, .12);
    }

    textarea.form-control {
        min-height: 82px;
        resize: vertical;
    }

    .field-error {
        display: block;
        margin-top: 6px;
        color: #b74343;
        font-size: 11px;
    }

    .form-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 18px;
    }

    .empty-state {
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        padding: 24px 15px;
        text-align: center;
        color: #6B6670;
        font-size: 12px;
        line-height: 1.6;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    @media (max-width: 900px) {
        .profile-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .profile-grid,
        .edit-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .data-table {
            min-width: 580px;
        }

        .data-table:has(.empty-state) {
            min-width: 100%;
        }
    }
</style>
@endpush

@if (session('success'))
    <div class="alert alert-success">
        ✓ {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-error">
        Terdapat kesalahan pada formulir. Periksa kembali data yang dimasukkan.
    </div>
@endif

<div class="detail-toolbar">
    <a href="{{ route($routePrefix . '.index') }}" class="btn btn-outline">
        ← Kembali ke Daftar Member
    </a>

    <div class="toolbar-actions">
        @if (! $isEditing)
            <a
                href="{{ route($routePrefix . '.show', ['member' => $member, 'edit' => 1]) }}#edit-form"
                class="btn btn-primary"
            >
                ✎ Ubah Data
            </a>
        @endif

        @if ($canToggleStatus)
            <form
                method="POST"
                action="{{ route($routePrefix . '.toggle-status', $member) }}"
                onsubmit="return confirm('{{ $member->status === 'active'
                    ? 'Nonaktifkan member ini?'
                    : 'Aktifkan kembali member ini?' }}')"
            >
                @csrf
                @method('PATCH')

                <button
                    type="submit"
                    class="btn {{ $member->status === 'active' ? 'btn-danger' : 'btn-success' }}"
                >
                    {{ $member->status === 'active' ? 'Nonaktifkan' : 'Aktifkan Kembali' }}
                </button>
            </form>
        @endif
    </div>
</div>

<div class="detail-stack">

    {{-- Profil Member --}}
    <section class="panel section-panel">
        <div class="section-header">
            <div>
                <h2 class="section-title">{{ $member->name }}</h2>
                <p class="section-subtitle">
                    Kode Member: <strong>{{ $member->member_code }}</strong>
                </p>
            </div>

            @if ($member->status === 'active')
                <span class="status-pill status-active">Aktif</span>
            @else
                <span class="status-pill status-inactive">Nonaktif</span>
            @endif
        </div>

        <div class="profile-grid">
            <div class="profile-item">
                <div class="profile-label">Kode Member</div>
                <div class="profile-value">{{ $member->member_code }}</div>
            </div>

            <div class="profile-item">
                <div class="profile-label">Nama Lengkap</div>
                <div class="profile-value">{{ $member->name }}</div>
            </div>

            <div class="profile-item">
                <div class="profile-label">Jenis Kelamin</div>
                <div class="profile-value">
                    @if ($member->gender === 'male')
                        Laki-laki
                    @elseif ($member->gender === 'female')
                        Perempuan
                    @else
                        —
                    @endif
                </div>
            </div>

            <div class="profile-item">
                <div class="profile-label">Tanggal Lahir</div>
                <div class="profile-value">
                    {{ $member->birth_date ? $member->birth_date->format('d M Y') : '—' }}
                </div>
            </div>

            <div class="profile-item">
                <div class="profile-label">Nomor Telepon</div>
                <div class="profile-value">{{ $member->phone ?: '—' }}</div>
            </div>

            <div class="profile-item">
                <div class="profile-label">Email</div>
                <div class="profile-value">{{ $member->email ?: '—' }}</div>
            </div>

            <div class="profile-item">
                <div class="profile-label">Tanggal Daftar</div>
                <div class="profile-value">
                    {{ $member->registered_at ? $member->registered_at->format('d M Y') : '—' }}
                </div>
            </div>

            <div class="profile-item">
                <div class="profile-label">Status</div>
                <div class="profile-value">
                    {{ $member->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                </div>
            </div>

            <div class="profile-item full-span">
                <div class="profile-label">Alamat</div>
                <div class="profile-value">{{ $member->address ?: '—' }}</div>
            </div>

            <div class="profile-item full-span">
                <div class="profile-label">Catatan</div>
                <div class="profile-value">{{ $member->notes ?: '—' }}</div>
            </div>
        </div>
    </section>

    {{-- Form edit inline --}}
    @if ($isEditing)
        <section class="section-flat" id="edit-form">
            <div class="section-header">
                <div>
                    <h2 class="section-title">Ubah Data Member</h2>
                    <p class="section-subtitle">
                        Perbarui informasi profil member {{ $member->member_code }}
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route($routePrefix . '.update', $member) }}">
                @csrf
                @method('PUT')

                <div class="edit-grid">
                    <div class="form-group">
                        <label for="name" class="form-label">
                            Nama Lengkap <span class="required-mark">*</span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control"
                            value="{{ old('name', $member->name) }}"
                            maxlength="100"
                            required
                        >
                        @error('name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="gender" class="form-label">Jenis Kelamin</label>
                        @php
                            $selectedGender = old('gender', $member->gender);
                        @endphp
                        <select name="gender" id="gender" class="form-control">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="female" {{ $selectedGender === 'female' ? 'selected' : '' }}>Perempuan</option>
                            <option value="male" {{ $selectedGender === 'male' ? 'selected' : '' }}>Laki-laki</option>
                        </select>
                        @error('gender')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="birth_date" class="form-label">Tanggal Lahir</label>
                        <input
                            type="date"
                            name="birth_date"
                            id="birth_date"
                            class="form-control"
                            value="{{ old('birth_date', $member->birth_date?->format('Y-m-d')) }}"
                        >
                        @error('birth_date')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone" class="form-label">Nomor Telepon</label>
                        <input
                            type="text"
                            name="phone"
                            id="phone"
                            class="form-control"
                            value="{{ old('phone', $member->phone) }}"
                            maxlength="20"
                        >
                        @error('phone')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control"
                            value="{{ old('email', $member->email) }}"
                            maxlength="100"
                        >
                        @error('email')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="registered_at" class="form-label">Tanggal Daftar</label>
                        <input
                            type="date"
                            name="registered_at"
                            id="registered_at"
                            class="form-control"
                            value="{{ old('registered_at', $member->registered_at?->format('Y-m-d')) }}"
                        >
                        @error('registered_at')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group full-span">
                        <label for="address" class="form-label">Alamat</label>
                        <textarea
                            name="address"
                            id="address"
                            class="form-control"
                            maxlength="5000"
                        >{{ old('address', $member->address) }}</textarea>
                        @error('address')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group full-span">
                        <label for="notes" class="form-label">Catatan</label>
                        <textarea
                            name="notes"
                            id="notes"
                            class="form-control"
                            maxlength="5000"
                        >{{ old('notes', $member->notes) }}</textarea>
                        @error('notes')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">
                        ✓ Simpan Perubahan
                    </button>
                    <a href="{{ route($routePrefix . '.show', $member) }}" class="btn btn-outline">
                        Batal
                    </a>
                </div>
            </form>
        </section>
    @endif

    {{-- Riwayat Membership --}}
    <section class="section-flat">
        <div class="section-header">
            <div>
                <h2 class="section-title">Riwayat Membership</h2>
                <p class="section-subtitle">Daftar keanggotaan dan sisa kuota member</p>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode &amp; Paket</th>
                        <th>Masa Berlaku</th>
                        <th>Kuota</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($member->memberships as $membership)
                        <tr>
                            <td>
                                <span class="item-title">
                                    {{ $membership->membershipPackage?->name ?? 'Paket tidak ditemukan' }}
                                </span>
                                <span class="item-meta">{{ $membership->membership_code }}</span>
                            </td>
                            <td>
                                {{ $membership->start_date?->format('d M Y') }} – {{ $membership->end_date?->format('d M Y') }}
                            </td>
                            <td>
                                @if ($membership->total_quota === null)
                                    Unlimited
                                @else
                                    {{ $membership->remaining_quota }} / {{ $membership->total_quota }} sesi
                                @endif
                            </td>
                            <td>
                                @if ($membership->status === 'active')
                                    <span class="status-pill status-active">Aktif</span>
                                @else
                                    <span class="status-pill status-inactive">{{ ucfirst($membership->status) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">Member ini belum memiliki riwayat membership.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Riwayat Transaksi --}}
    <section class="section-flat">
        <div class="section-header">
            <div>
                <h2 class="section-title">Riwayat Transaksi</h2>
                <p class="section-subtitle">30 transaksi terakhir milik member ini</p>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode &amp; Tanggal</th>
                        <th>Jenis</th>
                        <th>Metode</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($member->transactions as $transaction)
                        <tr>
                            <td>
                                <span class="item-title">{{ $transaction->transaction_code }}</span>
                                <span class="item-meta">
                                    {{ $transaction->transaction_date ? \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y H:i') : '—' }}
                                </span>
                            </td>
                            <td>{{ $transaction->transaction_type === 'membership' ? 'Membership' : 'Pay-Per-Class' }}</td>
                            <td>{{ $transaction->payment_method === 'cash' ? 'Tunai' : 'Transfer' }}</td>
                            <td>Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</td>
                            <td>
                                @if ($transaction->status === 'paid')
                                    <span class="status-pill status-active">Lunas</span>
                                @elseif ($transaction->status === 'pending')
                                    <span class="status-pill status-pending">Pending</span>
                                @else
                                    <span class="status-pill status-inactive">{{ ucfirst($transaction->status) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">Member ini belum memiliki riwayat transaksi.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Riwayat Absensi --}}
    <section class="section-flat">
        <div class="section-header">
            <div>
                <h2 class="section-title">Riwayat Absensi</h2>
                <p class="section-subtitle">30 catatan kehadiran terakhir milik member ini</p>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kelas &amp; Instruktur</th>
                        <th>Sumber</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($member->attendances as $attendance)
                        <tr>
                            <td>
                                <span class="item-title">
                                    {{ $attendance->attendance_date?->format('d M Y') ?? '—' }}
                                </span>
                                <span class="item-meta">
                                    {{ $attendance->check_in_at?->format('H:i') ?? '' }}
                                </span>
                            </td>
                            <td>
                                <span class="item-title">
                                    {{ $attendance->classSchedule?->studioClass?->name ?? 'Kelas tidak ditemukan' }}
                                </span>
                                <span class="item-meta">
                                    Instruktur: {{ $attendance->classSchedule?->instructor?->name ?? '—' }}
                                </span>
                            </td>
                            <td>
                                {{ $attendance->membership_id ? 'Membership' : 'Pay-Per-Class' }}
                            </td>
                            <td>
                                @if ($attendance->attendance_status === 'present')
                                    <span class="status-pill status-active">Hadir</span>
                                @else
                                    <span class="status-pill status-pending">Izin</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">Member ini belum memiliki riwayat absensi.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
