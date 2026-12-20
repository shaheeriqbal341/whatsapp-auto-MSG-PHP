<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table      = 'master_records';
    protected $primaryKey = 'id';

    protected $allowedFields = ['record_type', 'name', 'role', 'whatsapp_number'];

    protected $useTimestamps = false;
    protected $nodeServer = 'http://localhost:5000';

    public function getAllEmployees()
    {
        return $this->where('record_type', 'EMPLOYEE')->orderBy('id', 'ASC')->findAll();
    }

    public function findEmployee($id)
    {
        return $this->where(['id' => $id, 'record_type' => 'EMPLOYEE'])->first();
    }

    public function addEmployee(array $data)
    {
        $data['record_type'] = 'EMPLOYEE';
        return $this->insert($data);
    }

    public function updateEmployee($id, array $data)
    {
        return $this->update($id, $data);
    }

    public function deleteEmployee($id)
    {
        return $this->delete($id);
    }
}