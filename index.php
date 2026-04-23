<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cálculo de Frete</title>

<style>
body{
    font-family: Arial;
    background: linear-gradient(135deg,#2ecc71,#27ae60);
    color:#fff;
    text-align:center;
}

form{
    background:#fff;
    color:#333;
    padding:20px;
    width:350px;
    margin:40px auto;
    border-radius:10px;
}

input, select{
    width:100%;
    padding:10px;
    margin:5px 0;
}

button{
    background:#27ae60;
    color:#fff;
    border:none;
    padding:10px;
    width:100%;
    cursor:pointer;
}
</style>
</head>

<body>

<h1> Sistema de Frete</h1>

<form action="processa.php" method="POST">

<input type="text" name="nome" placeholder="Nome do cliente" required>

<input type="number" name="valor" placeholder="Valor da compra" required>

<input type="number" name="peso" placeholder="Peso (kg)" required>

<input type="number" name="distancia" placeholder="Distância (km)" required>

<select name="produto">
<option value="normal">Produto Normal</option>
<option value="fragil">Produto Frágil</option>
</select>

<select name="entrega">
<option value="economica">Econômica</option>
<option value="normal">Normal</option>
<option value="expressa">Expressa</option>
<option value="retirada">Retirada</option>
</select>

<button type="submit">Calcular Frete</button>

</form>

</body>
</html>