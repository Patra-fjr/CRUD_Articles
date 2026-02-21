<?php

namespace App\Database\Seeds;

class CategoriesTableSeeder extends \CodeIgniter\Database\Seeder
{
    public function run()
    {
        $data = [
            ['nama_category' => 'Politik',    'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nama_category' => 'Teknologi',  'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nama_category' => 'Olahraga',   'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nama_category' => 'Hiburan',    'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nama_category' => 'Ekonomi',    'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
        ];

        $this->db->table('categories')->insertBatch($data);
    }
}