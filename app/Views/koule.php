<?= $this->extend('layout') ?>
<?= $this->section('obsah') ?>
<title>Koule</title>
<h1 class="text-center">Koule</h1>
Poloměr:
<input type="number" class="form-control" id="polomer" name="email" min="0" step="any">
<button type="submit" class="btn btn-primary" onclick="vypocitatKoule()">Vypočítat</button>
<br><img src="<?= base_url('Koule.png') ?>" alt="">
<br>Povrch koule: <div id="povrchKoule"></div> (S = 4πr<sup>2</sup>)
<br><br>Objem koule: <div id="objemKoule"></div> (V = (4πr<sup>3</sup>) / 3)
<br><br>Průměr koule: <div id="prumerKoule"></div> (d = 2r)
<h2 class="text-center">Vstupní parametry</h2>
<table class="table table-hover">
    <tr>
        <th>Parametr</th><th>Označení</th><th>Popis</th>
    </tr>
    <tr>
        <td>Poloměr</td><td>r</td><td>Vzdálenost od středu k povrchu</td>
    </tr>
    <tr>
        <td>Průměr</td><td>d</td><td>Vzdálenost středem mezi dvěma body na povrchu</td>
    </tr>
    <tr>
        <td>Centrum</td><td>O</td><td>Středový bod koule</td>
    </tr>
    <tr>
        <td>Povrch</td><td>S</td><td>Kulový povrch</td>
    </tr>
    <tr>
        <td>Objem</td><td>V</td><td>Objem prostoru uvnitř koule</td>
    </tr>
    <tr>
        <td>Délka velkého kruhu</td><td>C</td><td>Délka řezu středovou rovinou</td>
    </tr>
</table>
<?= $this->endSection() ?>