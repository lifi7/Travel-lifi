<table class="border: 2px solid #5197F0;" cellpadding="15" >
        <thead>
            <tr>
                    <th  colspan="15" align="center" style="color:#5197F0; font-weight: 600; font-size: 20px;">Laporan Transaksi</th>
            </tr>
            <tr>
                    <th  colspan="15" align="center" style="color: #5197F0; ">Periode: {{ \Carbon\Carbon::parse($tglawal)->translatedFormat('d M Y') }} -
                        {{ \Carbon\Carbon::parse($tglakhir)->translatedFormat('d M Y') }}</th>
            </tr>
            <tr>
                <th width="10" hight="20" align="center" style="background-color: #5197F0; color:white; font-weight:500; font-size:15px;">No</th>
                <th width="30" hight="20" align="center" style="background-color: #5197F0; color:white; font-weight:500; font-size:15px;">ID Pesanan</th>
                <th width="20" hight="20" align="center" style="background-color: #5197F0; color:white; font-weight:500; font-size:15px;">Nama</th>
                <th width="25" hight="20" align="center" style="background-color: #5197F0; color:white; font-weight:500; font-size:15px;">Keberangkatan</th>
                <th width="25" hight="20" align="center" style="background-color: #5197F0; color:white; font-weight:500; font-size:15px;">Tujuan</th>
                <th width="30" hight="20" align="center" style="background-color: #5197F0; color:white; font-weight:500; font-size:15px;">Tanggal Keberangkatan</th>
                <th width="15" hight="20" align="center" style="background-color: #5197F0; color:white; font-weight:500; font-size:15px;">Waktu</th>
                <th width="15" hight="20" align="center" style="background-color: #5197F0; color:white; font-weight:500; font-size:15px;">No Telepon</th>
                <th width="20" hight="20" align="center" style="background-color: #5197F0; color:white; font-weight:500; font-size:15px;">Alamat Penjemputan</th>
                <th width="20" hight="20" align="center" style="background-color: #5197F0; color:white; font-weight:500; font-size:15px;">Alamat Tujuan</th>
                <th width="20" hight="20" align="center" style="background-color: #5197F0; color:white; font-weight:500; font-size:15px;">Jumlah Penumpang</th>
                <th width="20" hight="20" align="center" style="background-color: #5197F0; color:white; font-weight:500; font-size:15px;">Nama Pengirim</th>
                <th width="20" hight="20" align="center" style="background-color: #5197F0; color:white; font-weight:500; font-size:15px;">No HP Pengirim</th>
                <th width="20" hight="20" align="center" style="background-color: #5197F0; color:white; font-weight:500; font-size:15px;">Alamat Pengirim</th>
                <th width="20" hight="20" align="center" style="background-color: #5197F0; color:white; font-weight:500; font-size:15px;">Nama Penerima</th>
                <th width="20" hight="20" align="center" style="background-color: #5197F0; color:white; font-weight:500; font-size:15px;">No HP Penerima</th>
                <th width="20" hight="20" align="center" style="background-color: #5197F0; color:white; font-weight:500; font-size:15px;">Alamat Penerima</th>
                
            </tr>
        </thead>
        <tbody>
            @foreach ($pesanans as $index => $p)
                <tr>
                    <td align="center">{{ $index + 1 }}</td>
                    <td align="center">{{ $p->pesanan_id }}</td>
                    <td align="center">{{ $p->user->name ?? '-' }}</td>
                    <td align="center">{{ $p->keberangkatan }}</td>
                    <td align="center">{{ $p->tujuan }}</td>
                    <td align="center">{{ \Carbon\Carbon::parse($p->waktu_keberangkatan)->translatedFormat('d M Y') }}</td>
                    <td align="center">{{ \Carbon\Carbon::parse($p->waktu_keberangkatan)->format('H:i') }}</td>
                    
                   
                    @if ($p->pelanggan->isNotEmpty())
                    <td align="center">
                        @if ($p->pelanggan->isNotEmpty())
                            @foreach ($p->pelanggan as $pelanggan)
                                {{ $pelanggan->phone ?? '-' }}<br>
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                    <td align="center">
                        @if ($p->pelanggan->isNotEmpty())
                            @foreach ($p->pelanggan as $pelanggan)
                                {{ $pelanggan->alamat_keberangkatan }}<br>
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                    <td align="center">
                        @if ($p->pelanggan->isNotEmpty())
                            @foreach ($p->pelanggan as $pelanggan)
                                {{ $pelanggan->alamat_tujuan }}<br>
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                    <td align="center">
                        @if ($p->pelanggan->isNotEmpty())
                            {{ $p->pelanggan->count() }} 
                        @else
                            0 
                        @endif
                    </td>
                    
                    
                @else
                    <td align="center">-</td>
                    <td align="center">-</td>
                    <td align="center">-</td>
                    <td align="center">-</td>
                @endif
                


                    <td align="center">{{ $p->barang->nama_pengirim ?? '-' }}</td>
                    <td align="center">{{ $p->barang->no_pengirim ?? '-' }}</td>
                    <td align="center">{{ $p->barang->alamat_pengirim ?? '-' }}</td>

                    <td align="center">{{ $p->barang->nama_penerima ?? '-' }}</td>
                    <td align="center">{{ $p->barang->no_penerima ?? '-' }}</td>
                    <td align="center">{{ $p->barang->alamat_penerima ?? '-' }}</td>


                </tr>
            @endforeach
        </tbody>
    </table>