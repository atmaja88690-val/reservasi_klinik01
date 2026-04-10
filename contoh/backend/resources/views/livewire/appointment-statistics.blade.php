<div style="display:flex; gap:24px; flex-wrap:wrap;">

    {{-- Per Day --}}
    <div style="flex:1; min-width:220px;">
        <div style="font-size:13px; font-weight:600; color:#475569; margin-bottom:10px;">Per Hari (30 Hari Terakhir)</div>
        <table class="tbl" style="font-size:13px;">
            <thead>
                <tr><th>Tanggal</th><th style="text-align:right;">Total</th></tr>
            </thead>
            <tbody>
                @forelse ($perDay as $row)
                    <tr>
                        <td>{{ $row->date }}</td>
                        <td style="text-align:right; font-weight:600;">{{ $row->total }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" style="text-align:center; color:#94a3b8; padding:16px;">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Per Doctor --}}
    <div style="flex:1; min-width:220px;">
        <div style="font-size:13px; font-weight:600; color:#475569; margin-bottom:10px;">Per Dokter (Non-Cancelled)</div>
        <table class="tbl" style="font-size:13px;">
            <thead>
                <tr><th>Dokter</th><th style="text-align:right;">Total</th></tr>
            </thead>
            <tbody>
                @forelse ($perDoctor as $row)
                    <tr>
                        <td>{{ $row->doctor_name }}</td>
                        <td style="text-align:right; font-weight:600;">{{ $row->total }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" style="text-align:center; color:#94a3b8; padding:16px;">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
