<?php
defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage(
        'local_marketingtaskform',
        get_string('pluginname', 'local_marketingtaskform')
    );

    $settings->add(new admin_setting_configtext(
        'local_marketingtaskform/scripturl',
        get_string('scripturl', 'local_marketingtaskform'),
        get_string('scripturl_desc', 'local_marketingtaskform'),
        '',
        PARAM_URL
    ));

    $ADMIN->add('localplugins', $settings);
}