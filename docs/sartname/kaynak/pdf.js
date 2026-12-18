// Kullanım: node pdf.js  (bu klasörde çalıştırın; Playwright gerekir)
const {chromium}=require('playwright');
(async()=>{const b=await chromium.launch();const p=await b.newPage();
await p.goto('file://'+__dirname+'/sartname.html',{waitUntil:'networkidle'});
await p.pdf({path:__dirname+'/../Egeser_Prefabrik_Teknik_Sartname_2026.pdf',format:'A4',printBackground:true,preferCSSPageSize:true});await b.close();})();
