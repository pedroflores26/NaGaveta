<?php require __DIR__.'/inc/layout.php'; topo('Classificação','classificacao.php'); ?>
<style>
.cx-hero{display:flex;align-items:center;gap:20px;flex-wrap:wrap;padding:20px 24px;border-radius:16px;margin-bottom:16px;border:1px solid var(--bd);background:radial-gradient(900px 240px at 100% -60%,#facc1538,transparent),linear-gradient(110deg,#0f1626,#111827 65%)}
.cx-hero h1{font-size:30px;font-weight:900;font-style:italic;letter-spacing:-1px;text-transform:uppercase}.cx-hero h1 span{color:var(--y)}
.cx-me-box{margin-left:auto;display:flex;align-items:center;gap:12px;background:#0009;border:1px solid #fff2;border-radius:12px;padding:10px 16px;min-width:260px}
.cx-me-box b{font-size:18px}.cx-me-box small{display:block;color:var(--mut);font-size:12px}
.cx-pod{display:flex;justify-content:center;align-items:flex-end;gap:14px;margin:6px 0 22px}
.cx-pc{flex:1;max-width:210px;text-align:center}.cx-pc b{display:block;font-size:15px;margin-top:6px}
.cx-ped{margin-top:8px;border-radius:10px 10px 0 0;display:grid;place-items:center;font-size:44px;font-weight:900;color:#0007;font-style:italic}
.cx-pc.p1 .cx-ped{height:120px;background:linear-gradient(#f7e08a,#a97c1e)}.cx-pc.p2 .cx-ped{height:88px;background:linear-gradient(#f1f5f9,#8794a3)}.cx-pc.p3 .cx-ped{height:66px;background:linear-gradient(#e8b48a,#8a5424)}
.cx-pc.p1{transform:translateY(-6px)}.cx-pc .cr{filter:drop-shadow(0 6px 10px #000a)}
.cx-st{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:16px}
.cx-st>div{background:var(--card);border:1px solid var(--bd);border-radius:12px;padding:12px 14px;display:flex;gap:10px;align-items:center}
.cx-st small{display:block;color:var(--y);font-weight:700;font-size:10px;letter-spacing:.6px;text-transform:uppercase}.cx-st b{font-size:15px}
.cx-lg{display:flex;gap:14px;flex-wrap:wrap;font-size:12px;color:var(--mut);margin:10px 0}.cx-lg i{display:inline-block;width:10px;height:10px;border-radius:3px;margin-right:5px;vertical-align:-1px}
.cx-t{width:100%;border-collapse:separate;border-spacing:0 3px;min-width:760px}
.cx-t th{font-size:11px;color:var(--mut);text-transform:uppercase;letter-spacing:.5px;text-align:left;padding:4px 8px;font-weight:600}.cx-t th.n,.cx-t td.n{text-align:center}
.cx-t td{background:#ffffff08;padding:8px;font-size:14px}.cx-t td:first-child{border-radius:8px 0 0 8px;box-shadow:inset 4px 0 0 var(--z,transparent)}.cx-t td:last-child{border-radius:0 8px 8px 0}
.cx-r{cursor:pointer}.cx-r:hover td{background:#ffffff14}
.cx-me td{background:#16301a!important}
.cx-pos{white-space:nowrap}.cx-pos b{display:inline-block;width:22px;text-align:center}.cx-pos small{font-size:10px;font-weight:700}
.up{color:var(--g2)}.dn{color:var(--r)}.eq{color:var(--mut)}
.cx-p{font-size:18px;font-weight:900;color:var(--y)}
.cx-ap{min-width:84px}.cx-b{height:5px;border-radius:3px;background:#1b2436;overflow:hidden;margin-bottom:3px}.cx-b i{display:block;height:100%;background:linear-gradient(90deg,var(--g2),var(--y))}.cx-ap small{font-size:11px;color:var(--mut)}
.cx-f{display:inline-flex;gap:3px}.cx-f i{width:11px;height:11px;border-radius:50%;display:block}.cx-f .V{background:#22c55e}.cx-f .E{background:#94a3b8}.cx-f .D{background:#ef4444}
.cx-d td{background:#0b1220;padding:12px 16px;border-radius:8px}
.cx-dd{display:grid;grid-template-columns:1fr 1fr;gap:18px}.cx-dd h4{margin:0 0 6px;font-size:12px;color:var(--mut);text-transform:uppercase;letter-spacing:.5px}
.cx-j{display:flex;align-items:center;gap:8px;padding:4px 0;font-size:13px;border-bottom:1px solid #182134}.cx-j .ch{width:20px;height:20px;border-radius:50%;display:grid;place-items:center;font-size:11px;font-weight:800;color:#000}
.cx-j .ch.V{background:#22c55e}.cx-j .ch.E{background:#94a3b8}.cx-j .ch.D{background:#ef4444}.cx-j .sp{margin-left:auto;color:var(--mut)}
.cx-sc{overflow-x:auto}.cx-ch text{font-family:inherit}.cx-ln{cursor:pointer;transition:opacity .15s}.cx-ln:hover{opacity:1!important}.cx-ln:hover polyline:last-of-type{stroke-width:4}
@media(max-width:800px){.cx-st{grid-template-columns:1fr 1fr}.cx-dd{grid-template-columns:1fr}.cx-me-box{margin-left:0;width:100%}}
</style>

<div id="cx" class="hide">
 <div class="cx-hero">
  <div><h1>Classifi<span>cação</span></h1><span class="mut" id="sub"></span></div>
  <div class="cx-me-box" id="eu"></div>
 </div>
 <div class="cx-pod" id="pod"></div>
 <div class="cx-st" id="st"></div>
 <div class="card">
  <div class="row sp" style="flex-wrap:wrap;gap:10px"><div class="tabs" id="tb" style="margin:0"><span class="tab on" data-m="geral">Geral</span><span class="tab" data-m="casa">Em casa</span><span class="tab" data-m="fora">Fora de casa</span></div><span class="mut" style="font-size:12px">Toque em um time para ver os últimos e próximos jogos</span></div>
  <div class="cx-lg" id="lg"></div>
  <div class="cx-sc"><table class="cx-t"><thead><tr><th>#</th><th>Clube</th><th class="n">Pts</th><th class="n">J</th><th class="n">V</th><th class="n">E</th><th class="n">D</th><th class="n">GP</th><th class="n">GC</th><th class="n">SG</th><th>Aproveit.</th><th>Forma</th></tr></thead><tbody id="t"></tbody></table></div>
 </div>
 <div class="card" style="margin-top:16px" id="chc">
  <div class="row sp"><div><h3>Corrida pelo título</h3><span class="mut" style="font-size:12px">Posição de cada clube a cada rodada. Toque numa linha ou sigla para destacar.</span></div></div>
  <div class="cx-sc"><div id="ch" style="min-width:640px"></div></div>
 </div>
</div>

<script>
let CL=[],FIN=[],ALLP=[],MAXR=0,TOTR=0,C=null;const S={modo:'geral',sel:0,open:new Set()};
const lum=h=>{h=hex(h);return(.299*parseInt(h.slice(0,2),16)+.587*parseInt(h.slice(2,4),16)+.114*parseInt(h.slice(4,6),16))/255};
const lc=s=>cores(s).find(x=>lum(x)>.2&&lum(x)<.9)||'#94a3b8';
const zona=(i,n)=>n<8?['transparent','']:i===0?['#facc15','Campeão']:i<4?['#3b82f6','Libertadores']:i<6?['#22c55e','Sul-Americana']:i>=n-2?['#ef4444','Rebaixamento']:['transparent',''];
const dots=f=>`<span class="cx-f">${f.slice(-5).map(r=>`<i class="${r}" title="${{V:'Vitória',E:'Empate',D:'Derrota'}[r]}"></i>`).join('')}</span>`;

/* tabela calculada no cliente: modo geral/casa/fora, até a rodada "ate" */
function tabela(modo,ate){const T={};CL.forEach(c=>T[c.id]={...c,J:0,V:0,E:0,D:0,GP:0,GC:0,P:0,f:[]});
 FIN.filter(p=>p.rodada<=ate).forEach(p=>[[p.clube_casa_id,p.gols_casa,p.gols_fora,'casa'],[p.clube_fora_id,p.gols_fora,p.gols_casa,'fora']].forEach(([id,g,s,l])=>{
  if(modo!=='geral'&&modo!==l)return;const t=T[id];if(!t)return;t.J++;t.GP+=g;t.GC+=s;
  if(g>s){t.V++;t.P+=3;t.f.push('V')}else if(g===s){t.E++;t.P++;t.f.push('E')}else{t.D++;t.f.push('D')}}));
 return Object.values(T).map(t=>({...t,SG:t.GP-t.GC})).sort((x,y)=>y.P-x.P||y.V-x.V||y.SG-x.SG||y.GP-x.GP||x.nome.localeCompare(y.nome))}
const jogosDe=id=>ALLP.filter(p=>p.clube_casa_id===id||p.clube_fora_id===id).sort((a,b)=>a.rodada-b.rodada);
const sg=id=>(CL.find(c=>c.id===id)||{}).sigla||'';

function topo(G){const n=G.length,i=G.findIndex(t=>t.id===C.clube_id),m=G[i];
 $('#sub').textContent=`Temporada ${TEMP.numero} · ${TEMP.ano} · Rodada ${MAXR} de ${TOTR}`;
 let txt=`${i+1}º lugar · ${m.P} pt${m.P===1?'':'s'}`;
 if(MAXR){if(i===0)txt+=m.P>G[1].P?` · lidera com ${m.P-G[1].P} de vantagem`:' · lidera no critério de desempate';else txt+=` · ${G[0].P-m.P} do líder`;
  if(n>=8){if(i>=n-2)txt+=` · a ${Math.max(0,G[n-3].P-m.P)} da salvação`;else if(i>0)txt+=` · ${m.P-G[n-2].P} acima do Z-2`}}
 $('#eu').innerHTML=`${crest(m.sigla,44)}<div><b>${esc(m.nome)}</b><small>${txt}</small></div>`;
 $('#pod').innerHTML=MAXR?[2,1,3].map(k=>{const t=G[k-1];return `<div class="cx-pc p${k}"><div class="cr">${crest(t.sigla,k===1?78:62)}</div><b>${esc(t.nome)}</b><span class="mut">${t.P} pts · SG ${t.SG>0?'+':''}${t.SG}</span><div class="cx-ped">${k}</div></div>`}).join(''):'';
 /* destaques */
 const J=G.filter(t=>t.J>0),st=[];
 if(J.length){const at=[...J].sort((a,b)=>b.GP-a.GP)[0],df=[...J].sort((a,b)=>a.GC-b.GC)[0];
  const inv=t=>{let k=0;for(let x=t.f.length-1;x>=0&&t.f[x]!=='D';x--)k++;return k},iv=[...J].sort((a,b)=>inv(b)-inv(a))[0],gl=[...FIN].sort((a,b)=>Math.abs(b.gols_casa-b.gols_fora)-Math.abs(a.gols_casa-a.gols_fora))[0];
  st.push(['⚽ Melhor ataque',at,`${at.GP} gols marcados`],['🛡️ Melhor defesa',df,`${df.GC} gols sofridos`]);
  if(inv(iv)>1)st.push(['🔥 Invicto',iv,`${inv(iv)} jogos sem perder`]);
  if(gl&&Math.abs(gl.gols_casa-gl.gols_fora)>=3)st.push(['💥 Maior goleada',{sigla:sg(gl.gols_casa>gl.gols_fora?gl.clube_casa_id:gl.clube_fora_id),nome:`${esc(gl.clube_casa)} ${gl.gols_casa} x ${gl.gols_fora} ${esc(gl.clube_fora)}`,raw:1},`Rodada ${gl.rodada}`])}
 $('#st').innerHTML=st.map(([t,c,s])=>`<div>${crest(c.sigla,34)}<div><small>${t}</small><b>${c.raw?c.nome:esc(c.nome)}</b><br><span class="mut" style="font-size:12px">${s}</span></div></div>`).join('');$('#st').style.display=st.length?'':'none'}

function linhas(){const G=tabela(S.modo,MAXR),n=G.length,prev=S.modo==='geral'&&MAXR>1?tabela('geral',MAXR-1):null,pp={};if(prev)prev.forEach((t,i)=>pp[t.id]=i);
 $('#lg').innerHTML=n>=8?[['#facc15','Campeão'],['#3b82f6','Libertadores'],['#22c55e','Sul-Americana'],['#ef4444','Rebaixamento']].map(([c,t])=>`<span><i style="background:${c}"></i>${t}</span>`).join(''):'';
 $('#t').innerHTML=G.map((t,i)=>{const [z]=zona(i,n),ap=t.J?Math.round(t.P/(t.J*3)*100):0,d=prev?pp[t.id]-i:0,
  tr=prev?(d>0?`<small class="up">▲${d}</small>`:d<0?`<small class="dn">▼${-d}</small>`:'<small class="eq">–</small>'):'';
  let h=`<tr class="cx-r${t.id===C.clube_id?' cx-me':''}" data-t="${t.id}" style="--z:${z}"><td class="cx-pos"><b>${i+1}</b>${tr}</td><td><span class="cell">${crest(t.sigla,24)}<b>${esc(t.nome)}</b></span></td><td class="n"><span class="cx-p">${t.P}</span></td><td class="n">${t.J}</td><td class="n">${t.V}</td><td class="n">${t.E}</td><td class="n">${t.D}</td><td class="n">${t.GP}</td><td class="n">${t.GC}</td><td class="n">${t.SG>0?'+':''}${t.SG}</td><td class="cx-ap"><div class="cx-b"><i style="width:${ap}%"></i></div><small>${ap}%</small></td><td>${dots(t.f)}</td></tr>`;
  if(S.open.has(t.id)){const js=jogosDe(t.id),fn=js.filter(p=>p.status==='FINALIZADA').slice(-5).reverse(),px=js.filter(p=>p.status!=='FINALIZADA').slice(0,3),
   opp=p=>p.clube_casa_id===t.id?[p.clube_fora_id,p.clube_fora,'C',p.gols_casa,p.gols_fora]:[p.clube_casa_id,p.clube_casa,'F',p.gols_fora,p.gols_casa];
   h+=`<tr class="cx-d"><td colspan="12"><div class="cx-dd"><div><h4>Últimos jogos</h4>${fn.map(p=>{const[o,nm,l,g,s]=opp(p),r=g>s?'V':g===s?'E':'D';return `<div class="cx-j"><span class="ch ${r}">${r}</span>${crest(sg(o),18)}<span>${esc(nm)}</span><span class="sp">${l==='C'?'em casa':'fora'} · ${g} x ${s}</span></div>`}).join('')||'<span class="mut">Ainda sem jogos.</span>'}</div>
   <div><h4>Próximos jogos</h4>${px.map(p=>{const[o,nm,l]=opp(p);return `<div class="cx-j">${crest(sg(o),18)}<span>${esc(nm)}</span><span class="sp">Rod. ${p.rodada} · ${l==='C'?'em casa':'fora'}</span></div>`}).join('')||'<span class="mut">Sem jogos pela frente.</span>'}</div></div></td></tr>`}
  return h}).join('');return G}

/* gráfico: posição por rodada */
function grafico(){if(MAXR<2){$('#chc').style.display='none';return}$('#chc').style.display='';
 const n=CL.length,W=820,RH=28,pl=34,pr=64,pt=16,H=pt+n*RH+26,hist={};
 for(let r=1;r<=MAXR;r++)tabela('geral',r).forEach((t,i)=>(hist[t.id]=hist[t.id]||[]).push(i+1));
 const x=r=>pl+(r-1)*(W-pl-pr)/(MAXR-1),y=p=>pt+(p-1)*RH+RH/2;let g='';
 for(let p=1;p<=n;p++)g+=`<line x1="${pl}" x2="${W-pr}" y1="${y(p)}" y2="${y(p)}" stroke="#1b2436"/><text x="${pl-12}" y="${y(p)+4}" font-size="11" fill="#64708a" text-anchor="end">${p}</text>`;
 for(let r=1;r<=MAXR;r++)g+=`<text x="${x(r)}" y="${H-6}" font-size="10" fill="#64708a" text-anchor="middle">${r}</text>`;
 const ord=[...CL].sort((a,b)=>(a.id===S.sel)-(b.id===S.sel)||(a.id===C.clube_id)-(b.id===C.clube_id));
 ord.forEach(c=>{const h=hist[c.id],hi=c.id===S.sel||c.id===C.clube_id,col=lc(c.sigla),pts=h.map((p,i)=>`${x(i+1)},${y(p)}`).join(' ');
  g+=`<g class="cx-ln" data-t="${c.id}" style="opacity:${hi?1:.32}"><title>${esc(c.nome)} · ${h[h.length-1]}º</title><polyline points="${pts}" fill="none" stroke="transparent" stroke-width="14"/><polyline points="${pts}" fill="none" stroke="${col}" stroke-width="${hi?4:2}" stroke-linejoin="round" stroke-linecap="round"/><circle cx="${x(MAXR)}" cy="${y(h[h.length-1])}" r="${hi?6:4}" fill="${col}"/><text x="${W-pr+12}" y="${y(h[h.length-1])+4}" font-size="11" font-weight="${hi?800:600}" fill="${hi?col:'#8a94a7'}">${esc(c.sigla)}</text></g>`});
 $('#ch').innerHTML=`<svg class="cx-ch" viewBox="0 0 ${W} ${H}" width="100%">${g}</svg>`}

function tudo(){const G=linhas();topo(tabela('geral',MAXR));grafico();$$('#tb .tab').forEach(t=>t.classList.toggle('on',t.dataset.m===S.modo))}

(async()=>{await header();C=await carreira();if(!C||!C.temporada_id)return;
 const[r,a]=await Promise.all([api('ranking.php',{query:{temporada_id:C.temporada_id}}),api('agenda/listar.php',{query:{temporada_id:C.temporada_id}})]);
 window.TEMP=r.temporada;CL=r.ranking.map(t=>({id:t.clube_id,nome:t.clube,sigla:t.sigla}));ALLP=a.partidas;
 FIN=ALLP.filter(p=>p.status==='FINALIZADA'&&p.gols_casa!=null&&p.gols_fora!=null).sort((x,y)=>x.rodada-y.rodada||String(x.data_hora).localeCompare(String(y.data_hora)));
 MAXR=FIN.reduce((m,p)=>Math.max(m,p.rodada),0);TOTR=ALLP.reduce((m,p)=>Math.max(m,p.rodada),0);S.sel=C.clube_id;
 $('#cx').classList.remove('hide');
 $('#tb').onclick=e=>{if(e.target.dataset.m){S.modo=e.target.dataset.m;tudo()}};
 $('#t').onclick=e=>{const r=e.target.closest('.cx-r');if(!r)return;const id=+r.dataset.t;S.open.has(id)?S.open.delete(id):S.open.add(id);S.sel=id;tudo()};
 $('#ch').onclick=e=>{const g=e.target.closest('[data-t]');if(g){S.sel=+g.dataset.t;grafico()}};
 tudo()})();
</script>
<?php rodape();