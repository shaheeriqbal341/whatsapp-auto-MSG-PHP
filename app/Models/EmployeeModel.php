<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table      = 'employees';
    protected $primaryKey = 'id';

    protected $allowedFields = ['name', 'role', 'whatsapp_number'];

    protected $useTimestamps = false;
    protected $nodeServer = 'http://localhost:5000';

    public function getAllEmployees()
    {
        try {
            $ch = curl_init($this->nodeServer . '/api/employees');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 200) {
                return json_decode($response, true) ?? [];
            }
        } catch (\Exception $e) {
            // Fall back to local database
        }
        return $this->orderBy('id', 'ASC')->findAll();
    }

    public function findEmployee($id)
    {
        try {
            $ch = curl_init($this->nodeServer . '/api/employees/' . $id);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 200) {
                return json_decode($response, true);
            }
        } catch (\Exception $e) {
            // Fall back to local database
        }
        return $this->find($id);
    }

    public function addEmployee(array $data)
    {
        try {
            $ch = curl_init($this->nodeServer . '/api/employees');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 201) {
                return json_decode($response, true);
            }
        } catch (\Exception $e) {
            // Fall back to local database
        }
        return $this->insert($data);
    }

    public function updateEmployee($id, array $data)
    {
        try {
            $ch = curl_init($this->nodeServer . '/api/employees/' . $id);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 200) {
                return json_decode($response, true);
            }
        } catch (\Exception $e) {
            // Fall back to local database
        }
        return $this->update($id, $data);
    }

    public function deleteEmployee($id)
    {
        try {
            $ch = curl_init($this->nodeServer . '/api/employees/' . $id);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 200) {
                return json_decode($response, true);
            }
        } catch (\Exception $e) {
            // Fall back to local database
        }
        return $this->delete($id);
    }
}