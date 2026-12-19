<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table      = 'settings';
    protected $primaryKey = 'id';

    protected $allowedFields = ['key', 'value', 'description'];

    protected $useTimestamps = true;
    protected $createdField  = 'updated_at';
    protected $updatedField  = null;

    public function getTemplate()
    {
        return $this->where('key', 'whatsapp_payout_template')
            ->first();
    }

    public function updateTemplate($template)
    {
        return $this->update('whatsapp_payout_template', [
            'value' => $template,
        ]);
    }
}