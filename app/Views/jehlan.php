<?= $this->extend('layout') ?>
<?= $this->section('obsah') ?>
<title>Jehlan</title>
<h1 class="text-center">Jehlan</h1>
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
<button type="submit" class="btn btn-primary" onclick="vypocitatJehlan()">Vypočítat</button>
<br><img src="<?= base_url('Jehlan.png') ?>" alt="">
<br>Povrch jehlanu: <div id="povrchJehlanu"></div> (S = S<sub>0</sub> + S<sub>b</sub>)
<br><br>Objem jehlanu: <div id="objemJehlanu"></div> (V = S<sub>0</sub>h / 3)
<h2 class="text-center">Vstupní parametry</h2>

<?= $this->endSection() ?>