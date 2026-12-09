<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentConfigModel extends Model
{
    protected $table            = 'payment_configs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['config_key', 'config_value', 'description', 'updated_at'];

    public function getValue(string $key, ?string $default = null): ?string
    {
        $row = $this->where('config_key', $key)->first();
        return $row ? (string) $row['config_value'] : $default;
    }

    public function setValue(string $key, string $value): void
    {
        $row = $this->where('config_key', $key)->first();
        if ($row) {
            $this->update($row['id'], ['config_value' => $value, 'updated_at' => date('Y-m-d H:i:s')]);
        } else {
            $this->insert(['config_key' => $key, 'config_value' => $value, 'updated_at' => date('Y-m-d H:i:s')]);
        }
    }
}
