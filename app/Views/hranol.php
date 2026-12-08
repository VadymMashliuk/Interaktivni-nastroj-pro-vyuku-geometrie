<?= $this->extend('layout') ?>
<?= $this->section('obsah') ?>
<title>Hranol</title>
<h1 class="text-center">Hranol</h1>
<div class="row">
    <div class="col-md-6">
        Délka základní strany:
        <input type="number" class="form-control" id="delkaZakladniStrany" name="email" min="0" step="any">
    </div>
    <div class="col-md-6">
        Výška:
        <input type="number" class="form-control" id="vyska" name="email" min="0" step="any">
    </div>
</div>
<button type="submit" class="btn btn-primary" onclick="vypocitatHranol()">Vypočítat</button>
<br><img src="<?= base_url('Hranol.png') ?>" alt="">
<br>Povrch hranolu: <div id="povrchHranolu"></div> (S = 2S<sub>0</sub> + S<sub>b</sub>)
<br><br>Objem hranolu: <div id="objemHranolu"></div> (V = S<sub>0</sub>h)

<?= $this->endSection() ?>