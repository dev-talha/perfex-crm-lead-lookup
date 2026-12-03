<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_144 extends App_module_migration
{
    public function up()
    {
        if (function_exists('leadlookup_ensure_v144_defaults')) {
            leadlookup_ensure_v144_defaults();
        }
        if (function_exists('leadlookup_create_sync_logs_table')) {
            leadlookup_create_sync_logs_table();
        }
    }
}
