<?php
class ApiController extends Controller
{
    public function patients(): void
    {
        if (ob_get_length()) { ob_clean(); }
        $this->checkAccess();
        header('Content-Type: application/json; charset=utf-8');
        $model = new Patient();
        echo json_encode($model->getAll(), JSON_UNESCAPED_UNICODE);
    }

    public function patient(int $id): void
    {
        if (ob_get_length()) { ob_clean(); }
        $this->checkAccess();
        header('Content-Type: application/json; charset=utf-8');
        $model = new Patient();
        $p = $model->getById($id);
        if (!$p) {
            http_response_code(404);
            echo json_encode(['error' => 'Not found']);
            return;
        }
        $p['check_sum'] = $model->getCheckSum($id);
        echo json_encode($p, JSON_UNESCAPED_UNICODE);
    }

    private function checkAccess(): void
    {
        if (ob_get_length()) { ob_clean(); }
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            header('Content-Type: application/json; charset=utf-8');
            exit(json_encode(['error' => 'Method not allowed']));
        }

        $auth = $_SERVER['HTTP_AUTHORIZATION']
            ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
            ?? '';
        $token = $_GET['token'] ?? '';

        if ($auth !== 'Bearer secret-token-123' && $token !== 'secret-token-123') {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            exit(json_encode(['error' => 'Unauthorized']));
        }
    }
}