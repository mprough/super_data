# SuperData 3.1.2 legacy upgrade from 3.1.1
UPDATE configuration SET configuration_value = '3.1.2',
    configuration_description = 'Installed version. See the Zen Cart Plugins Library for approved releases.',
    set_function = 'zen_cfg_select_option(array(\'3.1.2\'),'
WHERE configuration_key = 'PLUGIN_SUPERDATA_VERSION';
