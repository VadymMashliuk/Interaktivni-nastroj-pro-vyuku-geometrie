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
<h2 class="text-center">Vstupní parametry</h2>
<table class="table table-hover">
    <tr>
        <th>Parametr</th><th>Označení</th><th>Popis</th>
    </tr>
    <tr>
        <td>Počet stran základny</td><td>n</td><td>Počet stran mnohoúhelníku</td>
    </tr>
    <tr>
        <td>Strany základny</td><td>a, b, c</td><td>Délky stran mnohoúhelníku</td>
    </tr>
    <tr>
        <td>Základní plocha</td><td>S<sub>0</sub></td><td>Plocha jednoho základního mnohoúhelníku</td>
    </tr>
    <tr>
        <td>Obvod základny</td><td>P<sub>0</sub></td><td>Součet délek stran základny</td>
    </tr>
    <tr>
        <td>Výška hranolu</td><td>h</td><td>Kolmá vzdálenost mezi rovinami základen</td>
    </tr>
    <tr>
        <td>Boční hrany</td><td>l</td><td>Hrany spojující odpovídající vrcholy základen</td>
    </tr>
    <tr>
        <td>Boční plocha</td><td>S<sub>b</sub></td><td>Součet ploch všech bočních stěn</td>
    </tr>
    <tr>
        <td>Celkový povrch</td><td>S</td><td>Součet ploch všech stěn</td>
    </tr>
    <tr>
        <td>Objem</td><td>V</td><td>Objem prostoru uvnitř hranolu</td>
    </tr>
</table>
<?= $this->endSection() ?>