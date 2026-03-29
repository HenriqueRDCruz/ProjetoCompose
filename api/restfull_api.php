<?php

// =========================
// HEADERS
// =========================
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// =========================
// BANCO JSON
// =========================
const DB_FILE = "db.json";

function loadData() {
    if (!file_exists(DB_FILE)) {
        file_put_contents(DB_FILE, json_encode([]));
    }
    return json_decode(file_get_contents(DB_FILE), true);
}

function saveData($data) {
    file_put_contents(DB_FILE, json_encode($data, JSON_PRETTY_PRINT));
}

// =========================
// REQUEST
// =========================
$method = $_SERVER['REQUEST_METHOD'];

$uri = trim($_SERVER['REQUEST_URI'], '/');
$uri = preg_replace('#^api/#', '', $uri);
$apiPath = explode('/', $uri);

$data = loadData();

// =========================
// RESPONSE PADRÃO
// =========================
function response($status, $data) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

// =========================
// ROTAS
// =========================

// GET /users
if ($method === 'GET' && $apiPath[0] === 'users' && count($apiPath) === 1) {
    response(200, $data);
}

// POST /users
if ($method === 'POST' && $apiPath[0] === 'users') {

    $input = json_decode(file_get_contents("php://input"), true);

    if (!$input || !isset($input['nome'])) {
        response(400, ["error" => "Campo 'nome' é obrigatório"]);
    }

    $id = uniqid();
    $data[$id] = $input;

    saveData($data);

    response(201, ["message" => "Usuário criado", "id" => $id]);
}

// GET /users/{id}
if ($method === 'GET' && count($apiPath) === 2 && $apiPath[0] === 'users') {

    $id = $apiPath[1];

    if (!isset($data[$id])) {
        response(404, ["error" => "Usuário não encontrado"]);
    }

    response(200, $data[$id]);
}

// PUT /users/{id}
if ($method === 'PUT' && count($apiPath) === 2 && $apiPath[0] === 'users') {

    $id = $apiPath[1];

    if (!isset($data[$id])) {
        response(404, ["error" => "Usuário não encontrado"]);
    }

    $input = json_decode(file_get_contents("php://input"), true);

    if (!$input) {
        response(400, ["error" => "JSON inválido"]);
    }

    $data[$id] = $input;

    saveData($data);

    response(200, ["message" => "Atualizado"]);
}

// DELETE /users/{id}
if ($method === 'DELETE' && count($apiPath) === 2 && $apiPath[0] === 'users') {

    $id = $apiPath[1];

    if (!isset($data[$id])) {
        response(404, ["error" => "Usuário não encontrado"]);
    }

    unset($data[$id]);

    saveData($data);

    response(200, ["message" => "Deletado"]);
}

// ROTA INVÁLIDA
response(404, ["error" => "Rota não encontrada"]);