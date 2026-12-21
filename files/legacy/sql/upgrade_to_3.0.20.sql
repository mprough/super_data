# SuperData legacy upgrade to 3.0.20 for Zen Cart 1.5.6 and 1.5.7

UPDATE configuration
SET configuration_value = '3.0.20',
    set_function = 'zen_cfg_select_option(array(\'3.0.20\'),'
WHERE configuration_key = 'PLUGIN_SUPERDATA_VERSION';

UPDATE configuration SET configuration_description = 'Publish the scheduled start of an active sale when known. Ordinary offers use the availability or creation date. Sale expiration is independent of this setting.' WHERE configuration_key = 'PLUGIN_SUPERDATA_VALID_FROM_ENABLE';
