<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Schema for the Norsworthy design in Studio:
 * - pages.blocks: the page's ordered sections (JSON)
 * - content_items: category, sort order, image description/focus and design fields (JSON)
 * - settings: Studio settings tabs and navigation (JSON per tab)
 * - inquiries: where an enquiry was routed and when consent was given
 */
class AddStudioDesignSchema extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('blocks', 'pages')) {
            $this->forge->addColumn('pages', ['blocks' => ['type' => 'LONGTEXT', 'null' => true, 'after' => 'body']]);
        }
        $columns = [
            'category' => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true, 'after' => 'type'],
            'sort_order' => ['type' => 'INT', 'constraint' => 11, 'default' => 0, 'after' => 'category'],
            'cover_alt' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'cover_image'],
            'cover_focus' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'cover_alt'],
            'fields' => ['type' => 'LONGTEXT', 'null' => true, 'after' => 'body'],
        ];
        foreach ($columns as $name => $definition) {
            if (! $this->db->fieldExists($name, 'content_items')) {
                $this->forge->addColumn('content_items', [$name => $definition]);
            }
        }
        if (! $this->db->tableExists('settings')) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'key' => ['type' => 'VARCHAR', 'constraint' => 64],
                'value' => ['type' => 'LONGTEXT', 'null' => true],
                'created_at' => ['type' => 'DATETIME', 'null' => true],
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true)->addUniqueKey('key')->createTable('settings');
        }
        foreach (['routed_to' => ['type' => 'VARCHAR', 'constraint' => 191, 'null' => true, 'after' => 'subject'], 'consent_at' => ['type' => 'DATETIME', 'null' => true, 'after' => 'ip_address']] as $name => $definition) {
            if (! $this->db->fieldExists($name, 'inquiries')) {
                $this->forge->addColumn('inquiries', [$name => $definition]);
            }
        }
    }

    public function down()
    {
        $this->forge->dropColumn('inquiries', ['routed_to', 'consent_at']);
        $this->forge->dropTable('settings', true);
        $this->forge->dropColumn('content_items', ['category', 'sort_order', 'cover_alt', 'cover_focus', 'fields']);
        $this->forge->dropColumn('pages', ['blocks']);
    }
}
