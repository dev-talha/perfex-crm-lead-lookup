<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
Module Name: Lead Creator & Lookup
Description: Internal API to lookup leads by phone and create leads from UniChat webhooks with domain/IP validation, Chat Source, Inbox-to-Brand, Label-to-Service mapping, and role-based reports under Utilities.
Version: 1.4.4
Author: Internal
*/

define('LEADLOOKUP_MODULE_NAME', 'leadlookup');

function leadlookup_default_inbox_brand_seed()
{
    return [
        '1'   => ['inbox_name' => 'Go Digital (Wh)', 'channel' => 'Channel::Whatsapp', 'brand' => 'godigital.com.bd'],
        '2'   => ['inbox_name' => 'Alpha Net - Online Shop (FB)', 'channel' => 'Channel::FacebookPage', 'brand' => 'alpha.net.bd'],
        '7'   => ['inbox_name' => 'Alpha PBX (Wh)', 'channel' => 'Channel::Whatsapp', 'brand' => 'pbx.com.bd'],
        '8'   => ['inbox_name' => 'Go Digital (FB)', 'channel' => 'Channel::FacebookPage', 'brand' => 'godigital.com.bd'],
        '9'   => ['inbox_name' => 'Nova IT Institute (FB)', 'channel' => 'Channel::FacebookPage', 'brand' => ''],
        '10'  => ['inbox_name' => 'Nova Foundation (FB)', 'channel' => 'Channel::FacebookPage', 'brand' => ''],
        '11'  => ['inbox_name' => 'Alpha SMS (FB)', 'channel' => 'Channel::FacebookPage', 'brand' => 'sms.net.bd'],
        '13'  => ['inbox_name' => 'Alpha Net (FB)', 'channel' => 'Channel::FacebookPage', 'brand' => 'alpha.net.bd'],
        '14'  => ['inbox_name' => 'eCard (FB)', 'channel' => 'Channel::FacebookPage', 'brand' => 'gocards.com.bd'],
        '15'  => ['inbox_name' => 'Alpha PBX (FB)', 'channel' => 'Channel::FacebookPage', 'brand' => 'pbx.com.bd'],
        '17'  => ['inbox_name' => 'Alpha Net (Wh)', 'channel' => 'Channel::Whatsapp', 'brand' => 'alpha.net.bd'],
        '20'  => ['inbox_name' => 'eCard (Live Chat)', 'channel' => 'Channel::WebWidget', 'brand' => 'gocards.com.bd'],
        '21'  => ['inbox_name' => 'Go Digital (Live Chat)', 'channel' => 'Channel::WebWidget', 'brand' => 'godigital.com.bd'],
        '22'  => ['inbox_name' => 'Alpha SMS (Live Chat)', 'channel' => 'Channel::WebWidget', 'brand' => 'sms.net.bd'],
        '23'  => ['inbox_name' => 'Alpha PBX (Live Chat)', 'channel' => 'Channel::WebWidget', 'brand' => 'pbx.com.bd'],
        '24'  => ['inbox_name' => 'VPS.BD (Live Chat)', 'channel' => 'Channel::WebWidget', 'brand' => 'vps.com.bd'],
        '25'  => ['inbox_name' => 'Nova Foundation (Live Chat)', 'channel' => 'Channel::WebWidget', 'brand' => ''],
        '26'  => ['inbox_name' => 'Residential VPS (Live Chat)', 'channel' => 'Channel::WebWidget', 'brand' => 'vps.com.bd'],
        '27'  => ['inbox_name' => 'Nova IT Institute (Live Chat)', 'channel' => 'Channel::WebWidget', 'brand' => ''],
        '32'  => ['inbox_name' => 'Alpha Net (Live Chat)', 'channel' => 'Channel::WebWidget', 'brand' => 'alpha.net.bd'],
        '38'  => ['inbox_name' => 'Alpha Net Ghana (Live Chat)', 'channel' => 'Channel::WebWidget', 'brand' => 'alpha.net.bd'],
        '41'  => ['inbox_name' => 'HOST.BD (Live Chat)', 'channel' => 'Channel::WebWidget', 'brand' => 'host.net.bd'],
        '42'  => ['inbox_name' => 'VPS.BD (FB)', 'channel' => 'Channel::FacebookPage', 'brand' => 'vps.com.bd'],
        '44'  => ['inbox_name' => 'Alpha SMS (Wh)', 'channel' => 'Channel::Whatsapp', 'brand' => 'sms.net.bd'],
        '55'  => ['inbox_name' => 'CMS.BD (Live Chat)', 'channel' => 'Channel::WebWidget', 'brand' => 'cms.com.bd'],
        '72'  => ['inbox_name' => 'Go Cards (Live Chat)', 'channel' => 'Channel::WebWidget', 'brand' => 'gocards.com.bd'],
        '77'  => ['inbox_name' => 'Unified Chat (Live Chat)', 'channel' => 'Channel::WebWidget', 'brand' => 'unichat.com.bd'],
        '78'  => ['inbox_name' => 'CRM.BD (Live Chat)', 'channel' => 'Channel::WebWidget', 'brand' => 'crm.com.bd'],
        '85'  => ['inbox_name' => 'Unified Chat (FB)', 'channel' => 'Channel::FacebookPage', 'brand' => 'unichat.com.bd'],
        '86'  => ['inbox_name' => 'Go Cards (FB)', 'channel' => 'Channel::FacebookPage', 'brand' => 'gocards.com.bd'],
        '87'  => ['inbox_name' => 'W3SSL (FB)', 'channel' => 'Channel::FacebookPage', 'brand' => 'w3ssl.com'],
        '88'  => ['inbox_name' => 'CMS.BD (FB)', 'channel' => 'Channel::FacebookPage', 'brand' => 'cms.com.bd'],
        '89'  => ['inbox_name' => 'HOST.BD (FB)', 'channel' => 'Channel::FacebookPage', 'brand' => 'host.net.bd'],
        '90'  => ['inbox_name' => 'Hosting Summit Bangladesh (FB)', 'channel' => 'Channel::FacebookPage', 'brand' => ''],
        '93'  => ['inbox_name' => 'First Line Agents, LLC', 'channel' => 'Channel::WebWidget', 'brand' => 'firstlineagents.com'],
        '105' => ['inbox_name' => 'W3SSL (Live Chat)', 'channel' => 'Channel::WebWidget', 'brand' => 'w3ssl.com'],
        '123' => ['inbox_name' => 'Sonakania Madarasha(FB)', 'channel' => 'Channel::FacebookPage', 'brand' => ''],
        '137' => ['inbox_name' => 'Nova IT Institute (Page Comments)', 'channel' => 'Channel::Api', 'brand' => ''],
        '146' => ['inbox_name' => 'Mohseen (Live Chat)', 'channel' => 'Channel::WebWidget', 'brand' => ''],
        '161' => ['inbox_name' => 'Go Digital (WA-741)', 'channel' => 'Channel::Api', 'brand' => 'godigital.com.bd'],
    ];
}

function leadlookup_default_label_service_seed()
{
    return [
        'dedicated-server'             => 'Dedicated Server',
        'vps'                          => 'VPS',
        'email-service'                => 'Email Service',
        'shared-hosting'               => 'Shared Hosting',
        'pbx'                          => 'PBX',
        'ip-number'                    => '',
        'sms'                          => 'SMS',
        'website-design-&-development' => 'Website Design & Development',
        'domain'                       => 'Domain',
        'ssl'                          => 'SSL',
        'zoom'                         => 'Zoom',
        'cloud-storage'                => 'Cloud Storage',
        'go-digital'                   => 'Go Digital',
        'unified-chat'                 => 'Unified Chat',
        'rdp'                          => 'RDP',
        'co-location'                  => 'Co-Location',
        'photoshop-editing'            => 'Photoshop Editing',
        'product-&-merchandise'        => 'Product & Merchandise',
        'logo-design'                  => 'Logo Design',
        'print-design'                 => 'Print Design',
        'invitation-design'            => 'Invitation Design',
        'outdoor-&-signage'            => 'Outdoor & Signage',
        'video-&-animation'            => 'Video & Animation',
        'digital-marketing'            => 'Digital Marketing',
        'license'                      => 'License',
        'software'                     => 'Software',
        'mohseen'                      => '',
        'first-line-agents'            => 'First Line Agents',
        'payment-gateway'              => 'Payment Gateway',
        'go-card'                      => 'Go Card',
    ];
}

function leadlookup_ensure_v144_defaults()
{
    if (!function_exists('add_option') || !function_exists('get_option') || !function_exists('update_option')) {
        return;
    }

    add_option('leadlookup_brand_custom_field_id', '');
    add_option('leadlookup_service_custom_field_id', '');
    add_option('leadlookup_service_auto_match_enabled', '1');
    add_option('leadlookup_inbox_brand_mapping', json_encode(leadlookup_default_inbox_brand_seed(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    add_option('leadlookup_label_service_mapping', json_encode(leadlookup_default_label_service_seed(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

    if (get_option('leadlookup_v144_mappings_seeded') !== '1') {
        $curInbox = json_decode((string) get_option('leadlookup_inbox_brand_mapping'), true);
        if (!is_array($curInbox) || empty($curInbox)) {
            update_option('leadlookup_inbox_brand_mapping', json_encode(leadlookup_default_inbox_brand_seed(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        }

        $curLabel = json_decode((string) get_option('leadlookup_label_service_mapping'), true);
        if (!is_array($curLabel) || empty($curLabel)) {
            update_option('leadlookup_label_service_mapping', json_encode(leadlookup_default_label_service_seed(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        }

        update_option('leadlookup_v144_mappings_seeded', '1');
    }
}

register_activation_hook(LEADLOOKUP_MODULE_NAME, 'leadlookup_activation_hook');
function leadlookup_activation_hook()
{
    $CI = &get_instance();
    $CI->config->load(LEADLOOKUP_MODULE_NAME . '/leadlookup');
    $cfg = (array) $CI->config->item('leadlookup');

    $defaults = [
        'leadlookup_api_key'                       => (string) ($cfg['api_key'] ?? ''),
        'leadlookup_chatwoot_allowed_domains'      => (string) ($cfg['chatwoot_allowed_domains'] ?? ''),
        'leadlookup_domain_ip_validation_enabled' => (string) ($cfg['domain_ip_validation_enabled'] ?? '1'),
        'leadlookup_log_retention_days'            => '30',
        'leadlookup_chatwoot_default_status_id'    => '',
        'leadlookup_chatwoot_default_source_id'    => '',
        'leadlookup_chatwoot_default_assigned_id'  => '',
        'leadlookup_chatwoot_base_url'             => (string) ($cfg['chatwoot_base_url'] ?? ''),
        'leadlookup_chatwoot_account_id'           => (string) ($cfg['chatwoot_account_id'] ?? ''),
        'leadlookup_chatwoot_save_payload'         => '1',
        'leadlookup_duplicate_check_email_enabled' => '1',
        'leadlookup_duplicate_check_phone_enabled' => '1',
        'leadlookup_channel_source_mapping'        => '{}',
        'leadlookup_chatwoot_private_note_enabled' => '1',
        'leadlookup_chatwoot_api_token'            => '',
    ];

    foreach ($defaults as $name => $value) {
        if (function_exists('add_option')) {
            add_option($name, $value);
        }
    }

    // v1.3.0 migration: previous module builds shipped 2/3/11 as automatic
    // defaults. The professional build leaves these fields empty unless the
    // admin explicitly enters values.
    if (function_exists('get_option') && function_exists('update_option') && get_option('leadlookup_v130_empty_defaults_migrated') !== '1') {
        if ((string) get_option('leadlookup_chatwoot_default_status_id') === '2') {
            update_option('leadlookup_chatwoot_default_status_id', '');
        }
        if ((string) get_option('leadlookup_chatwoot_default_source_id') === '3') {
            update_option('leadlookup_chatwoot_default_source_id', '');
        }
        if ((string) get_option('leadlookup_chatwoot_default_assigned_id') === '11') {
            update_option('leadlookup_chatwoot_default_assigned_id', '');
        }
        update_option('leadlookup_v130_empty_defaults_migrated', '1');
    }

    leadlookup_ensure_v144_defaults();
    leadlookup_create_sync_logs_table();
}

function leadlookup_create_sync_logs_table()
{
    $CI = &get_instance();
    $table = db_prefix() . 'leadlookup_sync_logs';

    // Use raw SQL instead of dbforge so the log table is created reliably during
    // module activation/admin_init even on older Perfex/CodeIgniter installs.
    $sql = "CREATE TABLE IF NOT EXISTS `{$table}` (
        `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
        `log_type` VARCHAR(30) NOT NULL DEFAULT 'lead_create',
        `chatwoot_contact_id` VARCHAR(64) NULL,
        `chatwoot_conversation_id` VARCHAR(64) NULL,
        `chatwoot_inbox_id` VARCHAR(64) NULL,
        `chatwoot_account_id` VARCHAR(64) NULL,
        `crm_lead_id` INT(11) NULL,
        `status` VARCHAR(30) NOT NULL DEFAULT 'pending',
        `matched_by` VARCHAR(50) NULL,
        `error_message` TEXT NULL,
        `payload_summary` TEXT NULL,
        `payload` LONGTEXT NULL,
        `attempts` INT(11) NOT NULL DEFAULT 0,
        `last_synced_at` DATETIME NULL,
        `created_at` DATETIME NULL,
        `updated_at` DATETIME NULL,
        PRIMARY KEY (`id`),
        KEY `idx_contact` (`chatwoot_contact_id`),
        KEY `idx_conversation` (`chatwoot_conversation_id`),
        KEY `idx_status` (`status`),
        KEY `idx_log_type` (`log_type`),
        KEY `idx_created_at` (`created_at`),
        KEY `idx_lead` (`crm_lead_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;";

    $CI->db->query($sql);

    // Lightweight migration for installs upgraded from older module versions.
    if ($CI->db->table_exists($table) && !$CI->db->field_exists('log_type', $table)) {
        $CI->db->query("ALTER TABLE `{$table}` ADD `log_type` VARCHAR(30) NOT NULL DEFAULT 'lead_create' AFTER `id`");
        $CI->db->query("ALTER TABLE `{$table}` ADD KEY `idx_log_type` (`log_type`)");
    }

    // Add index on created_at for fast date filtering and log retention purging
    if ($CI->db->table_exists($table)) {
        $indexes = $CI->db->query("SHOW INDEX FROM `{$table}` WHERE Key_name = 'idx_created_at'")->result_array();
        if (empty($indexes)) {
            $CI->db->query("ALTER TABLE `{$table}` ADD KEY `idx_created_at` (`created_at`)");
        }
    }


    // v1.3.3 migration: normalize old rows with blank log_type so every
    // report table can render historical logs after upgrade.
    if ($CI->db->table_exists($table) && $CI->db->field_exists('log_type', $table)) {
        $CI->db->query("UPDATE `{$table}` SET `log_type` = 'lead_create' WHERE `log_type` IS NULL OR `log_type` = ''");
    }

    return $CI->db->table_exists($table);
}

function leadlookup_sync_logs_table_exists()
{
    $CI = &get_instance();
    return $CI->db->table_exists(db_prefix() . 'leadlookup_sync_logs');
}

hooks()->add_action('admin_init', 'leadlookup_admin_init');
function leadlookup_admin_init()
{
    $CI = &get_instance();
    $CI->config->load(LEADLOOKUP_MODULE_NAME . '/leadlookup');

    leadlookup_ensure_v144_defaults();
    leadlookup_create_sync_logs_table();

    if (function_exists('register_staff_capabilities')) {
        register_staff_capabilities('leadlookup_reports', [
            'capabilities' => [
                'view'   => 'View Lead Create Report',
                'delete' => 'Delete Lead Create Report Logs',
            ],
        ], 'Lead Creator & Lookup Reports');
    }


    if (function_exists('register_staff_capabilities')) {
        register_staff_capabilities('leadlookup_phone_reports', [
            'capabilities' => [
                'view'   => 'View Phone Lookup Report',
                'delete' => 'Delete Phone Lookup Report Logs',
            ],
        ], 'Lead Creator & Lookup Phone Reports');
    }

    // Settings UI must be administrator-only.
    if (function_exists('is_admin') && is_admin() && isset($CI->app_menu)) {
        $CI->app_menu->add_setup_menu_item('leadlookup-chatwoot-sync', [
            'slug'     => 'leadlookup-chatwoot-sync',
            'name'     => 'Lead Creator & Lookup',
            'href'     => admin_url('leadlookup/settings'),
            'position' => 66,
        ]);
    }

    // Role-based lead create report page under Utilities menu for permitted staff.
    if (isset($CI->app_menu) && (is_admin() || has_permission('leadlookup_reports', '', 'view'))) {
        $CI->app_menu->add_sidebar_children_item('utilities', [
            'slug'     => 'leadlookup-create-report',
            'name'     => 'Lead Create Report',
            'href'     => admin_url('leadlookup/report'),
            'position' => 66,
        ]);
    }

    // Role-based phone lookup report page under Utilities menu for permitted staff.
    if (isset($CI->app_menu) && (is_admin() || has_permission('leadlookup_phone_reports', '', 'view'))) {
        $CI->app_menu->add_sidebar_children_item('utilities', [
            'slug'     => 'leadlookup-phone-report',
            'name'     => 'Phone Lookup Report',
            'href'     => admin_url('leadlookup/phone_report'),
            'position' => 67,
        ]);
    }
}

hooks()->add_action('after_cron_run', 'leadlookup_cron_purge_logs');
function leadlookup_cron_purge_logs()
{
    $CI = &get_instance();
    $CI->load->model('leadlookup/leadlookup_model');
    if (isset($CI->leadlookup_model)) {
        $CI->leadlookup_model->purge_old_sync_logs();
    }
}
