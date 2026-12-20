<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table      = 'master_records';
    protected $primaryKey = 'id';

    protected $allowedFields = ['record_type', 'meta_key', 'meta_value'];

    protected $useTimestamps = false;

    public function getTemplate()
    {
        $setting = $this->where(['record_type' => 'SETTING', 'meta_key' => 'whatsapp_payout_template'])
            ->first();

        if ($setting) {
            return [
                'key' => $setting['meta_key'],
                'value' => $setting['meta_value']
            ];
        }
        return null;
    }

    public function updateTemplate($template)
    {
        $setting = $this->where(['record_type' => 'SETTING', 'meta_key' => 'whatsapp_payout_template'])->first();

        if ($setting) {
            return $this->update($setting['id'], ['meta_value' => $template]);
        } else {
            return $this->insert([
                'record_type' => 'SETTING',
                'meta_key' => 'whatsapp_payout_template',
                'meta_value' => $template
            ]);
        }
    }
}