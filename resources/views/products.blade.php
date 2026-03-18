<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prova</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>

<header>
    <nav>
        <a href="{{ route('home') }}">HOME</a>
        <a href="{{ route('products') }}">PRODOTTI</a>
        <a href="{{ route('info') }}">INFO</a>
    </nav>
</header>
<h1>PRODOTTI</h1>
<?php
foreach($products as $product){
?>
<h2><?php echo $product ?></h2>
<br>
<?php
}?>
</body>
</html>
