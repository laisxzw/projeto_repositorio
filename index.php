<?php
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-origin: *");
header("Access-Control-Allow-Methods: GET");
 
require "config.php";
 
$rota = $_GET["rota"] ?? "teste";
 
function listarAnimais($con){
    $stmt = $con->query("SELECT * FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
 
function listarEspecies($con){
    $stmt = $con->query("SELECT especie FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
 
function listarRacas($con){
    $stmt = $con->query("SELECT raca FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
 
function calcularIdadeMedia($con){
    $stmt = $con->query("SELECT AVG(idade) AS idade_media FROM Animais");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
 
function listarServicos($con){
    $stmt = $con->query("SELECT * FROM Servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
 
function listarServicosPorCategoria($con){
    $stmt = $con->query("SELECT DISTINCT categoria FROM Servicos");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
 
function calcularMediaPrecoServicos($con){
    $stmt = $con->query("SELECT AVG(preco) AS preco_medio FROM Servicos");
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
}
 
function listarServicoMaisCaro($con){
    $stmt = $con->query("SELECT * FROM Servicos ORDER BY preco DESC LIMIT 1");
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
}
 
function teste(){
    echo json_encode(["mensagem" => "Escolha uma rota válida."]);
}
 
switch($rota){
    case "animais":
        listarAnimais($con);
        break;

    case "especie":
        listarEspecies($con);
        break;

    case "raca":
        listarRacas($con);
        break;

    case "calcular":
        calcularIdadeMedia($con);
        break;

    case "servicos":
        listarServicos($con);
        break;

    case "servicos/categoria":
        listarServicosPorCategoria($con);
        break;

    case "servicos/media-preco":
        calcularMediaPrecoServicos($con);
        break;

    case "servicos/mais-caro":
        listarServicoMaisCaro($con);
        break;

    default:
        teste();
        break;
}
?>