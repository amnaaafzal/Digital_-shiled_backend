<?php
header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'status' => 'ok',
    'project' => 'Digital Shield',
    'message' => 'PHP backend is running.'
], JSON_PRETTY_PRINT);
