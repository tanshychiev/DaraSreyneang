function reply(status,data){return Response.json(data,{status,headers:{'Cache-Control':'no-store','X-Content-Type-Options':'nosniff'}})}
function config(){const base=process.env.SUPABASE_URL,key=process.env.SUPABASE_SERVICE_ROLE_KEY;if(!base||!key)throw new Error('Missing database configuration');return {url:new URL('/rest/v1/wedding_wishes',base),headers:{apikey:key,Authorization:'Bearer '+key,'Content-Type':'application/json'}};}
async function list(){const {url,headers}=config();url.searchParams.set('select','name,message');url.searchParams.set('order','id.desc');url.searchParams.set('limit','200');const r=await fetch(url,{headers,cache:'no-store'});if(!r.ok)throw new Error('Database read failed');return await r.json();}
export async function GET(){try{return reply(200,{ok:true,wishes:await list()});}catch{return reply(503,{ok:false});}}
export async function POST(request){
 let data;try{if(Number(request.headers.get('content-length')||0)>16000)return reply(413,{ok:false});const raw=await request.text();if(Buffer.byteLength(raw)>16000)return reply(413,{ok:false});data=JSON.parse(raw);}catch{return reply(400,{ok:false});}
 if(!data||data.public!==true||data.website||typeof data.name!=='string'||typeof data.message!=='string')return reply(400,{ok:false});
 const name=data.name.trim(),message=data.message.trim();if(!name||!message||name.length>120||message.length>1000)return reply(400,{ok:false});
 try{const {url,headers}=config();const r=await fetch(url,{method:'POST',headers:{...headers,Prefer:'return=minimal'},body:JSON.stringify({name,message})});if(!r.ok)throw new Error('Database write failed');return reply(200,{ok:true,wishes:await list()});}catch{return reply(503,{ok:false});}
}
