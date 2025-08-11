<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket</title>
    <style>
        body {
            background-color: black;
            font-family: "Montserrat", "Helvetica Neue", "Open Sans", "Arial";
            font-weight: 300;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            padding: 20px;
        }
        
        .wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
        }
        
        .container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 20px;
            padding: 20px;
            max-width: 1200px;
        }
        
        .ticket {
            border-radius: 4px;
            display: inline-block;
            width: 320px;
            text-align: left;
            text-transform: uppercase;
            margin: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        
        .ticket.dark {
            background-color: #161616;
            color: white;
        }
        
        .ticket.light {
            background-color: white;
            color: #161616;
            border: 1px solid #161616;
        }
        
        .ticket-head {
            background-image: url('{{ asset('assets/img/cta-bg.jpg') }}');
            background-position: center;
            background-size: cover;
            border-radius: 4px 4px 0 0;
            color: white;
            height: 140px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 600;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.8);
        }
        
        .ticket-body {
            padding: 20px;
            border-bottom: 1px dashed #161616;
            position: relative;
        }
        
        .ticket-body::before,
        .ticket-body::after {
            content: "";
            width: 20px;
            height: 20px;
            background-color: black;
            border-radius: 50%;
            position: absolute;
            bottom: -10px;
        }
        
        .ticket-body::before {
            left: -10px;
        }
        
        .ticket-body::after {
            right: -10px;
        }
        
        .passenger-info {
            margin-bottom: 15px;
        }
        
        .passenger-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .flight-info {
            display: flex;
            justify-content: space-between;
            margin: 15px 0;
        }
        
        .flight-info div {
            flex: 1;
        }
        
        .flight-info p {
            margin: 0;
            font-size: 12px;
            color: #666;
        }
        
        .flight-info h4 {
            margin: 5px 0 0 0;
            font-size: 16px;
        }
        
        .flight-date {
            font-size: 14px;
            font-weight: bold;
            margin: 15px 0;
            text-align: center;
        }
        
        .barcode-container {
            display: flex;
            justify-content: center;
            margin: 20px 0;
        }
        
        .barcode {
            height: 50px;
            width: 80%;
        }
        
        .footer {
            padding: 15px 20px;
            font-size: 12px;
            font-style: italic;
            color: #A2A2A2;
            text-align: center;
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            margin: 30px 0;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .back-button {
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            background: none;
            color: blue;
            border: 1px solid blue;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .back-button:hover {
            background: blue;
            color: white;
        }
        
        .ticket-button {
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            background-color: #E64A19;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        
        .ticket-button:hover {
            background-color: #BF360C;
        }
        
        @media print {
            body {
                background-color: white;
            }
            .button-group {
                display: none;
            }
            .ticket {
                box-shadow: none;
                margin: 0;
                page-break-after: always;
            }
        }
        </style>
        
</head>

<body>
    <div class="wrapper" data-pesanan-id="{{ $pesanan->pesanan_id }}">
        <div class="container">
            @if ($pesanan->paket && $pesanan->paket->count() > 0)
                {{-- Tiket untuk Pengiriman Paket --}}
                <div class="ticket light">
                    <div class="ticket-head">{{ $pesanan->keberangkatan }} 🚎 {{ $pesanan->tujuan }}</div>
                    <div class="ticket-body">
                        <div class="passenger-info">
                            <div class="passenger-name">RESI PENGIRIMAN</div>
                            <div class="flight-info">
                                <div>
                                    <p>Nomor Resi</p>
                                    <h4>{{ $pesanan->pesanan_id }}</h4>
                                </div>
                                <div>
                                    <p>Ukuran</p>
                                    <h4>{{ $pesanan->barang->ukuran_paket }}</h4>
                                </div>
                            </div>
                            <div class="flight-info">
                                <div>
                                    <p>Pengirim</p>
                                    <h4>{{ $pesanan->barang->nama_pengirim }}</h4>
                                </div>
                                <div>
                                    <p>Penerima</p>
                                    <h4>{{ $pesanan->barang->nama_penerima }}</h4>
                                </div>
                            </div>
                        </div>
                        <p class="flight-date">{{ \Carbon\Carbon::parse($pesanan->waktu_keberangkatan)->translatedFormat('d F Y H:i') }}</p>
                        <div class="barcode-container">
                            <svg class="barcode" id="barcode-paket"></svg>
                        </div>
                    </div>
                    <div class="footer">Perhatian: Waktu Penjemputan bisa berubah sewaktu-waktu</div>
                </div>
            @else
                {{-- Tiket untuk Travel Penumpang --}}
                @foreach($pesanan->pelanggan as $index => $pelanggan)
                    <div class="ticket light" data-penumpang-id="{{ $pelanggan->id }}">
                        <div class="ticket-head">{{ $pesanan->keberangkatan }} 🚎 {{ $pesanan->tujuan }}</div>
                        <div class="ticket-body">
                            <div class="passenger-info">
                                <div class="passenger-name">{{ $pelanggan->name }}</div>
                                <div class="flight-info">
                                    <div>
                                        <p>Nomor Tiket</p>
                                        <h4>{{ $pesanan->pesanan_id }}-{{ $index + 1 }}</h4>
                                    </div>
                                                               </div>
                                <div class="flight-info">
                                    <div>
                                        <p>Keberangkatan</p>
                                        <h4>{{ $pesanan->keberangkatan }}</h4>
                                    </div>
                                    <div>
                                        <p>Tujuan</p>
                                        <h4>{{ $pesanan->tujuan }}</h4>
                                    </div>
                                </div>
                            </div>
                            <p class="flight-date">{{ \Carbon\Carbon::parse($pesanan->waktu_keberangkatan)->translatedFormat('d F Y H:i') }}</p>
                            <div class="barcode-container">
                                <svg class="barcode" id="barcode-{{ $index }}"></svg>
                            </div>
                        </div>
                        <div class="footer">Perhatian: Harap datang 30 menit sebelum keberangkatan</div>
                    </div>
                @endforeach
            @endif
        </div>
        
        <div class="button-group">
            <a href="{{route('pesanan.index')}}">
                <button class="back-button">Kembali</button>
            </a>
            @if ($pesanan->paket && $pesanan->paket->count() > 0)
        <button class="ticket-button" onclick="downloadPDF()">Download Tiket</button>
        @else
        <button class="ticket-button" onclick="downloadAllTickets()">DownloadTiket</button>
        @if($pesanan->pelanggan->count() > 1)
            @foreach($pesanan->pelanggan as $index => $pelanggan)
                <button class="ticket-button" onclick="downloadSingleTicket({{ $index }})">Download Tiket {{ $pelanggan->name }}</button>
            @endforeach
        @endif
        @endif
           
        </div>
    </div>
</body>


<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<!-- Library untuk export PDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
    // Inisialisasi jsPDF
    const { jsPDF } = window.jspdf;
    const pesananId = document.querySelector(".wrapper").getAttribute("data-pesanan-id");

    // Fungsi untuk generate barcode
    function generateBarcodes() {
        @if ($pesanan->paket && $pesanan->paket->count() > 0)
            // Generate barcode untuk paket
            JsBarcode("#barcode-paket", "{{ $pesanan->pesanan_id }}", {
                format: "CODE128",
                lineColor: "#000",
                width: 2,
                height: 50,
                displayValue: true,
                fontSize: 12,
                margin: 10
            });
        @else
            // Generate barcode untuk setiap penumpang
            @foreach($pesanan->pelanggan as $index => $pelanggan)
                JsBarcode("#barcode-{{ $index }}", "{{ $pesanan->pesanan_id }}-{{ $index + 1 }}", {
                    format: "CODE128",
                    lineColor: "#000",
                    width: 2,
                    height: 50,
                    displayValue: true,
                    fontSize: 12,
                    margin: 10
                });
            @endforeach
        @endif
    }

    // Generate barcode saat dokumen siap
    document.addEventListener('DOMContentLoaded', function() {
        generateBarcodes();
    });

    // Fungsi untuk download semua tiket dalam satu PDF
    async function downloadAllTickets() {
        // Pastikan barcode sudah ter-generate
        generateBarcodes();
        
        // Tunggu 500ms untuk memastikan semua elemen ter-render
        await new Promise(resolve => setTimeout(resolve, 500));
        
        const tickets = document.querySelectorAll(".ticket");
        const pdf = new jsPDF({
            orientation: "portrait",
            unit: "mm",
            format: "a4"
        });

        for (let i = 0; i < tickets.length; i++) {
            const ticket = tickets[i];
            
            // Gunakan html2canvas dengan options untuk menangkap SVG
            const canvas = await html2canvas(ticket, {
                scale: 3,
                useCORS: true,
                allowTaint: true,
                logging: false,
                backgroundColor: null
            });

            const imgData = canvas.toDataURL("image/png", 1.0);
            const pageWidth = pdf.internal.pageSize.getWidth();
            const pageHeight = pdf.internal.pageSize.getHeight();

            // Hitung ukuran gambar yang akan dimasukkan ke PDF
            const imgProps = canvas;
            const imgWidth = imgProps.width / 10; // Convert px to mm
            const imgHeight = imgProps.height / 10; // Convert px to mm

            let ratio = 1;
            if (imgWidth > pageWidth - 20 || imgHeight > pageHeight - 20) {
                ratio = Math.min(
                    (pageWidth - 20) / imgWidth,
                    (pageHeight - 20) / imgHeight
                );
            }

            const finalWidth = imgWidth * ratio;
            const finalHeight = imgHeight * ratio;

            // Tambahkan halaman baru jika bukan halaman pertama
            if (i > 0) {
                pdf.addPage();
            }

            // Tambahkan gambar ke PDF
            pdf.addImage(
                imgData,
                "PNG",
                (pageWidth - finalWidth) / 2,
                (pageHeight - finalHeight) / 2,
                finalWidth,
                finalHeight
            );
        }

        // Simpan PDF
        pdf.save(`Tiket-Pesanan-${pesananId}.pdf`);
    }

    // Fungsi untuk download tiket per penumpang
    async function downloadSingleTicket(index) {
        // Pastikan barcode sudah ter-generate
        generateBarcodes();
        
        // Tunggu 500ms untuk memastikan semua elemen ter-render
        await new Promise(resolve => setTimeout(resolve, 500));
        
        const tickets = document.querySelectorAll(".ticket");
        const ticket = tickets[index];
        const passengerName = ticket.querySelector(".passenger-name").textContent.trim();
        
        const canvas = await html2canvas(ticket, {
            scale: 3,
            useCORS: true,
            allowTaint: true,
            logging: false,
            backgroundColor: null
        });

        const imgData = canvas.toDataURL("image/png", 1.0);
        const pdf = new jsPDF({
            orientation: "portrait",
            unit: "mm",
            format: "a4"
        });

        const pageWidth = pdf.internal.pageSize.getWidth();
        const pageHeight = pdf.internal.pageSize.getHeight();

        // Hitung ukuran gambar yang akan dimasukkan ke PDF
        const imgProps = canvas;
        const imgWidth = imgProps.width / 10; // Convert px to mm
        const imgHeight = imgProps.height / 10; // Convert px to mm

        let ratio = 1;
        if (imgWidth > pageWidth - 20 || imgHeight > pageHeight - 20) {
            ratio = Math.min(
                (pageWidth - 20) / imgWidth,
                (pageHeight - 20) / imgHeight
            );
        }

        const finalWidth = imgWidth * ratio;
        const finalHeight = imgHeight * ratio;

        // Tambahkan gambar ke PDF
        pdf.addImage(
            imgData,
            "PNG",
            (pageWidth - finalWidth) / 2,
            (pageHeight - finalHeight) / 2,
            finalWidth,
            finalHeight
        );

        // Simpan PDF
        pdf.save(`Tiket-${passengerName}-${pesananId}.pdf`);
    }

    // Fungsi untuk download tiket paket (jika ada)
    async function downloadPDF() {
        // Pastikan barcode sudah ter-generate
        generateBarcodes();
        
        // Tunggu 500ms untuk memastikan semua elemen ter-render
        await new Promise(resolve => setTimeout(resolve, 500));
        
        const ticket = document.querySelector(".ticket");
        
        const canvas = await html2canvas(ticket, {
            scale: 3,
            useCORS: true,
            allowTaint: true,
            logging: false,
            backgroundColor: null
        });

        const imgData = canvas.toDataURL("image/png", 1.0);
        const pdf = new jsPDF({
            orientation: "portrait",
            unit: "mm",
            format: "a4"
        });

        const pageWidth = pdf.internal.pageSize.getWidth();
        const pageHeight = pdf.internal.pageSize.getHeight();

        // Hitung ukuran gambar yang akan dimasukkan ke PDF
        const imgProps = canvas;
        const imgWidth = imgProps.width / 10; // Convert px to mm
        const imgHeight = imgProps.height / 10; // Convert px to mm

        let ratio = 1;
        if (imgWidth > pageWidth - 20 || imgHeight > pageHeight - 20) {
            ratio = Math.min(
                (pageWidth - 20) / imgWidth,
                (pageHeight - 20) / imgHeight
            );
        }

        const finalWidth = imgWidth * ratio;
        const finalHeight = imgHeight * ratio;

        // Tambahkan gambar ke PDF
        pdf.addImage(
            imgData,
            "PNG",
            (pageWidth - finalWidth) / 2,
            (pageHeight - finalHeight) / 2,
            finalWidth,
            finalHeight
        );

        // Simpan PDF
        pdf.save(`Tiket-Paket-${pesananId}.pdf`);
    }
</script>

</html>