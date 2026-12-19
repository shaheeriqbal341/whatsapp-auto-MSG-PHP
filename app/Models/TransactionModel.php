<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table      = 'transactions';
    protected $primaryKey = 'id';

    protected $allowedFields = ['employee_id', 'amount', 'message', 'sent_at'];

    protected $useTimestamps = false;
    protected $nodeServer = 'http://localhost:5000';

    public function getTransactions($options = [])
    {
        try {
            $params = [];
            if (!empty($options['search'])) {
                $params['search'] = $options['search'];
            }
            if (!empty($options['from'])) {
                $params['from'] = $options['from'];
            }
            if (!empty($options['to'])) {
                $params['to'] = $options['to'];
            }

            $queryString = http_build_query($params);
            $url = $this->nodeServer . '/api/transactions' . ($queryString ? '?' . $queryString : '');

            $ch = curl_init($url);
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

        // Fallback to local database
        $builder = $this->table('transactions t');
        $builder->select('
            t.id,
            t.employee_id,
            t.amount,
            t.message,
            t.sent_at,
            e.name as employee_name,
            e.whatsapp_number
        ')
        ->join('employees e', 'e.id = t.employee_id');

        if (!empty($options['search'])) {
            $search = '%' . $options['search'] . '%';
            $builder->where("(e.name LIKE ? OR e.whatsapp_number LIKE ?)", [$search, $search]);
        }

        if (!empty($options['from'])) {
            $builder->where('DATE(t.sent_at) >=', $options['from']);
        }
        if (!empty($options['to'])) {
            $builder->where('DATE(t.sent_at) <=', $options['to']);
        }

        if (!empty($options['employee_id'])) {
            $builder->where('t.employee_id', $options['employee_id']);
        }

        $builder->orderBy('t.sent_at DESC');
        return $builder->findAll();
    }

    public function getTransaction($id)
    {
        return $this->find($id);
    }

    public function addTransaction(array $data)
    {
        return $this->insert($data);
    }
}