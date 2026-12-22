# SuperData 3.1.0 legacy uninstaller
# This removes SuperData's settings. It does not remove former PLUGIN_SDATA_* settings.

DELETE FROM admin_pages_to_profiles WHERE page_key = 'configSuperData';
DELETE FROM admin_pages WHERE page_key = 'configSuperData';
DELETE FROM configuration WHERE configuration_key LIKE 'PLUGIN_SUPERDATA_%';
DELETE FROM configuration_group
WHERE configuration_group_title = 'SuperData'
  AND configuration_group_id NOT IN (
      SELECT configuration_group_id FROM configuration WHERE configuration_group_id IS NOT NULL
  );
