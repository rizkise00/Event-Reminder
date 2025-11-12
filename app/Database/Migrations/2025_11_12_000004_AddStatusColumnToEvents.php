<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusColumnToEvents extends Migration
{
    public function up()
    {
        $this->forge->addColumn('events', [
            'status' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'default' => 'Upcoming',
                'after' => 'event_end_date',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('events', 'status');
    }
}
