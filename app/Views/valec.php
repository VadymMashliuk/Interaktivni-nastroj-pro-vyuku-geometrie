<?= $this->extend('layout') ?>
<?= $this->section('obsah') ?>
<title>Válec</title>
<h1 class="text-center">Válec</h1>
<div class="row">
    <div class="col-md-6">
        Poloměr základny:
        <input type="number" class="form-control" id="polomerZakladny" name="email" min="0" step="any">
    </div>
    <div class="col-md-6">
        Výška:
        <input type="number" class="form-control" id="vyska" name="email" min="0" step="any">
    </div>
</div>
<button type="submit" class="btn btn-primary" onclick="vypocitatValec()">Vypočítat</button>
<br><img src="<?= base_url('Válec.png') ?>" alt="">
<br>Povrch válce: <div id="povrchValce"></div> (S = 2πr(r + h))
<br><br>Objem válce: <div id="objemValce"></div> (V = πr<sup>2</sup>h)
<br><br>Úhlopříčka axiálního řezu válce: <div id="uhloprickaAxialnihoRezuValce"></div> (d<sub>a</sub> = √(d<sup>2</sup> + h<sup>2</sup>))
<h2 class="text-center">Vstupní parametry</h2>
<?= $this->endSection() ?>