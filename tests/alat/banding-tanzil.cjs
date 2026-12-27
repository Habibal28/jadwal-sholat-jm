// Membandingkan rangka huruf teks Kemenag dengan Tanzil (PRD Q3). Hanya membaca.
// node tests/alat/banding-tanzil.cjs tests/sumber-quran/arab.json tanzil.json
// tanzil.json: https://quran-json.risanb.com/text/uthmani/quran.json
const fs=require('fs');const [,,arabF,tanzilF]=process.argv;const A=JSON.parse(fs.readFileSync(arabF)),T=JSON.parse(fs.readFileSync(tanzilF));
const tanda=/[\u0610-\u061a\u0640\u064b-\u065f\u0670\u06d4-\u06ed\u08d3-\u08ff]/g;
const rangka=s=>s.replace(tanda,'').replace(/[أإآٱ]/g,'ا').replace(/ى/g,'ي').replace(/ؤ/g,'و').replace(/ئ/g,'ي').replace(/ء/g,'').replace(/ة/g,'ه').replace(/\s+/g,' ').trim();
const kons=s=>rangka(s).replace(/[اوي ]/g,'');
const bas=rangka(T[0].verses[0].text);
let sama=0,tanpaSpasi=0,hurufPanjang=0,sisa=[],n=0;const pola={};
A.forEach((s,i)=>s.verses.forEach((v,j)=>{n++;let a=rangka(v.text),t=rangka(T[i].verses[j].text);
 if(j===0&&i!==0&&t.startsWith(bas+' '))t=t.slice(bas.length+1);
 if(a===t)return sama++;if(a.replace(/ /g,'')===t.replace(/ /g,''))return tanpaSpasi++;
 if(kons(a)===kons(t))return hurufPanjang++;
 sisa.push([s.id+':'+v.id,a,t]);}));
console.log({n,sama,tanpaSpasi,hurufPanjang,sisa:sisa.length});
for(const x of sisa.slice(0,25)){const a=x[1].split(' '),t=x[2].split(' ');console.log(x[0],a.filter(w=>!t.includes(w)).join(' '),'|',t.filter(w=>!a.includes(w)).join(' '))}
