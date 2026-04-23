<?php

$nome = $_POST['nome'];
$valor = $_POST['valor'];
$peso = $_POST['peso'];
$distancia = $_POST['distancia'];
$produto = $_POST['produto'];
$entrega = $_POST['entrega'];

$total = 0;
$detalhes = "";
$prazo = "";

/* FRETE GRÁTIS */
if($valor > 500){
    $total = 0;
    $detalhes .= "Frete grátis (compra acima de R$500)<br>";
    $prazo = "Entrega padrão";
}else{

    switch($entrega){

        case "economica":
            if($peso <= 5){
                $total += 10;
                $detalhes .= "Base econômica até 5kg: R$10<br>";
            }else{
                $total += 20;
                $detalhes .= "Base econômica acima 5kg: R$20<br>";
            }

            if($distancia > 100){
                $total += 10;
                $detalhes .= "Taxa distância >100km: R$10<br>";
            }

            if($distancia <= 50) $prazo = "3 dias";
            elseif($distancia <= 200) $prazo = "5 dias";
            else $prazo = "8 dias";
        break;

        case "normal":
            if($peso <= 5){
                $total += 20;
                $detalhes .= "Base normal até 5kg: R$20<br>";
            }elseif($peso <= 10){
                $total += 35;
                $detalhes .= "Base normal até 10kg: R$35<br>";
            }else{
                $total += 50;
                $detalhes .= "Base normal acima 10kg: R$50<br>";
            }

            if($distancia > 100){
                $total += 15;
                $detalhes .= "Taxa distância >100km: R$15<br>";
            }

            if($distancia <= 50) $prazo = "2 dias";
            elseif($distancia <= 200) $prazo = "4 dias";
            else $prazo = "6 dias";
        break;

        case "expressa":
            $total += 50;
            $detalhes .= "Base expressa: R$50<br>";

            if($peso > 10){
                $total += 20;
                $detalhes .= "Peso >10kg: +R$20<br>";
            }

            if($distancia > 100){
                $total += 20;
                $detalhes .= "Distância >100km: +R$20<br>";
            }

            if($distancia <= 100) $prazo = "1 dia";
            else $prazo = "2 dias";
        break;

        case "retirada":
            $total = 0;
            $detalhes .= "Retirada no local: R$0<br>";
            $prazo = "Imediato";
        break;
    }

    /* EXTRA KM */
    if($distancia > 200){
        $extraKm = $distancia - 200;
        $taxaKm = $extraKm * 1;
        $total += $taxaKm;
        $detalhes .= "Extra km ($extraKm km): R$".$taxaKm."<br>";
    }

    /* PRODUTO FRÁGIL */
    if($produto == "fragil"){
        $total += 15;
        $detalhes .= "Taxa produto frágil: R$15<br>";
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Nota Fiscal</title>

<style>
body{
    font-family: Arial;
    background:#f4f4f4;
}

.nota{
    background:#fff;
    width:400px;
    margin:40px auto;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
}

.total{
    font-size:20px;
    color:green;
}
</style>
</head>

<body>

<div class="nota">

<h2> Nota de Frete</h2>

<p><strong>Cliente:</strong> <?php echo $nome; ?></p>
<p><strong>Valor da compra:</strong> R$<?php echo $valor; ?></p>
<p><strong>Peso:</strong> <?php echo $peso; ?> kg</p>
<p><strong>Distância:</strong> <?php echo $distancia; ?> km</p>
<p><strong>Entrega:</strong> <?php echo $entrega; ?></p>

<hr>

<h3> Cálculo:</h3>
<p><?php echo $detalhes; ?></p>

<hr>

<p><strong>Prazo:</strong> <?php echo $prazo; ?></p>

<p class="total"><strong>Total do Frete: R$<?php echo $total; ?></strong></p>

</div>

</body>
</html>