const fs = require('node:fs');
const vm = require('node:vm');
const assert = require('node:assert/strict');
const js = fs.readFileSync('files/zc_plugins/SuperData/v3.0.20/admin/includes/javascript/configuration.php','utf8').split('<script>')[1].split('</script>')[0];
for (const modern of [true,false]) {
 const originals = [1,2].map(id=>({name:modern?'original[cfg_'+id+']':'orig_cfg_'+id, value:'old'}));
 const elements = originals.map((_,i)=>({name:modern?'configuration[cfg_'+(i+1)+']':'cfg_'+(i+1), value:i?'new':'old'}));
 const form = {elements,querySelectorAll(selector){assert(selector.includes(modern?'original[cfg_':'orig_cfg_'));return originals;},addEventListener(_,fn){fn();}};
 vm.runInNewContext(js,{document:{querySelector(){return form;},addEventListener(_,fn){fn();}}});
 for (const pair of [originals,elements]) {assert(pair[0].disabled);assert(!pair[1].disabled);}
}
