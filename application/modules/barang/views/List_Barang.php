<div style="padding: 10px; background-color: #2A5266; border-radius: 10px;">
    <h3 style="text-align: center; margin-bottom: 20px;">List Barang</h3>
    <!-- <table class="table table-bordered table-primary">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($total_barang as $barang) : ?>
                <tr>
                    <td><?= $barang->id; ?></td>
                    <td><?= $barang->nama; ?></td>
                    <td><?= rupiah($barang->harga); ?></td>
                    <td><?= $barang->stok; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table> -->

    <table id="myTable" class="table-striped" style="width: 100%;">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            <!-- data akan di load via ajax -->
        </tbody>
    </table>

</div>

<script>
    $(function() {
        $('#myTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: "<?= base_url('barang/getList') ?>",
                type: "POST",

            },
            columnDefs: [{
                targets: [0],
                orderable: false,
            }, ],
            columns: [{
                    title: 'no'
                },
                {
                    title: 'Nama'
                },
                {
                    title: 'Harga'
                },
                {
                    title: 'Stok'
                }
            ]
        });
    });
</script>