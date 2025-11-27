<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePatients extends Migration
{
    public function up()
    {
        $sql = "
        CREATE TABLE patients (
          id BIGINT AUTO_INCREMENT PRIMARY KEY,
          tenant_id CHAR(12) NOT NULL,

          identification_type VARCHAR(30) NULL,
          identification VARCHAR(100) NULL,

          first_name VARCHAR(150) NOT NULL,
          middle_name VARCHAR(150) NULL,
          last_name VARCHAR(150) NOT NULL,
          second_last_name VARCHAR(150) NULL,

          gender VARCHAR(1) NOT NULL DEFAULT 'X',
          CHECK (gender IN ('M','F','X')),

          birth_date DATE NULL,
          age INT GENERATED ALWAYS AS (TIMESTAMPDIFF(YEAR, birth_date, CURDATE())) VIRTUAL,

          phone VARCHAR(50) NULL,
          email VARCHAR(150) NULL,
          address TEXT NULL,

          ethnicity VARCHAR(80) NULL,
          occupation VARCHAR(120) NULL,

          insurance_provider VARCHAR(150) NULL,
          insurance_number VARCHAR(100) NULL,

          allergies JSON NULL,
          current_medications JSON NULL,
          antecedents JSON NULL,
          metadata JSON NULL,

          created_by INT NULL,
          created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
          updated_at DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
          deleted_at DATETIME NULL,

          INDEX idx_pat_tenant (tenant_id),
          INDEX idx_pat_ident (tenant_id, identification),

          CONSTRAINT fk_pat_tenant FOREIGN KEY (tenant_id)
            REFERENCES saas_clientes(tenant_id)
            ON DELETE RESTRICT
            ON UPDATE CASCADE
        )
        ENGINE=InnoDB
        DEFAULT CHARSET=utf8mb4
        COLLATE=utf8mb4_unicode_ci;
        ";

        $this->db->query($sql);
    }

    public function down()
    {
        $this->db->query("DROP TABLE IF EXISTS patients;");
    }
}
