<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id_user';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'email', 'password', 'role', 'phone', 'address'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Password selalu di-hash sebelum masuk database, dari mana pun data disimpan.
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    public const PERAN = ['customer', 'admin', 'operator'];

    protected function hashPassword(array $data): array
    {
        if (! empty($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }

        return $data;
    }

    public function cariEmail(string $email): ?array
    {
        return $this->where('email', strtolower(trim($email)))->first();
    }

    /**
     * Jumlah akun per peran, misalnya ['customer' => 5, 'admin' => 1, 'operator' => 1].
     *
     * @return array<string, int>
     */
    public function jumlahPerPeran(): array
    {
        $hasil = array_fill_keys(self::PERAN, 0);

        foreach ($this->select('role, COUNT(*) AS total')->groupBy('role')->findAll() as $baris) {
            $hasil[$baris['role']] = (int) $baris['total'];
        }

        return $hasil;
    }

    /**
     * Daftar pengguna tanpa kolom password.
     */
    public function daftar(?string $peran = null): array
    {
        $builder = $this->select('id_user, name, email, role, phone, created_at')->orderBy('created_at', 'DESC');

        if ($peran !== null) {
            $builder->where('role', $peran);
        }

        return $builder->findAll();
    }
}
