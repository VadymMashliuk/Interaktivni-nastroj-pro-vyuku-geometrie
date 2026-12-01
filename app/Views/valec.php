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
<table class="table table-hover">
    <tr>
        <th>Parametr</th><th>Označení</th><th>Popis</th>
    </tr>
    <tr>
        <td>Poloměr základny</td><td>r</td><td>Poloměr kruhové základny</td>
    </tr>
    <tr>
        <td>Průměr základny</td><td>d</td><td>Průměr kruhové základny</td>
    </tr>
    <tr>
        <td>Výška</td><td>h</td><td>Kolmá vzdálenost mezi základnami</td>
    </tr>
    <tr>
        <td>Objem</td><td>V</td><td>Objem prostoru, který zabírá válec</td>
    </tr>
    <tr>
        <td>Základní plocha</td><td>S<sub>0</sub></td><td>Plocha jednoho kruhu</td>
    </tr>
    <tr>
        <td>Boční plocha</td><td>S<sub>b</sub></td><td>Plocha boční plochy</td>
    </tr>
    <tr>
        <td>Celkový povrch</td><td>S</td><td>Plocha boční plochy a dvou základen</td>
    </tr>
    <tr>
        <td>Úhlopříčka axiálního řezu</td><td>d<sub>a</sub></td><td>Úhlopříčka obdélníku osového řezu</td>
    </tr>
</table>
<?= $this->endSection() ?>