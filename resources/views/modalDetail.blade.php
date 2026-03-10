<!-- modalDetail.blade.php -->
<div class="modal fade" id="detailModal{{$item->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Detail Transaksi - {{$item->id}}</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Isi dengan informasi detail transaksi -->
                <p><strong>Nomor Order:</strong> {{$item->id}}</p>
                <p><strong>Nama:</strong> {{$item->nama}}</p>
                <p><strong>Alamat:</strong> {{$item->alamat}}</p>
                <p><strong>Status:</strong> {{$item->status}}</p>
                <!-- Tambahkan informasi detail transaksi lainnya sesuai kebutuhan -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

