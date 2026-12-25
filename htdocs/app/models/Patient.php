<?php
class Patient extends Model
{
    public function getAll(): array
    {
        return $this->db->query("SELECT * FROM patients ORDER BY id DESC")->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM patients WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO patients (full_name, phone, last_visit) VALUES (:full_name, :phone, :last_visit)"
        );
        return $stmt->execute([
            'full_name'  => $data['full_name'],
            'phone'      => $data['phone'],
            'last_visit' => !empty($data['last_visit']) ? $data['last_visit'] : null,
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE patients SET full_name=:full_name, phone=:phone, last_visit=:last_visit WHERE id=:id"
        );
        return $stmt->execute([
            'full_name'  => $data['full_name'],
            'phone'      => $data['phone'],
            'last_visit' => !empty($data['last_visit']) ? $data['last_visit'] : null,
            'id'         => $id,
        ]);
    }

    public function filterByLastVisit(int $days = 30): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM patients
             WHERE last_visit IS NOT NULL AND last_visit >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
             ORDER BY last_visit DESC"
        );
        $stmt->bindValue(':days', $days, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCheckSum(int $patientId): float
    {
        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(v.quantity * s.price), 0)
             FROM visits v JOIN services s ON s.id = v.service_id
             WHERE v.patient_id = :pid"
        );
        $stmt->execute(['pid' => $patientId]);
        return (float)$stmt->fetchColumn();
    }
}