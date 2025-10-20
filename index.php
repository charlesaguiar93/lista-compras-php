<?php

$lista_compras = ["Arroz", "Feijão"];
    
echo "Primeiros itens da lista:<br>";
foreach ($lista_compras as $item) {
    echo "- " . $item . "<br>";
}
echo "<hr>";

echo "Adicionando mais itens na lista...<br>";
array_push($lista_compras, "Macarrão", "Óleo", "Carne");

foreach ($lista_compras as $item) {
    echo "- " . $item . "<br>";
}
echo "<hr>";

echo "Adicionar item no início da lista...<br>";
array_unshift($lista_compras, "Cebola", "Alho", "Café", "Açúcar", "Sal", "Farinha");
array_unshift($lista_compras, "Leite", "Manteiga", "Pão", "Açúcar", "Café", "Sal");
array_unshift($lista_compras, "Frutas", "Verduras", "Legumes");

foreach ($lista_compras as $chaves => $valor){
    echo "lista_compras[" . $chaves . "] = " . $valor . "<br>";
}
echo "<br>";
echo "<hr>";

echo "Removendo itens duplicados...<br>";
$lista_compras = array_unique($lista_compras);
foreach ($lista_compras as $item){
    echo "- " . $item . "<br>";
}

echo "<br>";
echo "<hr>";

foreach ($lista_compras as $chaves => $valor){
    echo "lista_compras[" . $chaves . "] = " . $valor . "<br>";
}
echo "Contagem final de itens na lista: " . count($lista_compras) . "<br>";


?>

