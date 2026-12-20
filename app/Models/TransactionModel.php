<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table      = 'master_records';
    protected $primaryKey = 'id';

    protected $allowedFields = ['record_type', 'name', 'role', 'whatsapp_number', 'amount', 'message', 'created_at'];

    protected $useTimestamps = false;
    protected $nodeServer = 'http://localhost:5000';

    public function getTransactions($options = [])
    {
        $builder = $this->where('record_type', 'TRANSACTION');

        if (!empty($options['search'])) {
            $search = '%' . $options['search'] . '%';
            $builder->groupStart()
                ->like('name', $search)
                ->orLike('whatsapp_number', $search)
                ->groupEnd();
        }

        if (!empty($options['from'])) {
            $builder->where('DATE(created_at) >=', $options['from']);
        }
        if (!empty($options['to'])) {
            $builder->where('DATE(created_at) <=', $options['to']);
        }

        $builder->orderBy('created_at', 'DESC');
        return $builder->findAll();
    }

    public function getTransaction($id)
    {
        return $this->where(['id' => $id, 'record_type' => 'TRANSACTION'])->first();
    }

    public function addTransaction(array $data)
    {
        $data['record_type'] = 'TRANSACTION';
        return $this->insert($data);
    }
}