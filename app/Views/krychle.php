<?= $this->extend('layout') ?>
<?= $this->section('obsah') ?>
<title>Krychle</title>
<h1 class="text-center">Krychle</h1>
Délka hrany:
<input type="number" class="form-control" id="delkaHrany" name="email" min="0" step="any">
<button type="submit" class="btn btn-primary" onclick="vypocitatKrychle()">Vypočítat</button>
<br><img src="<?= base_url('krychle.png') ?>" alt="">
<br>Povrch krychle: <div id="povrchKrychle"></div> (S = 6a<sup>2</sup>)
<br><br>Objem krychle: <div id="objemKrychle"></div> (V = a<sup>3</sup>)
<br><br>Prostorová úhlopříčka krychle: <div id="prostorovaUhloprickaKrychle"></div> (d = a√3)
<h2 class="text-center">Vstupní parametry</h2>
<table class="table table-hover">
    <tr>
        <th>Parametr</th><th>Označení</th><th>Popis</th>
    </tr>
    <tr>
        <td>Délka hrany</td><td>a</td><td>Délka libovolné hrany krychle</td>
    </tr>
    <tr>
        <td>Úhlopříčka stěny</td><td>d<sub>f</sub></td><td>Úhlopříčka čtvercové stěny</td>
    </tr>
    <tr>
        <td>Prostorová úhlopříčka</td><td>d</td><td>Úhlopříčka spojující protilehlé vrcholy krychle</td>
    </tr>
    <tr>
        <td>Plocha jedné stěny</td><td>S<sub>f</sub></td><td>Plocha jedné čtvercové strany</td>
    </tr>
    <tr>
        <td>Povrch</td><td>S</td><td>Celková plocha všech šesti stěn</td>
    </tr>
    <tr>
        <td>Boční plocha</td><td>S<sub>b</sub></td><td>Celková plocha čtyř bočních stěn</td>
    </tr>
    <tr>
        <td>Objem</td><td>V</td><td>Objem prostoru, který zabírá krychle</td>
    </tr>
    <tr>
        <td>Poloměr vepsané koule</td><td>r</td><td>Poloměr koule, která se dotýká všech stěn</td>
    </tr>
    <tr>
        <td>Poloměr opsané koule</td><td>R</td><td>Poloměr koule, která prochází všemi vrcholy krychle</td>
    </tr>
</table>
<?= $this->endSection() ?>