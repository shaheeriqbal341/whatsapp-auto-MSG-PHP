<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use CodeIgniter\Controller;

class EmployeeController extends Controller
{
    protected $employeeModel;

    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
    }

    public function index()
    {
        $employees = $this->employeeModel->getAllEmployees();
        return $this->response->setJSON($employees);
    }

    public function store()
    {
        $data = $this->request->getJSON(true);

        if (!$data || !isset($data['name'], $data['whatsapp_number'])) {
            return $this->response->setJSON([
                'error' => 'Name and WhatsApp number are required'
            ])->setStatusCode(400);
        }

        $result = $this->employeeModel->addEmployee([
            'name' => $data['name'],
            'role' => $data['role'] ?? 'Employee',
            'whatsapp_number' => $data['whatsapp_number']
        ]);

        return $this->response->setJSON([
            'success' => true,
            'id' => $result,
            'name' => $data['name'],
            'role' => $data['role'] ?? 'Employee',
            'whatsapp_number' => $data['whatsapp_number']
        ])->setStatusCode(201);
    }

    public function show($id)
    {
        $employee = $this->employeeModel->findEmployee($id);
        if (!$employee) {
            return $this->response->setJSON([
                'error' => 'Employee not found'
            ])->setStatusCode(404);
        }

        return $this->response->setJSON($employee);
    }

    public function update($id)
    {
        $data = $this->request->getJSON(true);

        if (!$data || !isset($data['name'], $data['whatsapp_number'])) {
            return $this->response->setJSON([
                'error' => 'Name and WhatsApp number are required'
            ])->setStatusCode(400);
        }

        $result = $this->employeeModel->updateEmployee($id, [
            'name' => $data['name'],
            'role' => $data['role'] ?? 'Employee',
            'whatsapp_number' => $data['whatsapp_number']
        ]);

        if ($result === 0) {
            return $this->response->setJSON([
                'error' => 'Employee not found'
            ])->setStatusCode(404);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Employee updated successfully'
        ]);
    }

    public function delete($id)
    {
        $result = $this->employeeModel->deleteEmployee($id);
        if ($result === 0) {
            return $this->response->setJSON([
                'error' => 'Employee not found'
            ])->setStatusCode(404);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Employee deleted successfully'
        ]);
    }
}