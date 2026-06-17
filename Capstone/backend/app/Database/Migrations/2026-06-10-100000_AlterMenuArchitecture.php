<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterMenuArchitecture extends Migration
{
    public function up()
    {
        $isSQLite = $this->db->getPlatform() === 'SQLite3';
<<<<<<< HEAD:Capstone/backend/app/Database/Migrations/2026-06-10-100000_AlterMenuArchitecture.php
=======
        $prefix = $this->db->getPrefix();
>>>>>>> 337790cee67e6e28487404d39c4ae4fa9a065ae1:backend/app/Database/Migrations/2026-06-10-100000_AlterMenuArchitecture.php

        // 1. Drop the unique constraint blocking multiple dishes per slot
        try {
            if ($isSQLite) {
                $tableNameWithPrefix = $this->db->getPrefix() . 'menu_dishes';
                $query = $this->db->query("SELECT name FROM sqlite_master WHERE type='index' AND tbl_name='{$tableNameWithPrefix}' AND (name LIKE '%menu_id_meal_time_id%' OR name LIKE '%menu_id%' OR name LIKE '%meal_time_id%')");
                foreach ($query->getResultArray() as $row) {
                    $this->db->query("DROP INDEX IF EXISTS \"{$row['name']}\"");
                }
            } else {
<<<<<<< HEAD:Capstone/backend/app/Database/Migrations/2026-06-10-100000_AlterMenuArchitecture.php
                $this->db->query('ALTER TABLE menu_dishes DROP INDEX IF EXISTS menu_id_meal_time_id');
=======
                $this->db->query("ALTER TABLE {$prefix}menu_dishes DROP INDEX menu_id_meal_time_id");
>>>>>>> 337790cee67e6e28487404d39c4ae4fa9a065ae1:backend/app/Database/Migrations/2026-06-10-100000_AlterMenuArchitecture.php
            }
        } catch (\Exception $e) {}
        
        // Add a standard index to replace the unique one for performance
        try {
<<<<<<< HEAD:Capstone/backend/app/Database/Migrations/2026-06-10-100000_AlterMenuArchitecture.php
            $dropQuery = $isSQLite
                ? 'DROP INDEX IF EXISTS idx_menu_meal_time'
                : 'ALTER TABLE menu_dishes DROP INDEX IF EXISTS idx_menu_meal_time';
            $this->db->query($dropQuery);
            $this->db->query('CREATE INDEX idx_menu_meal_time ON menu_dishes (menu_id, meal_time_id)');
=======
            if ($isSQLite) {
                $this->db->query('DROP INDEX IF EXISTS idx_menu_meal_time');
            } else {
                $this->db->query("ALTER TABLE {$prefix}menu_dishes DROP INDEX idx_menu_meal_time");
            }
        } catch (\Exception $e) {}

        try {
            $this->db->query("CREATE INDEX idx_menu_meal_time ON {$prefix}menu_dishes (menu_id, meal_time_id)");
>>>>>>> 337790cee67e6e28487404d39c4ae4fa9a065ae1:backend/app/Database/Migrations/2026-06-10-100000_AlterMenuArchitecture.php
        } catch (\Exception $e) {}

        // 2. Drop unique constraint on menu_schedules(day_of_month)
        try {
            if ($isSQLite) {
                $tableNameWithPrefix = $this->db->getPrefix() . 'menu_schedules';
                $query = $this->db->query("SELECT name FROM sqlite_master WHERE type='index' AND tbl_name='{$tableNameWithPrefix}' AND name LIKE '%day_of_month%'");
                foreach ($query->getResultArray() as $row) {
                    $this->db->query("DROP INDEX IF EXISTS \"{$row['name']}\"");
                }
            } else {
<<<<<<< HEAD:Capstone/backend/app/Database/Migrations/2026-06-10-100000_AlterMenuArchitecture.php
                $this->db->query('ALTER TABLE menu_schedules DROP INDEX IF EXISTS day_of_month');
=======
                $this->db->query("ALTER TABLE {$prefix}menu_schedules DROP INDEX day_of_month");
>>>>>>> 337790cee67e6e28487404d39c4ae4fa9a065ae1:backend/app/Database/Migrations/2026-06-10-100000_AlterMenuArchitecture.php
            }
        } catch (\Exception $e) {}

        // Add standard index
        try {
<<<<<<< HEAD:Capstone/backend/app/Database/Migrations/2026-06-10-100000_AlterMenuArchitecture.php
            $dropQuery = $isSQLite
                ? 'DROP INDEX IF EXISTS idx_day_of_month'
                : 'ALTER TABLE menu_schedules DROP INDEX IF EXISTS idx_day_of_month';
            $this->db->query($dropQuery);
            $this->db->query('CREATE INDEX idx_day_of_month ON menu_schedules (day_of_month)');
=======
            if ($isSQLite) {
                $this->db->query('DROP INDEX IF EXISTS idx_day_of_month');
            } else {
                $this->db->query("ALTER TABLE {$prefix}menu_schedules DROP INDEX idx_day_of_month");
            }
        } catch (\Exception $e) {}

        try {
            $this->db->query("CREATE INDEX idx_day_of_month ON {$prefix}menu_schedules (day_of_month)");
>>>>>>> 337790cee67e6e28487404d39c4ae4fa9a065ae1:backend/app/Database/Migrations/2026-06-10-100000_AlterMenuArchitecture.php
        } catch (\Exception $e) {}
        
        // 3. Add patient_count to menu_schedules
        $this->forge->addColumn('menu_schedules', [
            'patient_count' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'default'    => null,
                'after'      => 'menu_id'
            ]
        ]);
        
        // 4. Update foreign key constraints to CASCADE on DELETE for menu_dishes
        if (! $isSQLite) {
<<<<<<< HEAD:Capstone/backend/app/Database/Migrations/2026-06-10-100000_AlterMenuArchitecture.php
            $this->db->query('ALTER TABLE menu_dishes DROP FOREIGN KEY IF EXISTS menu_dishes_menu_id_foreign');
            $this->db->query('ALTER TABLE menu_dishes ADD CONSTRAINT menu_dishes_menu_id_foreign FOREIGN KEY (menu_id) REFERENCES menus(id) ON DELETE CASCADE ON UPDATE CASCADE');
            
            $this->db->query('ALTER TABLE menu_schedules DROP FOREIGN KEY IF EXISTS menu_schedules_menu_id_foreign');
            $this->db->query('ALTER TABLE menu_schedules ADD CONSTRAINT menu_schedules_menu_id_foreign FOREIGN KEY (menu_id) REFERENCES menus(id) ON DELETE CASCADE ON UPDATE CASCADE');
=======
            try {
                $this->db->query("ALTER TABLE {$prefix}menu_dishes DROP FOREIGN KEY menu_dishes_menu_id_foreign");
            } catch (\Exception $e) {}
            
            $this->db->query("ALTER TABLE {$prefix}menu_dishes ADD CONSTRAINT menu_dishes_menu_id_foreign FOREIGN KEY (menu_id) REFERENCES {$prefix}menus(id) ON DELETE CASCADE ON UPDATE CASCADE");
            
            try {
                $this->db->query("ALTER TABLE {$prefix}menu_schedules DROP FOREIGN KEY menu_schedules_menu_id_foreign");
            } catch (\Exception $e) {}

            $this->db->query("ALTER TABLE {$prefix}menu_schedules ADD CONSTRAINT menu_schedules_menu_id_foreign FOREIGN KEY (menu_id) REFERENCES {$prefix}menus(id) ON DELETE CASCADE ON UPDATE CASCADE");
>>>>>>> 337790cee67e6e28487404d39c4ae4fa9a065ae1:backend/app/Database/Migrations/2026-06-10-100000_AlterMenuArchitecture.php
        }
    }

    public function down()
    {
        $isSQLite = $this->db->getPlatform() === 'SQLite3';
<<<<<<< HEAD:Capstone/backend/app/Database/Migrations/2026-06-10-100000_AlterMenuArchitecture.php
=======
        $prefix = $this->db->getPrefix();
>>>>>>> 337790cee67e6e28487404d39c4ae4fa9a065ae1:backend/app/Database/Migrations/2026-06-10-100000_AlterMenuArchitecture.php

        // 1. Remove patient_count column
        $this->forge->dropColumn('menu_schedules', 'patient_count');

        // 2. Revert foreign keys to RESTRICT
        if (! $isSQLite) {
<<<<<<< HEAD:Capstone/backend/app/Database/Migrations/2026-06-10-100000_AlterMenuArchitecture.php
            $this->db->query('ALTER TABLE menu_dishes DROP FOREIGN KEY IF EXISTS menu_dishes_menu_id_foreign');
            $this->db->query('ALTER TABLE menu_dishes ADD CONSTRAINT menu_dishes_menu_id_foreign FOREIGN KEY (menu_id) REFERENCES menus(id) ON DELETE RESTRICT ON UPDATE CASCADE');

            $this->db->query('ALTER TABLE menu_schedules DROP FOREIGN KEY IF EXISTS menu_schedules_menu_id_foreign');
            $this->db->query('ALTER TABLE menu_schedules ADD CONSTRAINT menu_schedules_menu_id_foreign FOREIGN KEY (menu_id) REFERENCES menus(id) ON DELETE RESTRICT ON UPDATE CASCADE');
=======
            try {
                $this->db->query("ALTER TABLE {$prefix}menu_dishes DROP FOREIGN KEY menu_dishes_menu_id_foreign");
            } catch (\Exception $e) {}
            
            $this->db->query("ALTER TABLE {$prefix}menu_dishes ADD CONSTRAINT menu_dishes_menu_id_foreign FOREIGN KEY (menu_id) REFERENCES {$prefix}menus(id) ON DELETE RESTRICT ON UPDATE CASCADE");

            try {
                $this->db->query("ALTER TABLE {$prefix}menu_schedules DROP FOREIGN KEY menu_schedules_menu_id_foreign");
            } catch (\Exception $e) {}

            $this->db->query("ALTER TABLE {$prefix}menu_schedules ADD CONSTRAINT menu_schedules_menu_id_foreign FOREIGN KEY (menu_id) REFERENCES {$prefix}menus(id) ON DELETE RESTRICT ON UPDATE CASCADE");
>>>>>>> 337790cee67e6e28487404d39c4ae4fa9a065ae1:backend/app/Database/Migrations/2026-06-10-100000_AlterMenuArchitecture.php
        }

        // 3. Drop non-unique indexes
        try {
<<<<<<< HEAD:Capstone/backend/app/Database/Migrations/2026-06-10-100000_AlterMenuArchitecture.php
            $query = $isSQLite
                ? 'DROP INDEX IF EXISTS idx_menu_meal_time'
                : 'ALTER TABLE menu_dishes DROP INDEX IF EXISTS idx_menu_meal_time';
            $this->db->query($query);
        } catch (\Exception $e) {}

        try {
            $query = $isSQLite
                ? 'DROP INDEX IF EXISTS idx_day_of_month'
                : 'ALTER TABLE menu_schedules DROP INDEX IF EXISTS idx_day_of_month';
            $this->db->query($query);
=======
            if ($isSQLite) {
                $this->db->query('DROP INDEX IF EXISTS idx_menu_meal_time');
            } else {
                $this->db->query("ALTER TABLE {$prefix}menu_dishes DROP INDEX idx_menu_meal_time");
            }
        } catch (\Exception $e) {}

        try {
            if ($isSQLite) {
                $this->db->query('DROP INDEX IF EXISTS idx_day_of_month');
            } else {
                $this->db->query("ALTER TABLE {$prefix}menu_schedules DROP INDEX idx_day_of_month");
            }
>>>>>>> 337790cee67e6e28487404d39c4ae4fa9a065ae1:backend/app/Database/Migrations/2026-06-10-100000_AlterMenuArchitecture.php
        } catch (\Exception $e) {}

        // 4. Restore unique constraints
        try {
            $this->forge->addUniqueKey(['menu_id', 'meal_time_id'], 'menu_id_meal_time_id');
            $this->forge->processIndexes('menu_dishes');
        } catch (\Exception $e) {}

        try {
            $this->forge->addUniqueKey('day_of_month', 'day_of_month');
            $this->forge->processIndexes('menu_schedules');
        } catch (\Exception $e) {}
    }
}
