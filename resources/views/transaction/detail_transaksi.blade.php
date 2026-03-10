<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8" />
		<title>Detail Transaksi</title>
		@vite(['resources/css/app.css','resources/js/app.js'])
		<style>
			.invoice-box {
				max-width: 800px;
				margin: auto;
				padding: 30px;
				border: 1px solid #eee;
				box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
				font-size: 16px;
				line-height: 24px;
				font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
				color: #555;
			}

			.invoice-box img.logo {
				width: 100px;
				height: auto;
				display: block;
				margin: 0 auto; /* Memposisikan logo ke tengah */
				float:left;
			}

			.invoice-box table {
				width: 100%;
				line-height: inherit;
				text-align: left;
			}

			.invoice-box table td {
				padding: 8px;
				vertical-align: top;
			}

			.invoice-box table tr td:nth-child(2) {
				text-align: right;
			}

			.invoice-box table tr.information td {
				padding-bottom: 20px;
			}

			.invoice-box table tr.heading td {
				background: #eee;
				border-bottom: 1px solid #ddd;
				font-weight: bold;
			}

			.invoice-box table tr.item td {
				border-bottom: 1px solid #eee;
			}

			.invoice-box table tr.item.last td {
				border-bottom: none;
			}

			.invoice-box table tr.total td:nth-child(2) {
				border-top: 2px solid #eee;
				font-weight: bold;
			}

			.invoice-box table tr.top table td {
				width: 50%;
				vertical-align: top;
			}

			.invoice-box table tr.top table td.title {
				font-size: 36px;
				line-height: 36px;
				color: #333;
			}

			.invoice-box .buttons {
				margin-top: 20px;
				text-align: center; /* Memposisikan tombol ke tengah */
			}

			.invoice-box .buttons a {
				display: inline-block;
				padding: 10px 20px;
				background-color: #4CAF50;
				color: white;
				text-decoration: none;
				border-radius: 5px;
				margin-right: 10px;
			}

			.invoice-box .buttons a:hover {
				background-color: #45a049;
			}

			@media only screen and (max-width: 600px) {
				.invoice-box table tr.top table td {
					width: 100%;
					display: block;
					text-align: center;
				}

				.invoice-box table tr.information table td {
					width: 100%;
					display: block;
					text-align: center;
				}
			}
		</style>
	</head>

	<body>
		<div class="invoice-box">
			<table cellpadding="0" cellspacing="0">
				<tr class="top">
					<td colspan="2">
						<table>
							<tr>
								<td class="title">
									<img src="https://flowbite.com/docs/images/logo.svg" class="logo" alt="Flowbite Logo" />
								</td>

								<td>
									<h1>Invoice Laundry</h1>
									Invoice #: {{$transaksi->id}}<br/>
									Created: {{ $transaksi->created_at->format('d F Y') }}<br/>
								</td>
							</tr>
						</table>
					</td>
				</tr>

				<tr class="information">
					<td colspan="2">
						<table>
							<tr>
								<td>
									<h2>Informasi Pelanggan</h2>
									Nama: {{$transaksi->nama}}<br />
									Alamat: {{$transaksi->alamat}}<br />
									Jenis Pembayaran: {{$transaksi->nama_jenis_pembayaran}}
								</td>

								<td>
									<h2>Informasi Transaksi</h2>
									Tanggal Order: @if ($transaksi->tgl_order)
                            			{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $transaksi->tgl_order)->format('d F Y') }}
									@else
										Belum Tentu
									@endif<br/>
									Tanggal Selesai: @if ($transaksi->tgl_selesai)
										{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $transaksi->tgl_selesai)->format('d F Y') }}
									@else
										Belum Tentu
									@endif<br />
									Status Pembayaran: {{$transaksi->status_pembayaran}}<br />
									Status Order: {{$transaksi->status}}
								</td>
							</tr>
						</table>
					</td>
				</tr>

				<tr class="heading">
					<td>Barang</td>
					<td>Harga</td>
				</tr>

				<tr class="item">
					<td>Berat Pakaian ({{$transaksi->ukuran_pakaian}} kg)</td>
						<td>{{$transaksi->total_kg_pakaian}}</td>
					</tr>

					<tr class="item">
						<td>Layanan: {{ $transaksi->nama_jenis_layanan }}</td>
						<td>{{ $transaksi->harga }}</td>
					</tr>

					<tr class="total">
						<td>Total Harga</td>
						<td>{{$transaksi->total_harga}}</td>
					</tr>
				</table>
				<div class="buttons">
					<a href="{{ url()->current() . '?output=pdf' }}">Download Pdf</a>
					<a href="#" onclick="window.print()">Cetak</a>
					<a href="{{route('transaksi')}}">Kembali</a>
				</div>
			</div>
		</body>
	</html>
