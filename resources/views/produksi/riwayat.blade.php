@extends('layout')
@section('isi')

<h1>Riwayat Produksi</h1>
<p>Catatan perubahan status pekerjaan produksi oleh Kepala Regu Assembling.</p>
<div class="kartu">
    <h3 style="color:#002046;margin-top:0;">
        Catatan Perubahan Pekerjaan
    </h3>

    <div class="filter-riwayat">
        <input type="text"
            id="cariRiwayat"
            placeholder="Cari pesanan, SPK, customer, produk...">
        <select id="filterStatus">
            <option value="">Semua Status</option>
            <option value="Menunggu">Menunggu</option>
            <option value="Berjalan">Berjalan</option>
            <option value="Ditunda">Ditunda</option>
            <option value="Selesai">Selesai</option>
        </select>
    </div>

    <p class="info-riwayat" id="jumlahRiwayat">
        Menampilkan {{ count($riwayat) }} riwayat perubahan.
    </p>

    <div style="overflow-x:auto;">
        <table class="tabel-riwayat">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Pesanan</th>
                    <th>Nomor SPK</th>
                    <th>Customer</th>
                    <th>Produk</th>
                    <th>Status Sebelumnya</th>
                    <th>Status Terbaru</th>
                    <th>Keterangan</th>
                    <th>Diubah Oleh</th>
                    <th>Waktu Perubahan</th>
                </tr>
            </thead>

            <tbody id="isiRiwayat">
                @forelse($riwayat as $r)

                    <tr class="baris-riwayat"
                        data-status="{{ $r->status_baru }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $r->nomor_pesanan }}</td>
                        <td>{{ $r->nomor_spk }}</td>
                        <td>{{ $r->nama_pelanggan }}</td>
                        <td>{{ $r->nama_produk }}</td>
                        <td>{{ $r->status_lama ?? '-' }}</td>
                        <td>
                            <span class="tag
                                @if($r->status_baru == 'Menunggu') status-menunggu
                                @elseif($r->status_baru == 'Berjalan') status-berjalan
                                @elseif($r->status_baru == 'Ditunda') status-ditunda
                                @elseif($r->status_baru == 'Selesai') status-selesai
                                @endif">
                                {{ $r->status_baru }}
                            </span>
                        </td>

                        <td>{{ $r->alasan ?? '-' }}</td>
                        <td>{{ $r->nama_pengguna }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($r->diubah_pada)->format('d/m/Y H:i') }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="10" style="text-align:center;">
                            Belum ada riwayat perubahan produksi.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

        <p id="tidakDitemukan"
            style="display:none;text-align:center;padding:25px;">
            Data riwayat tidak ditemukan.
        </p>
    </div>
</div>

<script>
    const cariRiwayat = document.getElementById('cariRiwayat');
    const filterStatus = document.getElementById('filterStatus');
    const barisRiwayat = document.querySelectorAll('.baris-riwayat');
    const jumlahRiwayat = document.getElementById('jumlahRiwayat');
    const tidakDitemukan = document.getElementById('tidakDitemukan');
    function filterRiwayat() {
        const kataKunci = cariRiwayat.value.toLowerCase();
        const statusDipilih = filterStatus.value;
        let jumlahTampil = 0;
        barisRiwayat.forEach(function(baris) {
            const isiBaris = baris.textContent.toLowerCase();
            const status = baris.dataset.status;
            const cocokCari = isiBaris.includes(kataKunci);
            const cocokStatus = statusDipilih === '' || status === statusDipilih;
            if (cocokCari && cocokStatus) {
                baris.style.display = '';
                jumlahTampil++;
            } else {
                baris.style.display = 'none';
            }
        });

        jumlahRiwayat.textContent =
            'Menampilkan ' + jumlahTampil + ' dari ' + barisRiwayat.length + ' riwayat perubahan.';
        tidakDitemukan.style.display =
            jumlahTampil === 0 ? 'block' : 'none';
    }
    cariRiwayat.addEventListener('input', filterRiwayat);
    filterStatus.addEventListener('change', filterRiwayat);
</script>

@endsection