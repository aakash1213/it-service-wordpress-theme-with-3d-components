const {chromium}=require('playwright');const path=require('path');
(async()=>{const [,,w,h,...shots]=process.argv;const b=await chromium.launch({args:['--use-gl=angle','--use-angle=swiftshader','--enable-unsafe-swiftshader','--ignore-gpu-blocklist']});
for(const s of shots){const p=await b.newPage({viewport:{width:+w,height:+h}});p.on('console',m=>['error'].includes(m.type())&&console.log(m.text()));p.on('pageerror',e=>console.log('ERR',e.message));const t=Date.now();
await p.goto('file://'+path.resolve('scene.html')+`?shot=${s}&w=${w}&h=${h}`);await p.waitForFunction(()=>document.title==='done',null,{timeout:400000});await p.screenshot({path:`r-${s}.png`,timeout:400000});console.log(s,Date.now()-t);await p.close();}await b.close()})();
