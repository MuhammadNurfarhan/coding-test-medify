<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    var start_date = '';
    var end_date = '';
    var data_per_fetch = 500;
    var data_fetched = 0;

    $(document).ready(function() {
        $('#table').DataTable({
            searching: false,
            order: [[0, 'desc']],
        });
        getData()
    });

    $('.btn-get-data').click(function() {
        getData()
    })

    function getData(){

        $('#loading-filter').show();
        var dataTableObj = $('#table').DataTable();
        var filter_kode = $('#filter-kode').val()
        var filter_nama = $('#filter-nama').val()
        var filter_harga_min = $('#filter-harga-min').val()
        var filter_harga_max = $('#filter-harga-max').val()
        dataTableObj.clear().draw();

        $.ajax({
            url: '{{url("master-items/search")}}',
            dataType: 'json',
            tryCount: 0,
            retryLimit: 3,
            data: 'kode=' + filter_kode + '&nama=' + filter_nama + '&hargamin=' + filter_harga_min + '&hargamax=' + filter_harga_max,
            success: function(results) {
                var data = results.data;
                var dataTableObj = $('#table').DataTable();
                dataTableObj.clear().draw();

                $.each(data, function(index, item) {
                    var array_temp = [];

                    // 1. Foto
                    var foto_html = item.foto
                        ? `<img src="{{ url('storage') }}/${item.foto}" class="img-thumbnail" style="max-width:60px;height:60px;object-fit:cover;">`
                        : `<span class="text-muted">-</span>`;
                    array_temp.push(foto_html);

                    // 2. Kode
                    array_temp.push(item.kode ?? '-');

                    // 3. Nama
                    array_temp.push(item.nama ?? '-');

                    // 4. KATEGORI (Posisi ke-4, HARUS SAMA DENGAN <th> DI HTML)
                    array_temp.push(item.kategori ?? '-');

                    array_temp.push(item.jenis ?? '-');

                    // 5. Harga Beli
                    array_temp.push(item.harga_beli ? 'Rp ' + Number(item.harga_beli).toLocaleString('id-ID') : '-');



                    // 7. Harga Jual (Kalkulasi)
                    var harga_jual = Math.round(item.harga_beli + (item.harga_beli * item.laba / 100));
                    array_temp.push('Rp ' + harga_jual.toLocaleString('id-ID'));

                    // 8. Supplier
                    array_temp.push(item.supplier ?? '-');

                    // 9. Tombol Action
                    array_temp.push(`<a href="{{ url('master-items/view') }}/${item.kode}" class="btn btn-primary btn-sm">View</a>`);

                    dataTableObj.row.add(array_temp).draw(false);
                });
                $('#loading-filter').hide();
            },
            error: function(xhr, textStatus, errorThrown) {
                this.tryCount++;
                if (this.tryCount <= this.retryLimit) {
                    $.ajax(this);
                    return;
                }
                alert('Terjadi kesalahan server, tidak dapat mengambil data')
                $('#loading-filter').hide();

                return;
            }
        })
    }
</script>
