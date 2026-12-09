<?php

namespace GlueAgency\schedule\migrations;

use craft\db\Migration;
use craft\helpers\Db;

/**
 * Drops the `handle` column of schedules where Install still created it.
 *
 * m231004_071009_remove_schedule_handle dropped the column, but Install kept creating it (NOT NULL, no
 * default), and a fresh install marks every migration as applied. Saving a schedule then fails on
 * MySQL in strict mode: "Field 'handle' doesn't have a default value".
 */
class m261209_100000_drop_schedules_handle_left_by_install extends Migration
{
    /**
     * @inheritdoc
     */
    public function safeUp(): bool
    {
        if ($this->db->columnExists('{{%schedules}}', 'handle')) {
            Db::dropIndexIfExists('{{%schedules}}', ['handle'], true, $this->db);
            $this->dropColumn('{{%schedules}}', 'handle');
        }

        return true;
    }

    /**
     * @inheritdoc
     */
    public function safeDown(): bool
    {
        echo "m261209_100000_drop_schedules_handle_left_by_install cannot be reverted.\n";

        return false;
    }
}
