<div style="display: flex; justify-content: center; gap: 20px; padding: 15px 15px;">
    <div style="display: flex; flex-direction: column; width: 20%; background-color: #2A5266; padding: 10px; border-radius: 10px;">
        <div style="display: flex; justify-content: center; gap: 10px; align-items: center; text-align: center; margin-bottom: 10px;">
            <i class="fa-solid fa-box" style="font-size: 50px;"></i>
            <h3>Total Barang</h3>
        </div>
        <div style="text-align: center; margin-bottom: 10px;">
            <h1><?= $total_barang; ?></h1>
        </div>
    </div>

    <div style="display: flex; flex-direction: column; width: 20%; background-color: #662a59ff; padding: 10px; border-radius: 10px;">
        <div style="display: flex; justify-content: center; gap: 10px; align-items: center; text-align: center; margin-bottom: 10px;">
            <i class="fa-solid fa-box" style="font-size: 50px;"></i>
            <h3>Pesanan</h3>
        </div>
        <div style="text-align: center; margin-bottom: 10px;">
            <h1><?= $total_reservation; ?></h1>
        </div>
    </div>

    <div style="display: flex; flex-direction: column; width: 20%; background-color: #31662aff; padding: 10px; border-radius: 10px;">
        <div style="display: flex; justify-content: center; gap: 10px; align-items: center; text-align: center; margin-bottom: 10px;">
            <i class="fa-solid fa-box" style="font-size: 50px;"></i>
            <h3>Pesanan Selesai</h3>
        </div>
        <div style="text-align: center; margin-bottom: 10px;">
            <h1><?= $total_pesanan_selesai; ?></h1>
        </div>
    </div>
</div>