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
<table class="table table-hover">
    <tr>
        <th>Parametr</th><th>Označení</th><th>Popis</th>
    </tr>
    <tr>
        <td>Počet stran základny</td><td>n</td><td>Počet stran mnohoúhelníku u základny</td>
    </tr>
    <tr>
        <td>Strany základny</td><td>a, b, c</td><td>Délky stran základny</td>
    </tr>
    <tr>
        <td>Základní plocha</td><td>S<sub>0</sub></td><td>Plocha mnohoúhelníku u základny</td>
    </tr>
    <tr>
        <td>Obvod základny</td><td>P<sub>0</sub></td><td>Součet délek stran základny</td>
    </tr>
    <tr>
        <td>Výška jehlanu</td><td>h</td><td>Kolmá vzdálenost od vrcholu k základní rovině</td>
    </tr>
    <tr>
        <td>Apoféma</td><td>l</td><td>Výška boční stěny pravidelného jehlanu</td>
    </tr>
    <tr>
        <td>Boční hrana</td><td>s</td><td>Vzdálenost od vrcholu jehlanu k vrcholu základny</td>
    </tr>
    <tr>
        <td>Boční plocha</td><td>S<sub>b</sub></td><td>Součet ploch všech bočních stěn</td>
    </tr>
    <tr>
        <td>Celý povrch</td><td>S</td><td>Součet ploch základny a boční plochy</td>
    </tr>
    <tr>
        <td>Objem</td><td>V</td><td>Objem prostoru uvnitř jehlanu</td>
    </tr>
</table>
<?= $this->endSection() ?>