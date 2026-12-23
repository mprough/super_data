# SuperData 3.1.1 - run after 3.1.0. Preserve the store's choice.
UPDATE configuration SET set_function = 'zen_cfg_select_option(array(\'true\', \'false\'),' WHERE configuration_key = 'PLUGIN_SUPERDATA_REVIEW_USE_DEFAULT';
UPDATE configuration SET configuration_value = '3.1.1',
    set_function = 'zen_cfg_select_option(array(\'3.1.1\'),'
WHERE configuration_key = 'PLUGIN_SUPERDATA_VERSION';
