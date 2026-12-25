<?php
class PatientController extends Controller
{
    private Patient $model;

    public function __construct()
    {
        $this->model = new Patient();
    }

    public function index(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (isset($_GET['fav'])) {
            $_SESSION['fav'][] = (int)$_GET['fav'];
            $_SESSION['fav'] = array_values(array_unique($_SESSION['fav']));
        }

        $days = isset($_GET['days']) ? (int)$_GET['days'] : 0;
        $patients = $days > 0
            ? $this->model->filterByLastVisit($days)
            : $this->model->getAll();

        foreach ($patients as &$p) {
            $p['check_sum'] = $this->model->getCheckSum((int)$p['id']);
        }
        unset($p);

        $this->view('patients/list', [
            'patients' => $patients,
            'fav'      => $_SESSION['fav'] ?? [],
        ]);
    }

    public function create(): void
    {
        $this->view('patients/form', ['patient' => null]);
    }

    public function store(): void
    {
        $this->model->create($_POST);
        header('Location: /patient/list');
        exit;
    }

    public function edit(int $id): void
    {
        $patient = $this->model->getById($id);
        if (!$patient) { http_response_code(404); exit('Not found'); }
        $this->view('patients/form', ['patient' => $patient]);
    }

    public function update(int $id): void
    {
        $this->model->update($id, $_POST);
        header('Location: /patient/list');
        exit;
    }
}