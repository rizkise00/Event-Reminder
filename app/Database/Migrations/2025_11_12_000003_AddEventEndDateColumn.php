<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEventEndDateColumn extends Migration
{
    public function up()
    {
        $this->forge->addColumn('events', [
            'event_end_date' => [
                'type' => 'TIMESTAMP',
                'null' => true,
                'after' => 'event_date',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('events', 'event_end_date');
    }
}
