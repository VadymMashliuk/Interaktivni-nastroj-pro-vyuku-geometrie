<?= $this->extend('layout') ?>
<?= $this->section('obsah') ?>
<title>Kužel</title>
<h1 class="text-center">Kužel</h1>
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
<button type="submit" class="btn btn-primary" onclick="vypocitatKuzel()">Vypočítat</button>
<br><img src="<?= base_url('Kužel.png') ?>" alt="">
<br>Povrch kužele: <div id="povrchKuzele"></div> (S = πr(r + l))
<br><br>Objem kužele: <div id="objemKuzele"></div> (V = (πr<sup>2</sup>h) / 2)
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
        <td>Výška</td><td>h</td><td>Kolmá vzdálenost od vrcholu ke středu základny</td>
    </tr>
    <tr>
        <td>Strana</td><td>l</td><td>Vzdálenost od vrcholu k bodu na základní kružnici</td>
    </tr>
    <tr>
        <td>Objem</td><td>V</td><td>Objem prostoru, který zabírá kužel</td>
    </tr>
    <tr>
        <td>Základní plocha</td><td>S<sub>0</sub></td><td>Plocha kruhové základny</td>
    </tr>
    <tr>
        <td>Boční plocha</td><td>S<sub>b</sub></td><td>Plocha boční plochy</td>
    </tr>
    <tr>
        <td>Celkový povrch</td><td>S</td><td>Součet plochy základny a boční plochy</td>
    </tr>
    <tr>
        <td>Úhel na vrcholu axiálního řezu</td><td>α</td><td>Úhel mezi dvěma stranami v axiálním řezu</td>
    </tr>
    <tr>
        <td>Úhel sklonu strany</td><td>ß</td><td>Úhel mezi stranou a základní rovinou</td>
    </tr>
</table>
<?= $this->endSection() ?>