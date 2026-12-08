<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Bootstrap/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
        <div class="container-fluid">
            <div class="collapse navbar-collapse" id="navbarColor01">
                <ul class="navbar-nav me-auto">
                    <a class="nav-link" href="<?= base_url('ctverec') ?>">Čtverec</a>
                    <a class="nav-link" href="<?= base_url('obdelnik') ?>">Obdélník</a>
                    <a class="nav-link" href="#">Trojúhelník</a>
                    <a class="nav-link" href="<?= base_url('kruh') ?>">Kruh</a>
                    <a class="nav-link" href="<?= base_url('lichobeznik') ?>">Lichoběžník</a>
                    <a class="nav-link" href="<?= base_url('rovnobeznik') ?>">Rovnoběžník</a>
                    <a class="nav-link" href="<?= base_url('kosoctverec') ?>">Kosočtverec</a>
                    <a class="nav-link" href="<?= base_url('pravidelnyMnohouhelnik') ?>">Pravidelný mnohoúhelník</a>
                    <a class="nav-link" href="<?= base_url('krychle') ?>">Krychle</a>
                    <a class="nav-link" href="<?= base_url('obdelnikovyRovnobeznosten') ?>">Obdélníkový rovnoběžnostěn</a>
                    <a class="nav-link" href="<?= base_url('valec') ?>">Válec</a>
                    <a class="nav-link" href="<?= base_url('kuzel') ?>">Kužel</a>
                    <a class="nav-link" href="<?= base_url('koule') ?>">Koule</a>
                    <a class="nav-link" href="<?= base_url('jehlan') ?>">Jehlan</a>
                    <a class="nav-link" href="<?= base_url('hranol') ?>">Hranol</a>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container">
        <?= $this->renderSection('obsah') ?>
    </div>
    <script src="Bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="JavaScript šablona.js"></script>
</body>
</html>