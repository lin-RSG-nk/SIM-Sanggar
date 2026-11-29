@if (session('duplicate_candidates'))
    @php
        $dupCandidates = session('duplicate_candidates');
        $profileRoutePrefix = $profileRoutePrefix ?? 'kasir.members';
        $allowSelectExisting = $allowSelectExisting ?? false;
    @endphp

    <section
        class="dup-warning-panel"
        role="alert"
        style="margin-bottom: 18px; padding: 16px 18px; border: 1px solid #e6cd91; border-left: 4px solid #8A0014; border-radius: 12px; background: #fff9ec;"
    >
        <h3 style="margin: 0 0 8px; color: #8A0014; font-size: 14px; font-weight: 800;">
            ⚠ Kemungkinan Profil Member Sudah Terdaftar
        </h3>

        <p style="margin: 0 0 12px; color: #241A1D; font-size: 12px; line-height: 1.5;">
            {{ $errors->first('duplicate_member') ?: 'Nomor telepon yang dimasukkan cocok dengan member berikut. Periksa daftar di bawah sebelum membuat profil baru.' }}
        </p>

        <div style="width: 100%; max-width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
            <table style="width: 100%; min-width: 560px; border-collapse: collapse; font-size: 12px; background: #FFFFFF; border-radius: 8px; overflow: hidden;">
                <thead>
                    <tr>
                        <th style="padding: 9px 10px; background: #FCE8EB; color: #8A0014; text-align: left; font-size: 11px;">Kode Member</th>
                        <th style="padding: 9px 10px; background: #FCE8EB; color: #8A0014; text-align: left; font-size: 11px;">Nama</th>
                        <th style="padding: 9px 10px; background: #FCE8EB; color: #8A0014; text-align: left; font-size: 11px;">Telepon</th>
                        <th style="padding: 9px 10px; background: #FCE8EB; color: #8A0014; text-align: left; font-size: 11px;">Kecocokan</th>
                        <th style="padding: 9px 10px; background: #FCE8EB; color: #8A0014; text-align: left; font-size: 11px;">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dupCandidates as $cand)
                        <tr>
                            <td style="padding: 9px 10px; border-bottom: 1px solid #E2E5EA; font-weight: 700;">
                                {{ $cand['member_code'] }}
                            </td>
                            <td style="padding: 9px 10px; border-bottom: 1px solid #E2E5EA;">
                                <strong>{{ $cand['name'] }}</strong>
                                <span style="display: inline-block; margin-left: 6px; padding: 2px 7px; border-radius: 12px; font-size: 10px; font-weight: 700; {{ $cand['status'] === 'active' ? 'background:#d9f3e8;color:#18734f;' : 'background:#fce5e5;color:#a04444;' }}">
                                    {{ $cand['status'] === 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td style="padding: 9px 10px; border-bottom: 1px solid #E2E5EA;">
                                {{ $cand['phone'] ?: '—' }}
                            </td>
                            <td style="padding: 9px 10px; border-bottom: 1px solid #E2E5EA; font-size: 11px;">
                                @if ($cand['match_type'] === 'exact_name_and_phone')
                                    <span style="color: #8A0014; font-weight: 700;">Nama &amp; Telepon Sama</span>
                                @else
                                    <span style="color: #806329; font-weight: 700;">Nomor Telepon Sama</span>
                                @endif
                            </td>
                            <td style="padding: 9px 10px; border-bottom: 1px solid #E2E5EA; white-space: nowrap;">
                                <a
                                    href="{{ route($profileRoutePrefix . '.show', $cand['id']) }}"
                                    style="color: #8A0014; font-weight: 700; font-size: 11px; text-decoration: none; margin-right: 10px;"
                                    target="_blank"
                                    rel="noopener"
                                >
                                    Buka Profil ↗
                                </a>

                                @if ($allowSelectExisting && $cand['status'] === 'active')
                                    <button
                                        type="button"
                                        class="btn-use-existing-member"
                                        data-member-id="{{ $cand['id'] }}"
                                        style="padding: 5px 10px; border: 1px solid #8A0014; border-radius: 6px; background: #8A0014; color: #FFFFFF; font-size: 11px; font-weight: 700; cursor: pointer;"
                                    >
                                        Gunakan Member Ini
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endif
