<div style="padding: 10px; background-color: #2A5266; border-radius: 10px;">
    <h3 style="text-align: center; margin-bottom: 20px;">List Barang</h3>
    <table class="table table-bordered" style="background-color: white; color: black;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Barang</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($total_barang as $barang) : ?>
                <tr>
                    <td><?= $barang->id; ?></td>
                    <td><?= $barang->nama; ?></td>
                    <td><?= $barang->harga; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>