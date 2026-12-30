@extends('layout')
@section('isi')

<h1>Daftar Pekerjaan Produksi</h1>
<p>Daftar pekerjaan Assembling berdasarkan SPK yang telah diserahkan PPIC.</p>
<div class="kartu">
    <h3 class="judul-tabel">Data Pekerjaan Assembling</h3>

    @if(session('sukses'))
        <p style="color:green;">{{ session('sukses') }}</p>
    @endif

    <div class="area-tabel">
        <table class="tabel-pekerjaan">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Pesanan</th>
                    <th>Nomor SPK</th>
                    <th>Customer</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pekerjaan as $p)

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->nomor_pesanan }}</td>
                        <td>{{ $p->nomor_spk }}</td>
                        <td>{{ $p->nama_pelanggan }}</td>
                        <td>{{ $p->nama_produk }}</td>
                        <td>{{ $p->jumlah }}</td>
                        <td>
                            <span class="tag
                                @if($p->status == 'Menunggu') status-menunggu
                                @elseif($p->status == 'Berjalan') status-berjalan
                                @elseif($p->status == 'Ditunda') status-ditunda
                                @elseif($p->status == 'Selesai') status-selesai
                                @endif">
                                {{ $p->status }}
                            </span>
                        </td>

                        <td>
                            <button type="button"
                                class="btn-kecil"
                                onclick="document.getElementById('form-{{ $p->id_pekerjaan }}').style.display='table-row'">
                                Update
                            </button>
                        </td>
                    </tr>

                    <tr id="form-{{ $p->id_pekerjaan }}" style="display:none;">
                        <td colspan="8">
                            <form class="form-update"
                                action="{{ route('produksi.pekerjaan.update', $p->id_pekerjaan) }}"
                                method="POST">

                                @csrf
                                @method('PUT')

                                <h3>Update Pekerjaan Produksi</h3>
                                <label>Status Produksi</label>
                                <select name="status" required>
                                    <option value="Menunggu" {{ $p->status == 'Menunggu' ? 'selected' : '' }}>
                                        Menunggu
                                    </option>

                                    <option value="Berjalan" {{ $p->status == 'Berjalan' ? 'selected' : '' }}>
                                        Berjalan
                                    </option>

                                    <option value="Ditunda" {{ $p->status == 'Ditunda' ? 'selected' : '' }}>
                                        Ditunda
                                    </option>

                                    <option value="Selesai" {{ $p->status == 'Selesai' ? 'selected' : '' }}>
                                        Selesai
                                    </option>
                                </select>

                                <label>Keterangan</label>
                                <input type="text"
                                    name="keterangan"
                                    placeholder="Masukkan keterangan jika diperlukan">

                                <button type="submit" class="btn-simpan">
                                    Simpan Perubahan
                                </button>

                                <button type="button"
                                    class="btn-batal"
                                    onclick="document.getElementById('form-{{ $p->id_pekerjaan }}').style.display='none'">
                                    Batal
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty

                    <tr>
                        <td colspan="8" style="text-align:center;">
                            Belum ada pekerjaan produksi.
                        </td>
                    </tr>

                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection