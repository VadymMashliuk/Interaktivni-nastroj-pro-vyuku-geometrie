<?= $this->extend('layout') ?>
<?= $this->section('obsah') ?>
<title>Obdélníkový rovnoběžnostěn</title>
<h1 class="text-center">Obdélníkový rovnoběžnostěn</h1>
<div class="row">
    <div class="col-md-4">
        Délka hrany:
        <input type="number" class="form-control" id="delkaHrany" name="email" min="0" step="any">
    </div>
    <div class="col-md-4">
        Šířka hrany:
        <input type="number" class="form-control" id="sirkaHrany" name="email" min="0" step="any">
    </div>
    <div class="col-md-4">
        Výška hrany:
        <input type="number" class="form-control" id="vyskaHrany" name="email" min="0" step="any">
    </div>
</div>
<button type="submit" class="btn btn-primary" onclick="vypocitatObdelnikovyRovnobeznosten()">Vypočítat</button>
<br><img src="<?= base_url('Obdélníkový rovnoběžnostěn.png') ?>" alt="">
<br>Povrch obdélníkového rovnoběžnostěnu: <div id="povrchObdelnikovehoRovnobeznostenu"></div> (S = 2(ab + ac + bc))
<br><br>Objem obdélníkového rovnoběžnostěnu: <div id="objemObdelnikovehoRovnobeznostenu"></div> (V = abc)
<br><br>Prostorová úhlopříčka obdélníkového rovnoběžnostěnu: <div id="prostorovaUhloprickaObdelnikovehoRovnobeznostenu"></div> (d = √(a<sup>2</sup> + b<sup>2</sup> + c<sup>2</sup>))
<h2 class="text-center">Vstupní parametry</h2>
<table class="table table-hover">
    <tr>
        <th>Parametr</th><th>Označení</th><th>Popis</th>
    </tr>
    <tr>
        <td>Délka</td><td>a</td><td>Délka první hrany</td>
    </tr>
    <tr>
        <td>Šířka</td><td>b</td><td>Délka druhé hrany</td>
    </tr>
    <tr>
        <td>Výška</td><td>c</td><td>Délka třetí hrany</td>
    </tr>
    <tr>
        <td>Úhlopříčka</td><td>d</td><td>Prostorová úhlopříčka rovnoběžnostěnu</td>
    </tr>
    <tr>
        <td>Úhlopříčka stěny <i>ab</i></td><td>d<sub>ab</sub></td><td>Úhlopříčka stěny se stranami <i>a</i> a <i>b</i></td>
    </tr>
    <tr>
        <td>Úhlopříčka stěny <i>ac</i></td><td>d<sub>ac</sub></td><td>Úhlopříčka stěny se stranami <i>a</i> a <i>c</i></td>
    </tr>
    <tr>
        <td>Úhlopříčka stěny <i>bc</i></td><td>d<sub>bc</sub></td><td>Úhlopříčka stěny se stranami <i>b</i> a <i>c</i></td>
    </tr>
    <tr>
        <td>Základní plocha</td><td>S<sub>0</sub></td><td>Plocha obdélníku se stranami <i>a</i> a <i>b</i></td>
    </tr>
    <tr>
        <td>Boční plocha</td><td>S<sub>b</sub></td><td>Celková plocha čtyř bočních stěn</td>
    </tr>
    <tr>
        <td>Celkový povrch</td><td>S</td><td>Celková plocha všech šesti stěn</td>
    </tr>
    <tr>
        <td>Objem</td><td>V</td><td>Objem prostoru, který zabírá tvar</td>
    </tr>
    <tr>
        <td>Celková délka hran</td><td>L</td><td>Součet délek všech 12 hran</td>
    </tr>
</table>
<?= $this->endSection() ?>